<?php
$connect = "host=localhost port=5432 dbname=summit user=summit_app password=SummIT_DB";

if (!extension_loaded('pgsql') || !function_exists('pg_connect')) {
    die('PostgreSQL support is not enabled in PHP. Enable the pgsql extension.');
}

$dbconnect = pg_connect($connect);

if (!$dbconnect) {
    die('Connection failed.');
}
?>