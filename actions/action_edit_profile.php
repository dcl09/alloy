<?php

declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (!isset($_SESSION['user_id'])) {
    die(header("Location: ../login.php"));
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit();
}

$db = getDatabaseConnection();
$id_logado = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = User::getById($db, $id_logado);

    if ($user !== null) {
        if (isset($_POST['first_name'])) {
            $user->firstName = $_POST['first_name'];
        }

        if (isset($_POST['last_name'])) {
            $user->lastName = !empty($_POST['last_name']) ? $_POST['last_name'] : null;
        }

        if (isset($_POST['email'])) {
            $user->email = $_POST['email'];
        }

        if (isset($_POST['phone'])) {
            $user->phone = $_POST['phone'];
        }

        if (isset($_POST['bio'])) {
            $user->bio = !empty($_POST['bio']) ? $_POST['bio'] : null;
        }

        if (isset($_POST['specializations'])) {
            $user->specializations = !empty($_POST['specializations']) ? $_POST['specializations'] : null;
        }

        if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
            $ficheiro_temporario = $_FILES['foto_perfil']['tmp_name'];
            $nome_original = $_FILES['foto_perfil']['name'];
            $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));

            $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array($extensao, $extensoes_permitidas)) {

                if (!is_dir('../img/uploads')) {
                    mkdir('../img/uploads', 0777, true);
                }

                $nome_final_foto = 'foto_user_' . $id_logado . '_' . time() . '.' . $extensao;
                $caminho_destino = '../img/uploads/' . $nome_final_foto;

                if (move_uploaded_file($ficheiro_temporario, $caminho_destino)) {
                    $user->profile_image_url = 'img/uploads/' . $nome_final_foto;
                }
            }
        }

        if ($user->save($db)) {
            $_SESSION['success_message'] = "Perfil atualizado com sucesso!";
        }
    }
}

$pagina_destino = 'profile.php';

if (!empty($_POST['current_tab'])) {
    $pagina_destino .= '?tab=' . urlencode($_POST['current_tab']);
}

header("Location: ../protected_pages/" . $pagina_destino);
exit();
