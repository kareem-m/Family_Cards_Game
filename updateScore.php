<?php
session_start();
require "config.php";

if(isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $conn->query("UPDATE users SET rank = rank + 1 WHERE id = $user_id");
}
?>