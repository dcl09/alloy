<?php

declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/gym_class.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (!isset($_SESSION['user_id'])) {
    if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
    header("Location: /login.php");
    exit;
}

 $db = getDatabaseConnection();
 $user = User::getById($db, (int)$_SESSION['user_id']);

if (!$user || $user->role !== 'Admin') {
    if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
    header("Location: /index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
        $_SESSION['erro'] = "Invalid CSRF token.";
        header("Location: ../protected_pages/profile.php?tab=class_catalog");
        exit;
    }

    $action = $_POST['action'] ?? '';
    $id = isset($_POST['id']) ? (int)$_POST['id'] : null;

    try {
        if ($action === 'create') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $category = trim($_POST['category'] ?? '');

            $image_url = $_POST['existing_image'] ?? '';
            if (isset($_FILES['class_image']) && $_FILES['class_image']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['class_image']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                    $new_name = 'class_' . time() . '.' . $ext;
                    if (!is_dir(__DIR__ . '/../img/uploads')) mkdir(__DIR__ . '/../img/uploads', 0777, true);
                    if (move_uploaded_file($_FILES['class_image']['tmp_name'], __DIR__ . '/../img/uploads/' . $new_name)) {
                        $image_url = 'img/uploads/' . $new_name;
                    }
                }
            }

            if ($image_url === '') $image_url = 'img/classes/default.jpeg';

            if (empty($name) || empty($category)) {
                throw new Exception("Class Name and Category are required.");
            }

            GymClass::create($db, $name, $description, $image_url, $category);
            $_SESSION['success_message'] = "Class created successfully.";
        } elseif ($action === 'edit' && $id) {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $category = trim($_POST['category'] ?? '');

            $image_url = $_POST['existing_image'] ?? '';
            if (isset($_FILES['class_image']) && $_FILES['class_image']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['class_image']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                    $new_name = 'class_' . time() . '.' . $ext;
                    if (!is_dir(__DIR__ . '/../img/uploads')) mkdir(__DIR__ . '/../img/uploads', 0777, true);
                    if (move_uploaded_file($_FILES['class_image']['tmp_name'], __DIR__ . '/../img/uploads/' . $new_name)) {
                        $image_url = 'img/uploads/' . $new_name;
                    }
                }
            }

            if ($image_url === '') $image_url = 'img/classes/default.jpeg';

            GymClass::update($db, $id, $name, $description, $image_url, $category);
            $_SESSION['success_message'] = "Class updated successfully.";
        } elseif ($action === 'delete' && $id) {
            GymClass::delete($db, $id);
            
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['status' => 'success', 'message' => "Class deleted successfully."]);
                exit();
            }
            
            $_SESSION['success_message'] = "Class deleted successfully.";
        } else {
            $_SESSION['erro'] = "Invalid action.";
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
            echo json_encode(['status' => 'error', 'message' => "Error: " . $e->getMessage()]);
            exit();
        }
        $_SESSION['erro'] = "Error: " . $e->getMessage();
    }
}

header("Location: ../protected_pages/profile.php?tab=class_catalog");
exit;