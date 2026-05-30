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


$pagina_destino = 'protected_pages/profile.php?tab=security';
if (isset($_POST['pagina_origem'])) {
    $pagina_destino = $_POST['pagina_origem'];
}

if (empty($_POST['current_password']) || empty($_POST['new_password']) || empty($_POST['confirm_password'])) {
    $_SESSION['error'] = 'Preenche todos os campos.';
    header("Location: ../" . $pagina_destino);
    exit();
}

$current = $_POST['current_password'];
$new = $_POST['new_password'];
$confirm = $_POST['confirm_password'];

if ($new !== $confirm) {
    $_SESSION['error'] = 'A nova palavra-passe e a confirmação não coincidem.';
    header("Location: ../" . $pagina_destino);
    exit();
}

$db = getDatabaseConnection();
$userId = (int)$_SESSION['user_id'];

$stmt = $db->prepare('SELECT password FROM User WHERE id = ?');
$stmt->execute([$userId]);
$row = $stmt->fetch();

if (!$row || !password_verify($current, $row['password'])) {
    $_SESSION['error'] = 'A palavra-passe atual está incorreta.';
    header("Location: ../" . $pagina_destino);
    exit();
}


$newHash = password_hash($new, PASSWORD_DEFAULT);
$updateStmt = $db->prepare('UPDATE User SET password = ? WHERE id = ?');
$updateStmt->execute([$newHash, $userId]);

$_SESSION['success'] = 'Palavra-passe atualizada com sucesso!';
header("Location: ../" . $pagina_destino);
exit();