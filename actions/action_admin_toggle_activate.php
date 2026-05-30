<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (!isset($_SESSION['user_id'])) {
    if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
    header('Location: ../login.php');
    exit();
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
    $_SESSION['error_message'] = "Invalid CSRF token.";
    header('Location: ../protected_pages/profile.php?tab=users');
    exit();
}

 $db = getDatabaseConnection();
 $current_user = User::getById($db, (int)$_SESSION['user_id']);

if (!$current_user || $current_user->role !== 'Admin') {
    if (isset($_POST['ajax'])) { http_response_code(403); exit(); }
    header('Location: ../profile.php');
    exit();
}

if (!isset($_POST['user_id']) || !isset($_POST['current_status'])) {
    $error = "Dados inválidos para alteração de estado.";
    if (isset($_POST['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => $error]);
        exit();
    }
    $_SESSION['error_message'] = $error;
    header('Location: ../protected_pages/profile.php?tab=users');
    exit();
}

 $target_user_id = (int)$_POST['user_id'];
 $current_status = (int)$_POST['current_status'];

if ($target_user_id === $current_user->id) {
    $error = "Não podes desativar a tua própria conta de Administrador!";
    if (isset($_POST['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => $error]);
        exit();
    }
    $_SESSION['error_message'] = $error;
    header('Location: ../protected_pages/profile.php?tab=users');
    exit();
}

 $sucesso = User::toggleActive($db, $target_user_id, $current_status);

if (isset($_POST['ajax'])) {
    header('Content-Type: application/json');
    if ($sucesso) {
        $new_status = ($current_status === 1) ? 0 : 1;
        echo json_encode([
            'status' => 'success',
            'message' => "Estado do utilizador atualizado com sucesso!",
            'new_status' => $new_status
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => "Erro ao tentar atualizar o estado do utilizador."]);
    }
    exit();
}

if ($sucesso) {
    $_SESSION['success_message'] = "Estado do utilizador atualizado com sucesso!";
} else {
    $_SESSION['error_message'] = "Erro ao tentar atualizar o estado do utilizador.";
}

header('Location: ../protected_pages/profile.php?tab=users');
exit();