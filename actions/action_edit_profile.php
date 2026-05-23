<?php
declare(strict_types = 1);
session_start();

if (!isset($_SESSION['user_id'])) {
    die(header("Location: ../login.php"));
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');

$db = getDatabaseConnection();
$id_logado = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = User::getById($db, $id_logado);

    if ($user !== null) {
        $user->firstName = $_POST['first_name'];
        $user->lastName = !empty($_POST['last_name']) ? $_POST['last_name'] : null;
        $user->email = $_POST['email'];
        $user->phone = $_POST['phone'];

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
            $_SESSION['mensagem_sucesso'] = "Perfil atualizado com sucesso!";
        }
    }
}

header("Location: ../profile.php");
exit();
?>