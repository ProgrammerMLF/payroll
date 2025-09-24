<?php
session_start();
if (!isset($_SESSION["user_id"])  || !isset($_SESSION["user_role"]) || !isset($_SESSION["user_name"]) || !isset($_SESSION["user_email"])) {
    header("Location:../");
} else {
    $role = strtolower($_SESSION["user_role"]);

    if ($role == "admin") {
        header("Location:../admin/");
    }else {
        header("Location:../");
    }
}
