<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

function postOnly()
{
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        http_response_code(405);
        die("Invalid request method.");
    }
}

function requireLogin()
{
    if (!isset($_SESSION["accessControl"]) ||
        $_SESSION["accessControl"] !== true) {

        header("Location: ../view/login.php");
        exit;
    }
}

function requireAdmin()
{
    requireLogin();

    if (($_SESSION["admin_role"] ?? "") != "Manager") {
        http_response_code(403);
        die("Access denied.");
    }
}