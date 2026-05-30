<?php

declare(strict_types=1);
session_start();

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/enrollment.class.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = getDatabaseConnection();
        $sucesso = Enrollment::createEnrollment($db, (int)$_SESSION['user_id'], (int)$_POST['class_schedule_id']);
        if (!$sucesso) {
            $_SESSION['register_error'] = "Error during enrollment. Please try again.";
        }
    } catch (PDOException $e) {
        $_SESSION['erro'] = "Erro na base de dados: " . $e->getMessage();
    }
}

header("Location: ../protected_pages/profile.php?tab=class_booking");
exit();
