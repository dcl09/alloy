<?php

declare(strict_types=1);
session_start();

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/enrollment.class.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = getDatabaseConnection();
        $sucesso = Enrollment::deleteEnrollment($db, (int)$_SESSION['user_id'], (int)$_POST['class_schedule_id']);

        if (!$sucesso) {
            $_SESSION['erro'] = "Could not cancel the enrollment.";
        }
    } catch (PDOException $e) {
        $_SESSION['erro'] = "Database error: " . $e->getMessage();
    }
}

header("Location: ../protected_pages/profile.php?tab=class_booking");
exit();
