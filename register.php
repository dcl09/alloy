<?php

declare(strict_types=1);
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit();
}

require_once(__DIR__ . '/templates/common.php');
require_once(__DIR__ . '/templates/public/register.php');

$errorMessage = "";
if (isset($_SESSION['register_error'])) {
    $errorMessage = $_SESSION['register_error'];
    unset($_SESSION['register_error']);
}

output_header('Registo', 'register', ['css/pages/login.css']);
output_register($errorMessage);
output_footer();
