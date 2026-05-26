<?php
declare(strict_types=1);
session_start();
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/review.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['erro'] = "Invalid or missing CSRF token.";
        header("Location: ../protected_pages/profile.php?tab=reviews");
        exit();
    }

    $review_id = (int)$_POST['review_id'];
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);

    if ($rating < 1 || $rating > 5 || empty($comment)) {
        $_SESSION['erro'] = "Invalid rating or empty comment.";
        header("Location: ../protected_pages/profile.php?tab=reviews&edit_id=" . $review_id);
        exit();
    }

    try {
        $db = getDatabaseConnection();
        $review = Review::getById($db, $review_id);

        if (!$review || $review->user_id !== (int)$_SESSION['user_id']) {
            $_SESSION['erro'] = "Review not found or unauthorized.";
            header("Location: ../protected_pages/profile.php?tab=reviews");
            exit();
        }

        $success = Review::update($db, $review_id, (int)$_SESSION['user_id'], $rating, $comment);

        if ($success) {
            $_SESSION['mensagem_sucesso'] = "Review updated successfully!";
        } else {
            $_SESSION['erro'] = "Failed to update review.";
        }
    } catch (PDOException $e) {
        $_SESSION['erro'] = "Database error: " . $e->getMessage();
    }
}

header("Location: ../protected_pages/profile.php?tab=reviews");
exit();
