<?php
  declare(strict_types = 1);
  session_start();

  if (isset($_SESSION['user_id'])) {
      header("Location: profile.php");
      exit();
  }

  require_once(__DIR__ . '/templates/common.php');
  require_once(__DIR__ . '/templates/login.php');

  $erro = "";
  if (isset($_SESSION['erro_login'])) {
      $erro = $_SESSION['erro_login'];
      unset($_SESSION['erro_login']);
  }

  output_header('Login', 'login', ['css/pages/login.css']);
  output_login($erro);
  output_footer();
?>