<?php
require "../model/connection.php";

session_start();

define('REDIRECT_URL', '../login.php');

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['user_name']) ||
    !isset($_SESSION['user_role']) ||
    !isset($_SESSION['user_email']) ||
    !isset($_SESSION['user_email']) ||
    strtolower($_SESSION['user_role']) != 'admin'
) {
    header("Location: " . REDIRECT_URL);
    exit;
}

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];
$userRole = $_SESSION['user_role'];
$userEmail = $_SESSION['user_email'];
$useremail = $_SESSION['user_email'];

function isUserRole($role)
{
    return strtolower($role) === 'admin';
}

if (!isUserRole($userRole)) {
    header("Location: " . REDIRECT_URL);
    exit;
}

function makeLog($id, $type, $action)
{
    global $mysqli;
    $stmt = $mysqli->prepare("INSERT INTO logs(user_id, type, action) VALUES(?,?,?)");
    $stmt->bind_param('iss', $id, $type, $action);
    $stmt->execute();
}
