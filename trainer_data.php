<?php
declare(strict_types = 1);
session_start();

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

require_once(__DIR__ . '/database/connection.db.php');
require_once(__DIR__ . '/database/user.class.php');
require_once(__DIR__ . '/templates/common.php');
require_once(__DIR__ . '/templates/trainer_data.php');

$db = getDatabaseConnection();
$user = User::getById($db, (int)$_SESSION['user_id']);

if (!$user || $user->role !== 'Trainer') {
  header("Location: profile.php");
  exit();
}

$menu_items = [
  ['label' => 'Visão Geral',       'link' => 'profile.php',       'active' => false],
  ['label' => 'Horários',          'link' => 'horarios.php',      'active' => false],
  ['label' => 'Treinadores',       'link' => 'treinadores.php',   'active' => false],
  ['label' => 'Definições',        'link' => 'definicoes.php',    'active' => false],
  ['label' => 'Dados de Treinador', 'link' => 'trainer_data.php', 'active' => true]
];

$mensagem_sucesso = $_SESSION['mensagem_sucesso'] ?? '';
unset($_SESSION['mensagem_sucesso']);

output_header('Dados de Treinador', 'profile', ['/css/pages/profile.css']);
output_trainer_data($user, $mensagem_sucesso, $menu_items);
output_footer();
?>