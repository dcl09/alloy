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

if (!isset($_POST['user_id']) || !isset($_POST['current_status'])) {
    $_SESSION['error_message'] = "Dados inválidos para alteração de estado.";
    header('Location: ../protected_pages/profile.php?tab=users');
    exit();
}

$target_user_id = (int)$_POST['user_id'];
$current_status = (int)$_POST['current_status'];

if ($target_user_id === $current_user->id) {
    $_SESSION['error_message'] = "Não podes desativar a tua própria conta de Administrador!";
    header('Location: ../protected_pages/profile.php?tab=users');
    exit();
}

$sucesso = User::toggleActive($db, $target_user_id, $current_status);

if ($sucesso) {
    $_SESSION['success_message'] = "Estado do utilizador atualizado com sucesso!";
} else {
    $_SESSION['error_message'] = "Erro ao tentar atualizar o estado do utilizador.";
}

header('Location: ../protected_pages/profile.php?tab=users');
exit();
