<?php
// public/set_passwords.php — run once, then DELETE
require_once __DIR__ . '/../config/db_connector.php';

$users = [
    ['username' => 'aurbina1', 'password' => 'admin_user'],
];

foreach ($users as $u) {
    $hash = password_hash($u['password'], PASSWORD_DEFAULT);
    $result = pg_query_params($dbconnect,
        'UPDATE users SET password_hash = $1 WHERE username = $2',
        [$hash, $u['username']]);

    if ($result && pg_affected_rows($result) > 0) {
        echo $u['username'] . " → done\n";
    } else {
        echo $u['username'] . " → NOT FOUND in users table\n";
    }
}
?>   