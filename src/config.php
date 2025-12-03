<?php
// Database configuration helper
$db_host = getenv('DB_HOST') ?: '127.0.0.1';
$db_name = getenv('DB_NAME') ?: '25rp18901_shareride_db';
$db_user = getenv('DB_USER') ?: '25rp18901_user';
$db_pass = getenv('DB_PASSWORD') ?: 'shareridepass';

$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($mysqli->connect_errno) {
    // For production you might not want to echo errors
    die('Failed to connect to MySQL: (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}
?>
