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
 $rating = (int)$_POST['rating'];
 $comment = trim($_POST['comment']);

if ($rating < 1 || $rating > 5 || empty($comment)) {
    $error = "Invalid rating or empty comment.";
    if (isset($_POST['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => $error]);
        exit();
    }
    $_SESSION['erro'] = $error;
    header("Location: ../protected_pages/profile.php?tab=reviews&edit_id=" . $review_id);
    exit();
}

try {
    $db = getDatabaseConnection();
    $review = Review::getById($db, $review_id);

    if (!$review || $review->user_id !== (int)$_SESSION['user_id']) {
        $error = "Review not found or unauthorized.";
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $error]);
            exit();
        }
        $_SESSION['erro'] = $error;
        header("Location: ../protected_pages/profile.php?tab=reviews");
        exit();
    }

    $success = Review::update($db, $review_id, (int)$_SESSION['user_id'], $rating, $comment);
    
    if (isset($_POST['ajax'])) {
        header('Content-Type: application/json');
        if ($success) {
            echo json_encode(['status' => 'success', 'message' => "Review updated successfully!"]);
        } else {
            echo json_encode(['status' => 'error', 'message' => "Failed to update review."]);
        }
        exit();
    }

    if ($success) {
        $_SESSION['success_message'] = "Review updated successfully!";
    } else {
        $_SESSION['erro'] = "Failed to update review.";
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