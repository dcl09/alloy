<?php

declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/review.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (!isset($_SESSION['user_id'])) {
    if (isset($_POST['ajax'])) {
        http_response_code(403);
        exit();
    }
    header("Location: ../login.php");
    exit();
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    if (isset($_POST['ajax'])) {
        http_response_code(403);
        exit();
    }
    $_SESSION['erro'] = "Invalid or missing CSRF token.";
    header("Location: ../protected_pages/profile.php?tab=reviews");
    exit();
}

 $gym_class_id = (int)$_POST['gym_class_id'];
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
    header("Location: ../protected_pages/profile.php?tab=reviews");
    exit();
}

try {
    $db = getDatabaseConnection();
    $eligible = Review::getEligibleClassesForUser($db, (int)$_SESSION['user_id']);

    $isEligible = false;
    foreach ($eligible as $class) {
        if ((int)$class['id'] === $gym_class_id) {
            $isEligible = true;
            break;
        }
    }

    if ($isEligible) {
        $success = Review::create($db, (int)$_SESSION['user_id'], $gym_class_id, $rating, $comment);
        
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            if ($success) {
                echo json_encode(['status' => 'success', 'message' => "Review submitted successfully!"]);
            } else {
                echo json_encode(['status' => 'error', 'message' => "Failed to submit the review."]);
            }
            exit();
        }

        if ($success) {
            $_SESSION['success_message'] = "Review submitted successfully!";
        } else {
            $_SESSION['erro'] = "Failed to submit the review.";
        }
    } else {
        $error = "You are not eligible to review this class.";
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $error]);
            exit();
        }
        $_SESSION['erro'] = $error;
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