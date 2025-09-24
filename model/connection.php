<?php
$host = 'localhost';
$db = 'payroll';
$user = 'root';
$pass = '';

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    exit('Database connection failed: ');
}
