<?php
$app_env = getenv('APP_ENV') ?: 'local';

$db_host = ($app_env === 'docker') ? 'db' : 'localhost';
$db_user = 'db_etu';
$db_pass = 'N3twork!';
$db_name = 'app_db';

return [
    'DB_HOST' => $db_host,
    'DB_NAME' => $db_name,
    'DB_USER' => $db_user,
    'DB_PASS' => $db_pass,
];