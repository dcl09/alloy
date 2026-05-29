<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/dispute.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['error_message'] = "Invalid CSRF token.";
        header('Location: ../protected_pages/profile.php?tab=support_and_disputes');
        exit();
    }

    $db = getDatabaseConnection();
    $current_user = User::getById($db, (int)$_SESSION['user_id']);

    if (!$current_user) {
        header('Location: ../login.php');
        exit();
    }

    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($category) || empty($description)) {
        $_SESSION['error_message'] = "All fields are required.";
        header('Location: ../protected_pages/profile.php?tab=support_and_disputes');
        exit();
    }

    try {
        $sucesso = Dispute::create($db, $current_user->id, $category, $description);

        if ($sucesso) {
            $_SESSION['success_message'] = "Report submitted successfully!";
        } else {
            $_SESSION['error_message'] = "Failed to submit the report.";
        }
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
    }
}

header('Location: ../protected_pages/profile.php?tab=support_and_disputes');
exit();
