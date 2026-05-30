<?php

declare(strict_types=1);
session_start();
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/review.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (!isset($_SESSION['user_id'])) {
    if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
    header("Location: ../login.php");
    exit();
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
    $_SESSION['erro'] = "Invalid or missing CSRF token.";
    header("Location: ../protected_pages/profile.php?tab=reviews");
    exit();
}

 $review_id = (int)$_POST['review_id'];

try {
    $db = getDatabaseConnection();
    $review = Review::getById($db, $review_id);

    if (!$review || $review->user_id !== (int)$_SESSION['user_id']) {
        if (isset($_POST['ajax'])) {
            http_response_code(403);
            exit();
        }
        $_SESSION['erro'] = "Review not found or unauthorized.";
        header("Location: ../protected_pages/profile.php?tab=reviews");
        exit();
    }

    $success = Review::delete($db, $review_id, (int)$_SESSION['user_id']);
    
    if (isset($_POST['ajax'])) {
        header('Content-Type: application/json');
        if ($success) {
            echo json_encode(['status' => 'success', 'message' => "Review deleted successfully!"]);
        } else {
            echo json_encode(['status' => 'error', 'message' => "Failed to delete review."]);
        }
        exit();
    }

    if ($success) {
        $_SESSION['success_message'] = "Review deleted successfully!";
    } else {
        $_SESSION['erro'] = "Failed to delete review.";
    }
} catch (PDOException $e) {
    if (isset($_POST['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => "Database error: " . $e->getMessage()]);
        exit();
    }
    $_SESSION['erro'] = "Database error: " . $e->getMessage();
}

header("Location: ../protected_pages/profile.php?tab=reviews");
exit();