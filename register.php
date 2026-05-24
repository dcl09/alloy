<?php
  declare(strict_types = 1);
  session_start();

  if (isset($_SESSION['user_id'])) {
      header("Location: profile.php");
      exit();
  }

  require_once(__DIR__ . '/templates/common.php');
  require_once(__DIR__ . '/templates/register.php');

  $erro = "";
  if (isset($_SESSION['erro_registo'])) {
      $erro = $_SESSION['erro_registo'];
      unset($_SESSION['erro_registo']);
  }

  output_header('Registo', 'register', ['css/pages/login.css']);
  output_register($erro);
  output_footer();
?>