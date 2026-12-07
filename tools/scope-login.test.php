<?php
declare(strict_types=1);

/**
 * Scope values survive login and session resolution.
 *
 * Seeds an scs-staff account with a known scope, logs in through
 * Auth::login(), and checks that scope_school / scope_program are present in
 * the returned record and in currentUser() for the same session. The seeded
 * rows are removed afterwards.
 *
 * Run: php tools/scope-login.test.php
 */

// Buffer output: any echo before login() marks headers as sent and stops the
// session cookie setup in config/session.php from running.
ob_start();

require_once __DIR__ . '/../attendly-backend/src/Auth.php';
require_once __DIR__ . '/../attendly-backend/src/PublicIdGenerator.php';
require_once __DIR__ . '/../attendly-backend/config/db.php';

use Attendly\Auth;
use Attendly\PublicIdGenerator;

$db = get_db();
$auth = new Auth($db);

$pass = 0;
$failures = [];
function ok(string $name, bool $condition): void
{
    global $pass, $failures;
    if ($condition) {
        $pass++;
        echo ".";
    } else {
        $failures[] = $name;
        echo "F";
    }
}

$password = 'ScopeTest!2025';
$email = 'scope.test.' . bin2hex(random_bytes(4)) . '@example.test';
$userId = null;

try {
    $db->prepare(
        "INSERT INTO users (public_id, role, email, display_name, password_hash, status,
                            must_change_password, scope_school, scope_program)
         VALUES (:public_id, 'scs_staff', :email, 'Scope Test Staff', :hash, 'active',
                 0, 'School of Computing Studies', NULL)"
    )->execute([
        'public_id' => PublicIdGenerator::nextForUser($db, 'scs_staff'),
        'email'     => $email,
        'hash'      => password_hash($password, PASSWORD_DEFAULT),
    ]);
    $userId = (int) $db->lastInsertId();

    echo "Scope values after login:\n";
    $safe = $auth->login($email, $password);
    ok('login returns scope_school', ($safe['scope_school'] ?? null) === 'School of Computing Studies');
    ok('login returns scope_program key', array_key_exists('scope_program', $safe) && $safe['scope_program'] === null);
    ok('login returns client role scs-staff', ($safe['role'] ?? null) === 'scs-staff');

    echo "\nScope values from currentUser():\n";
    $current = $auth->currentUser();
    ok('currentUser is present', $current !== null);
    ok('currentUser returns scope_school', ($current['scope_school'] ?? null) === 'School of Computing Studies');
    ok('currentUser returns scope_program key', array_key_exists('scope_program', $current ?? []));
} finally {
    if ($userId !== null) {
        $db->prepare('DELETE FROM users WHERE id = :id')->execute(['id' => $userId]);
    }
}

echo "\n$pass assertions passed";
if (!empty($failures)) {
    echo ", " . count($failures) . " FAILED:\n";
    foreach ($failures as $failure) {
        echo "  - $failure\n";
    }
    ob_end_flush();
    exit(1);
}
echo "\n";
ob_end_flush();
