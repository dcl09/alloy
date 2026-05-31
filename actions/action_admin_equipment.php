<?php

declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit();
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit();
}

$db = getDatabaseConnection();
$current_user = User::getById($db, (int)$_SESSION['user_id']);

if (!$current_user || $current_user->role !== 'Admin') {
    http_response_code(403);
    exit();
}

$action = $_POST['action'] ?? '';

try {
    if ($action === 'create') {
        $name = trim($_POST['name'] ?? '');
        $status = $_POST['status'] ?? 'Available';

        if (empty($name)) {
            $_SESSION['error_message'] = "Equipment name cannot be empty.";
            header('Location: ../protected_pages/profile.php?tab=equipment&action=create');
            exit();
        }

        $stmt = $db->prepare("INSERT INTO Equipment (identifier, status) VALUES (?, ?)");
        $stmt->execute([$name, $status]);
        $_SESSION['success_message'] = "Equipment added successfully!";

    } elseif ($action === 'toggle_status') {
        $id = (int)($_POST['equipment_id'] ?? 0);
        $currentStatus = $_POST['current_status'] ?? 'Available';
        $newStatus = ($currentStatus === 'Maintenance') ? 'Available' : 'Maintenance';

        $stmt = $db->prepare("UPDATE Equipment SET status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $id]);
        $_SESSION['success_message'] = "Equipment status updated to '$newStatus'!";

    } elseif ($action === 'delete') {
        $id = (int)($_POST['equipment_id'] ?? 0);

        $stmt = $db->prepare("DELETE FROM Equipment WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success_message'] = "Equipment removed from inventory.";
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "Database error: " . $e->getMessage();
}

header('Location: ../protected_pages/profile.php?tab=equipment');
exit();