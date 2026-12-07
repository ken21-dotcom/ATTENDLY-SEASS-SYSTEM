<?php
require __DIR__ . '/../attendly-backend/config/db.php';
$db = get_db();
$emails = ['PSITS@attendly.test', 'SCS@attendly.test', 'DSA@attendly.test', 'SSC@attendly.test', 'admin@attendly.test'];
foreach ($emails as $email) {
    $stmt = $db->prepare("SELECT email, password_hash, role, status FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $u = $stmt->fetch();
    echo "User $email: " . ($u ? "found, role: {$u['role']}, status: {$u['status']}" : "NOT found") . PHP_EOL;
}
