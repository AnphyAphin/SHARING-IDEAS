<?php
session_start();

require_once '../src/Models/Database.php';
require_once '../src/Controllers/AuthController.php';

$auth = new AuthController();
$auth = new AuthController();
$error = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"];
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($action === "register") {
        $auth->register($username, $password);
    } elseif ($action === "login") {
        $auth->login($username, $password);
    }
} else {
    include '../templates/chat_view.php';
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // handle login/register
    $error = $auth->error;
}

include "../templates/auth_view.php";
