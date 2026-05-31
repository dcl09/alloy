<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/dispute.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (!isset($_SESSION['user_id'])) {
    if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
        $_SESSION['error_message'] = "Invalid CSRF token.";
        header('Location: ../protected_pages/profile.php?tab=support_and_disputes');
        exit();
    }

    $db = getDatabaseConnection();
    $current_user = User::getById($db, (int)$_SESSION['user_id']);

    if (!$current_user) {
        if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
        header('Location: ../login.php');
        exit();
    }

    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($category) || empty($description)) {
        $error = "All fields are required.";
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $error]);
            exit();
        }
        $_SESSION['error_message'] = $error;
        header('Location: ../protected_pages/profile.php?tab=support_and_disputes');
        exit();
    }

    try {
        $sucesso = Dispute::create($db, $current_user->id, $category, $description);

        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            if ($sucesso) {
                $tickets = Dispute::getByUserId($db, $current_user->id);
                $newTicket = $tickets[0] ?? null;
                echo json_encode([
                    'status' => 'success', 
                    'message' => "Report submitted successfully!",
                    'ticket' => [
                        'id' => $newTicket->id,
                        'type' => $newTicket->type,
                        'status' => $newTicket->status,
                        'description' => $newTicket->description,
                        'created_at' => $newTicket->created_at
                    ]
                ]);
            } else {
                echo json_encode(['status' => 'error', 'message' => "Failed to submit the report."]);
            }
            exit();
        }

        if ($sucesso) {
            $_SESSION['success_message'] = "Report submitted successfully!";
        } else {
            $_SESSION['error_message'] = "Failed to submit the report.";
        }
    } catch (PDOException $e) {
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => "Database error: " . $e->getMessage()]);
            exit();
        }
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
    }
}

header('Location: ../protected_pages/profile.php?tab=support_and_disputes');
exit();