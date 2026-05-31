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

 $user = User::getById(getDatabaseConnection(), (int)$_SESSION['user_id']);

if (!$user || $user->role !== 'Admin') {
    if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
    header("Location: /index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
        $_SESSION['erro'] = "Invalid CSRF token.";
        header("Location: ../protected_pages/profile.php?tab=schedule_management");
        exit;
    }

    $db = getDatabaseConnection();
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'create') {
            $gym_class_id = (int)$_POST['gym_class_id'];
            $trainer_id = (int)$_POST['trainer_id'];
            $gym_id = (int)$_POST['gym_id'];
            $start_time = str_replace('T', ' ', $_POST['start_time']);
            $end_time = str_replace('T', ' ', $_POST['end_time']);
            $capacity = (int)$_POST['capacity'];

            ScheduledClass::createSchedule($db, $gym_class_id, $trainer_id, $gym_id, $start_time, $end_time, $capacity);
            $_SESSION['success_message'] = "Class scheduled successfully.";
        } elseif ($action === 'edit') {
            $id = (int)$_POST['id'];
            $trainer_id = (int)$_POST['trainer_id'];
            $start_time = $_POST['start_time'];
            $end_time = $_POST['end_time'];
            $capacity = (int)$_POST['capacity'];
            $status = $_POST['status'] ?? 'Scheduled';

            ScheduledClass::updateSchedule($db, $id, $trainer_id, $start_time, $end_time, $capacity, $status);
            $_SESSION['success_message'] = "Schedule updated successfully.";
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            ScheduledClass::deleteSchedule($db, $id);

            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['status' => 'success', 'message' => "Scheduled class removed."]);
                exit();
            }
            
            $_SESSION['success_message'] = "Scheduled class removed.";
        }
    } catch (\PDOException $e) {
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => "Database error: " . $e->getMessage()]);
            exit();
        }
        $_SESSION['erro'] = "Database error: " . $e->getMessage();
    }
}

header("Location: ../protected_pages/profile.php?tab=schedule_management");
exit;