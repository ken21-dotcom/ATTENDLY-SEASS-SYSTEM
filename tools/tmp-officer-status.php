<?php
require __DIR__ . '/../attendly-backend/config/db.php';
$p = get_db();
$rows = $p->query("SELECT u.id, u.email, u.role, u.status, u.must_change_password, u.scope_school, u.scope_program, o.status AS officer_status, o.organization FROM users u LEFT JOIN ssc_officers o ON o.user_id = u.id WHERE u.role IN ('ssc_officer','psits_officer','administrator','dsa_staff','scs_staff')")->fetchAll();
foreach ($rows as $r) {
    echo json_encode($r) . PHP_EOL;
}
