<?php
declare(strict_types = 1);
session_start();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');

if (isset($_SESSION['user_id'])) {
    header("Location: ../profile.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = getDatabaseConnection();
        
        $username = trim($_POST['username']);
        $firstName = trim($_POST['first_name']);
        $lastName = !empty($_POST['last_name']) ? trim($_POST['last_name']) : null;
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $password = $_POST['password'];

        if (empty($username) || empty($firstName) || empty($email) || empty($phone) || empty($password)) {
            $_SESSION['erro_registo'] = "Por favor, preenche todos os campos obrigatórios!";
            header("Location: ../register.php");
            exit();
        }

        $sucesso = User::register($db, $username, $email, $password, $firstName, $lastName, $phone);

        if ($sucesso) {
            header("Location: ../login.php");
            exit();
        } else {
            $_SESSION['erro_registo'] = "Não foi possível criar a conta. Tenta novamente.";
        }

    } catch (PDOException $e) {
        if (str_contains($e->getMessage(), 'UNIQUE')) {
            $_SESSION['erro_registo'] = "O Username ou o E-mail já estão registados!";
        } else {
            $_SESSION['erro_registo'] = "Erro na base de dados: " . $e->getMessage();
        }
    }
}

header("Location: ../register.php");
exit();
?>