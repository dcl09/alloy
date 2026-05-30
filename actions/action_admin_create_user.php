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

$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? 'Member';

if (empty($first_name) || empty($last_name) || empty($username) || empty($email) || empty($password) || empty($phone)) {
    $_SESSION['error_message'] = "All fields are required.";
    header('Location: ../protected_pages/profile.php?tab=users&action=create');
    exit();
}

try {
    $sucesso = User::createByAdmin($db, $username, $email, $password, $first_name, $last_name, $role, $phone);

    if ($sucesso) {
        $_SESSION['success_message'] = "Account for $role created successfully!";
        header('Location: ../protected_pages/profile.php?tab=users');
    } else {
        $_SESSION['error_message'] = "Failed to create the account.";
        header('Location: ../protected_pages/profile.php?tab=users&action=create');
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "The username or e-mail is already in use.";
    header('Location: ../protected_pages/profile.php?tab=users&action=create');
}
exit();
