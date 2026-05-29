<?php

declare(strict_types=1);
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit();
}

require_once(__DIR__ . '/templates/common.php');
require_once(__DIR__ . '/templates/public/login.php');

$errorMessage = "";
if (isset($_SESSION['login_error'])) {
    $errorMessage = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}

output_header('Login', 'login', ['css/pages/login.css']);
output_login($errorMessage);
output_footer();
