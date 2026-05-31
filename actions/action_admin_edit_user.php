<?php

declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit();
}

$db = getDatabaseConnection();
$current_user = User::getById($db, (int)$_SESSION['user_id']);

if (!$current_user || $current_user->role !== 'Admin') {
    header('Location: ../profile.php');
    exit();
}

$target_id = (int)($_POST['user_id'] ?? 0);
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? 'Member';

$plan_id = !empty($_POST['plan_id']) ? (int)$_POST['plan_id'] : null;

if ($target_id === 0 || empty($first_name) || empty($username) || empty($email) || empty($phone)) {
    $_SESSION['error_message'] = "All mandatory fields must be filled.";
    header("Location: ../protected_pages/profile.php?tab=users&action=edit&id=$target_id");
    exit();
}

try {
    $sucesso = User::updateByAdmin($db, $target_id, $username, $email, $first_name, $last_name, $phone, $role, $password, $plan_id);

    if ($sucesso) {
        $_SESSION['success_message'] = "Account updated successfully!";
        header('Location: ../protected_pages/profile.php?tab=users');
    } else {
        $_SESSION['error_message'] = "Failed to update the account.";
        header("Location: ../protected_pages/profile.php?tab=users&action=edit&id=$target_id");
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "The username or e-mail is already in use.";
    header("Location: ../protected_pages/profile.php?tab=users&action=edit&id=$target_id");
}
exit();
