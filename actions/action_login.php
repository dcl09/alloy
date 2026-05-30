<?php

declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (isset($_SESSION['user_id'])) {
    header("Location: ../profile.php");
    exit();
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = getDatabaseConnection();
        $username = $_POST['username'];
        $password = $_POST['password'];

        $user = User::login($db, $username, $password);

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user->id;
            header("Location: ../protected_pages/profile.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Username ou Password incorretos!";
        }
    } catch (PDOException $e) {
        $_SESSION['login_error'] = "Erro de ligação à base de dados.";
    }
}

header("Location: ../login.php");
exit();
