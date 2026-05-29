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
        $_SESSION['mensagem_erro'] = "Invalid CSRF token.";
        header('Location: ../protected_pages/profile.php?tab=support_and_disputes');
        exit();
    }

    $db = getDatabaseConnection();
    $current_user = User::getById($db, (int)$_SESSION['user_id']);

    if (!$current_user || $current_user->role !== 'Admin') {
        header('Location: ../profile.php');
        exit();
    }

    $ticket_id = (int)($_POST['ticket_id'] ?? 0);
    $new_status = trim($_POST['new_status'] ?? '');

    if ($ticket_id === 0 || empty($new_status)) {
        $_SESSION['mensagem_erro'] = "Invalid data submitted.";
        header('Location: ../protected_pages/profile.php?tab=support_and_disputes');
        exit();
    }

    try {
        $sucesso = Dispute::updateStatus($db, $ticket_id, $new_status);

        if ($sucesso) {
            $_SESSION['mensagem_sucesso'] = "Ticket status updated successfully!";
        } else {
            $_SESSION['mensagem_erro'] = "Failed to update the ticket status.";
        }
    } catch (PDOException $e) {
        $_SESSION['mensagem_erro'] = "Database error: " . $e->getMessage();
    }
}

header('Location: ../protected_pages/profile.php?tab=support_and_disputes');
exit();