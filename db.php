<?php
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}
$conn = new mysqli("localhost", "root", "", "madartech_db");
$conn->set_charset("utf8mb4");
?>
