<?php
session_start();


if (isset($_SESSION["user_id"]) || isset($_COOKIE["user_id"])) {
    
    if (!isset($_SESSION["user_id"]) && isset($_COOKIE["user_id"])) {
        $_SESSION["user_id"] = $_COOKIE["user_id"];
    }

    header("Location: home.php");
    exit;

} else {
    header("Location: login.php");
    exit;
}
?>