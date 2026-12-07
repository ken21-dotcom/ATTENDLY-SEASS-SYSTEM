<?php
require __DIR__ . '/../attendly-backend/config/db.php';
require __DIR__ . '/../attendly-backend/src/Auth.php';
require __DIR__ . '/../attendly-backend/src/Response.php';
require __DIR__ . '/../attendly-backend/src/LoginThrottle.php';

use Attendly\Auth;

$db = get_db();
$auth = new Auth($db);

$emails = ['PSITS@attendly.test', 'SCS@attendly.test', 'DSA@attendly.test', 'SSC@attendly.test', 'admin@attendly.test'];
foreach ($emails as $email) {
    try {
        // test password_verify or auth->login with Student@123 or password
        $stmt = $db->prepare("SELECT email, password_hash FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $u = $stmt->fetch();
        echo "User $email: " . ($u ? "found (hash: " . substr($u['password_hash'], 0, 10) . "...)" : "NOT found") . PHP_EOL;
    } catch (\Throwable $e) {
        echo "Error for $email: " . $e->getMessage() . PHP_EOL;
    }
}
