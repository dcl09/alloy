<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$db = new SQLite3('database/database.db');

$id_logado = $_SESSION['user_id'];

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
    <title>Group Classes | GYM</title>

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
    <link rel="stylesheet" href="css/components.css" />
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
          <a href="profile.html" class="btn-privada selecionado">Private Area</a>
          <span class="material-symbols-outlined icon-user" aria-label="Profile">person</span>
        </div>
      </div>
    </nav>

    <main class="main-content main-content-profile container">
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
              <a href="logout.php" class="btn btn-primary btn-sidebar"> Logout </a>
            </div>
          </div>

        </aside>

        <section class="profile-body">

          <header class="profile-header">
            <div class="profile-header-title">
              <span>Visão Geral</span>
              <h1>Painel de Controlo</h1>
            </div>

            <div class="proxima-aula-widget">
              <small>Proxima Aula</small>
              <strong>AB:CD</strong>
            </div>
          </header>

          <div class="profile-grid">

            <article class="panel">
              <h2>Informações Pessoais</h2>

              <form class="form-perfil">
                <div class="info-grid">
                  <div class="info-field">
                    <label class="form-label-profile">Nome Completo</label>
                    <input type="text" value="<?php echo $user['name']; ?>" class="form-control-profile">
                  </div>

                  <div class="info-field">
                    <label class="form-label-profile">Email</label>
                    <input type="email" value="<?php echo $user['email']; ?>" class="form-control-profile">
                  </div>

                  <div class="info-field">
                    <label class="form-label-profile">Numero de Telémovel</label>
                    <input type="text" value="900 000 000" class="form-control-profile">
                  </div>
                </div>

                <div class="form-actions">
                  <button type="reset" class="btn-reset">Remover Tudo</button>
                  <button type="submit" class="btn-save">Guardar</button>
                </div>
              </form>
            </article>

            <div class="profile-grid-right">

              <article class="panel">
                <h2>Maquinas a ser usadas</h2>

                <div class="machine-row">
                  <span>Passadeiras</span>
                  <strong>X/10 Livres</strong>
                </div>

                <div class="machine-row">
                  <span>Bicicletas</span>
                  <strong>Y/10 Livres</strong>
                </div>

                <div class="machine-row">
                  <span>Bancos</span>
                  <strong>Z/10 Livres</strong>
                </div>
              </article>

              <div class="trainer-panel">
                <small>Precisas de ajuda com o teu plano?</small>
                <button class="btn-trainer">Falar com um Treinador</button>
              </div>

            </div>

            <article class="panel profile-grid-full">
              <h2>Próximas Aulas</h2>

              <div class="class-row">
                <div class="class-row-info">
                  <strong>Aula 1</strong>
                  <span>Treinador 1</span>
                </div>
                <div class="class-row-time">Dia, Hora</div>
                <button type="button" class="class-row-cancel">Cancelar</button>
              </div>

              <div class="class-row">
                <div class="class-row-info">
                  <strong>Aula 2</strong>
                  <span>Treinador 2</span>
                </div>
                <div class="class-row-time">Dia, Hora</div>
                <button type="button" class="class-row-cancel">Cancelar</button>
              </div>

              <div class="class-row">
                <div class="class-row-info">
                  <strong>Aula 3</strong>
                  <span>Treinador 3</span>
                </div>
                <div class="class-row-time">Dia, Hora</div>
                <button type="button" class="class-row-cancel">Cancelar</button>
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
