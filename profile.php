<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$db = new SQLite3('database/database.db');
$id_logado = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novo_nome = $_POST['name'];
    $novo_email = $_POST['email'];
    $novo_telefone = $_POST['phone'];

    $stmt_atual = $db->prepare("SELECT profile_image_url FROM User WHERE id = :id");
    $stmt_atual->bindValue(':id', $id_logado, SQLITE3_INTEGER);
    $user_atual = $stmt_atual->execute()->fetchArray(SQLITE3_ASSOC);
    $foto_final = $user_atual['profile_image_url'] ?? null;

    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $ficheiro_temporario = $_FILES['foto_perfil']['tmp_name'];
        $nome_original = $_FILES['foto_perfil']['name'];
        $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));

        $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($extensao, $extensoes_permitidas)) {
            
            if (!is_dir('img/uploads')) {
                mkdir('img/uploads', 0777, true);
            }

            $nome_final_foto = 'foto_user_' . $id_logado . '_' . time() . '.' . $extensao;
            $caminho_destino = 'img/uploads/' . $nome_final_foto;

            if (move_uploaded_file($ficheiro_temporario, $caminho_destino)) {
                $foto_final = $caminho_destino;
            }
        }
    }

    $query_update = "UPDATE User 
                     SET name = :name, email = :email, phone = :phone, profile_image_url = :foto 
                     WHERE id = :id";
                     
    $stmt_update = $db->prepare($query_update);
    $stmt_update->bindValue(':name', $novo_nome, SQLITE3_TEXT);
    $stmt_update->bindValue(':email', $novo_email, SQLITE3_TEXT);
    $stmt_update->bindValue(':phone', $novo_telefone, SQLITE3_TEXT);
    $stmt_update->bindValue(':foto', $foto_final, SQLITE3_TEXT);
    $stmt_update->bindValue(':id', $id_logado, SQLITE3_INTEGER);
    
    if ($stmt_update->execute()) {
        $_SESSION['mensagem_sucesso'] = "Perfil e foto atualizados com sucesso!";
        header("Location: profile.php");
        exit();
    }
}

$mensagem_sucesso = "";
if (isset($_SESSION['mensagem_sucesso'])) {
    $mensagem_sucesso = $_SESSION['mensagem_sucesso'];
    unset($_SESSION['mensagem_sucesso']);
}

$query = "SELECT User.*, Plan.name AS plan_name 
          FROM User 
          LEFT JOIN Plan ON User.plan_id = Plan.id 
          WHERE User.id = :id";

$stmt = $db->prepare($query);
$stmt->bindValue(':id', $id_logado, SQLITE3_INTEGER);
$result = $stmt->execute();
$user = $result->fetchArray(SQLITE3_ASSOC);
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profile | GYM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@400;700;800;900&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="css/main.css" />
    <link rel="stylesheet" href="css/pages/profile.css" />
  </head>
  <body>
    <nav class="main-header">
      <div class="header-container">
        <a href="index.html" class="logo">GYM</a>

        <div class="main-nav">
          <a href="index.html">Home</a>
          <a href="classes.html">Group Classes</a>
        </div>

        <div class="header-actions">
          <a href="profile.html" class="btn btn-primary btn-sm">Private Area</a>
          <span class="material-symbols-outlined icon-user" aria-label="Profile">person</span>
        </div>
      </div>
    </nav>

    <main class="main-content pt-header flex flex-1 container">
      <div class="profile-wrapper">

        <aside class="sidebar">
          <div class="sidebar-profile-info">
            <img src="<?php echo $user['profile_image_url'] ?? 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png'; ?>" class="sidebar-avatar" alt="Foto de Perfil">
            <h3 class="sidebar-name">
              <?php echo $user['name']; ?>
            </h3>
            <p class="sidebar-plan">
              <?php echo $user['plan_name'] ?? 'Sem Plano'; ?>
            </p>
          </div>

          <nav class="sidebar-nav">
            <ul>
              <li class="active"><a href="profile.html">Visão Geral</a></li>
              <li><a href="horarios.html">Horários</a></li>
              <li><a href="treinadores.html">Treinadores</a></li>
              <li><a href="definicoes.html">Definições</a></li>
            </ul>
          </nav>

          <div class="sidebar-footer">
            <div class="sidebar-nav">
              <a href="logout.php" class="btn btn-primary"> Logout </a>
            </div>
          </div>

        </aside>

        <section class="profile-body">

          <header class="flex justify-between items-end mb-8">
            <div>
              <span class="text-xs uppercase text-muted">Visão Geral</span>
              <h1 class="text-xl font-bold text-on-surface">Painel de Controlo</h1>
            </div>

            <div class="widget-highlight">
              <small class="block text-xs uppercase text-muted">Proxima Aula</small>
              <strong class="text-base text-on-surface">AB:CD</strong>
            </div>
          </header>

          <div class="profile-grid">

            <article class="card p-6">
              <h2 class="text-lg font-bold text-on-surface mb-6">Informações Pessoais</h2>

              <?php if (!empty($mensagem_sucesso)): ?>
                <p style="color: #4caf50; font-size: 14px; margin-bottom: 24px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                  <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
                  <?php echo $mensagem_sucesso; ?>
                </p>
              <?php endif; ?>

              <form method="POST" action="profile.php" enctype="multipart/form-data">
                <div class="info-grid">
                  <div class="flex flex-col gap-2">
                    <label class="form-label" for="name">Nome Completo</label>
                    <input type="text" id="name" name="name" value="<?php echo $user['name']; ?>" class="input-base w-full" required>
                  </div>

                  <div class="flex flex-col gap-2">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" class="input-base w-full" required>
                  </div>

                  <div class="flex flex-col gap-2">
                    <label class="form-label" for="phone">Numero de Telémovel</label>
                    <input type="text" id="phone" name="phone" value="<?php echo $user['phone'] ?? ''; ?>" class="input-base w-full">
                  </div>

                  <div class="flex flex-col gap-2">
                    <label class="form-label" for="foto_perfil">Alterar Foto de Perfil</label>
                    <input type="file" id="foto_perfil" name="foto_perfil" class="input-base w-full" accept="image/*" style="padding: 6px;">
                  </div>
                </div>

                <div class="flex gap-4 justify-end">
                  <button type="reset" class="btn btn-reset">Remover Tudo</button>
                  <button type="submit" class="btn btn-neutral btn-md">Guardar</button>
                </div>
              </form>
            </article>

            <div class="profile-grid-right">

              <article class="card p-6">
                <h2 class="text-lg font-bold text-on-surface mb-6">Maquinas a ser usadas</h2>

                <div class="list-item-split">
                  <span class="text-muted">Passadeiras</span>
                  <strong class="text-tertiary">X/10 Livres</strong>
                </div>

                <div class="list-item-split">
                  <span class="text-muted">Bicicletas</span>
                  <strong class="text-tertiary">Y/10 Livres</strong>
                </div>

                <div class="list-item-split">
                  <span class="text-muted">Bancos</span>
                  <strong class="text-tertiary">Z/10 Livres</strong>
                </div>
              </article>

              <div class="card-bordered-center">
                <small class="text-sm font-semibold text-on-surface">Precisas de ajuda com o teu plano?</small>
                <button class="btn btn-primary btn-md">Falar com um Treinador</button>
              </div>

            </div>

            <article class="card p-6 profile-grid-full">
              <h2 class="text-lg font-bold text-on-surface mb-6">Próximas Aulas</h2>

              <div class="list-item-split items-center">
                <div class="flex flex-col">
                  <strong class="text-base text-on-surface">Aula 1</strong>
                  <span class="text-sm text-muted">Treinador 1</span>
                </div>
                <div class="text-on-surface">Dia, Hora</div>
                <button type="button" class="btn btn-danger btn-sm">Cancelar</button>
              </div>

              <div class="list-item-split items-center">
                <div class="flex flex-col">
                  <strong class="text-base text-on-surface">Aula 2</strong>
                  <span class="text-sm text-muted">Treinador 2</span>
                </div>
                <div class="text-on-surface">Dia, Hora</div>
                <button type="button" class="btn btn-danger btn-sm">Cancelar</button>
              </div>

              <div class="list-item-split items-center">
                <div class="flex flex-col">
                  <strong class="text-base text-on-surface">Aula 3</strong>
                  <span class="text-sm text-muted">Treinador 3</span>
                </div>
                <div class="text-on-surface">Dia, Hora</div>
                <button type="button" class="btn btn-danger btn-sm">Cancelar</button>
              </div>
            </article>

          </div>

        </section>
      </div>
    </main>

    <footer class="main-footer">
      <div class="footer-container">
        <div class="footer-brand">
          <p class="footer-logo">GYM</p>
          <p class="footer-desc">
            The leading fitness club network in Portugal, focused on delivering
            premium training experiences and real results
          </p>
        </div>

        <nav class="footer-nav" aria-label="Explore">
          <h3 class="footer-title">Explore</h3>
          <ul>
            <li><a href="#">Gyms</a></li>
            <li><a href="classes.html">Group Classes</a></li>
          </ul>
        </nav>

        <nav class="footer-nav" aria-label="Legal">
          <h3 class="footer-title">Legal</h3>
          <ul>
            <li><a href="#">Privacy</a></li>
            <li><a href="#">Terms</a></li>
            <li><a href="#">Contacts</a></li>
          </ul>
        </nav>
      </div>

      <div class="footer-bottom">
        <p>© 2026 GYM Health &amp; Fitness. All rights reserved.</p>
      </div>
    </footer>
  </body>
</html>
