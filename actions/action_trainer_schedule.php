<?php

declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/scheduled_class.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (!isset($_SESSION['user_id'])) {
    if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
    header("Location: /login.php");
    exit;
}

 $db = getDatabaseConnection();
 $user = User::getById($db, (int)$_SESSION['user_id']);

if (!$user || $user->role !== 'Trainer') {
    if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
    header("Location: /index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
        $_SESSION['erro'] = "Invalid CSRF token.";
        header("Location: ../protected_pages/profile.php?tab=my_schedule");
        exit;
    }

    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'edit') {
            $id = (int)$_POST['id'];

            $class = ScheduledClass::getByIdForAdmin($db, $id);

            if (!$class) {
                throw new Exception("Class not found.");
            }

            if ($class->trainer_id !== $user->id) {
                throw new Exception("You are not authorized to edit this class.");
            }

            $trainer_id = (int)$class->trainer_id;
            $start_time = $_POST['start_time'];
            $end_time = $_POST['end_time'];
            $capacity = (int)$_POST['capacity'];

            if (strtotime($start_time) >= strtotime($end_time)) {
                throw new Exception("End time must be after start time.");
            }

            $success = ScheduledClass::updateSchedule($db, $id, $trainer_id, $start_time, $end_time, $capacity, $class->status);
            
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                if ($success) {
                    echo json_encode(['status' => 'success', 'message' => "Schedule updated successfully."]);
                } else {
                    echo json_encode(['status' => 'error', 'message' => "Failed to update schedule."]);
                }
                exit();
            }

            $_SESSION['success_message'] = "Schedule updated successfully.";
        }
    } catch (\PDOException $e) {
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => "Database error: " . $e->getMessage()]);
            exit();
        }
        $_SESSION['erro'] = "Database error: " . $e->getMessage();
    } catch (\Exception $e) {
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit();
        }
        $_SESSION['erro'] = $e->getMessage();
    }
}

header("Location: ../protected_pages/profile.php?tab=my_schedule");
exit;