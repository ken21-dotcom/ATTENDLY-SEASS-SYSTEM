<?php
require __DIR__ . '/../attendly-backend/config/db.php';
$db = get_db();
$stmt = $db->query("SELECT u.id, u.email, u.role, u.status, u.must_change_password, u.scope_school, u.scope_program, o.status AS officer_status, o.organization FROM users u LEFT JOIN ssc_officers o ON o.user_id = u.id");
foreach ($stmt->fetchAll() as $row) {
    echo json_encode($row) . PHP_EOL;
}
