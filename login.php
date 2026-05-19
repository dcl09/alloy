<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit();
}

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new SQLite3('database/database.db');
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM User WHERE username = :user AND password = :pass");
    $stmt->bindValue(':user', $username, SQLITE3_TEXT);
    $stmt->bindValue(':pass', $password, SQLITE3_TEXT);
    
    $result = $stmt->execute();
    $user = $result->fetchArray(SQLITE3_ASSOC);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        
        header("Location: profile.php");
        exit();
    } else {
        $erro = "Username ou Password incorretos!";
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | GYM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@400;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="css/main.css" />
    <link rel="stylesheet" href="css/pages/login.css" />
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
          <a href="profile.php" class="btn btn-primary btn-sm">Private Area</a>
          <span class="material-symbols-outlined icon-user" aria-label="Profile"
            >person</span
          >
        </div>
      </div>
    </nav>

    <main class="main-content pt-header flex flex-1 items-center justify-center container">
      <div class="w-full max-w-lg">
        
        <article class="card p-8">
          <h2 class="text-xl font-bold text-on-surface mb-2">Iniciar Sessão</h2>
          <p class="text-sm text-muted mb-8">Insere os teus dados para aceder à tua Área Privada</p>

          <?php if (!empty($erro)): ?>
            <div class="error-message flex items-center gap-2">
                <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
                <?php echo $erro; ?>
            </div>
          <?php endif; ?>

          <form method="POST" action="login.php">
            <div class="flex flex-col gap-4 mb-8">
              
              <div class="flex flex-col gap-2">
                <label class="form-label" for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Ex: admin" class="input-base w-full" required>
              </div>

              <div class="flex flex-col gap-2">
                <label class="form-label" for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="••••••••" class="input-base w-full" required>
              </div>

            </div>

            <div class="flex justify-end gap-4">
              <button type="submit" class="btn btn-primary btn-md">Entrar</button>
            </div>
          </form>

        </article>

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
