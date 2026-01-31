<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: /SHARING-IDEAS/public/index.php");
    exit;
}
echo "Welcome, " . htmlspecialchars($_SESSION["username"]);
