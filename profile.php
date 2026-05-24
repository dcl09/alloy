<?php
  declare(strict_types = 1);
  session_start();

  if (!isset($_SESSION['user_id'])) {
    die(header('Location: login.php'));
  }

  require_once(__DIR__ . '/database/connection.db.php');
  require_once(__DIR__ . '/database/user.class.php');
  require_once(__DIR__ . '/templates/common.php');
  require_once(__DIR__ . '/templates/profile.php');

  $db = getDatabaseConnection();
  
  $user = User::getById($db, (int)$_SESSION['user_id']);

  if (!$user) {
    die(header('Location: logout.php'));
  }

  $mensagem_sucesso = "";
  if (isset($_SESSION['mensagem_sucesso'])) {
    $mensagem_sucesso = $_SESSION['mensagem_sucesso'];
    unset($_SESSION['mensagem_sucesso']);
  }

  $menu_items = [
    ['label' => 'Visão Geral', 'link' => 'profile.php', 'active' => true],
    ['label' => 'Horários', 'link' => 'horarios.php', 'active' => false],
    ['label' => 'Treinadores', 'link' => 'treinadores.php', 'active' => false],
    ['label' => 'Definições', 'link' => 'definicoes.php', 'active' => false]
  ];

  if ($user->role === 'Trainer') {
    $menu_items[] = ['label' => 'Dados de Treinador', 'link' => 'trainer_data.php', 'active' => false];
  }

  output_header('Profile', 'profile', ['/css/pages/profile.css']);
  output_profile($user, $mensagem_sucesso, $menu_items);
  output_footer();
?>