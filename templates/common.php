<?php
require_once(__DIR__ . '/../includes/csrf.php');

function output_header(string $title, string $active, array $css_extra = [], array $js_extra = [])
{
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
  $is_logged_in = isset($_SESSION['user_id']);
?>
  <!doctype html>
  <html lang="en">

  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($title) ?> | ALLOY</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@400;700;800;900&display=swap"
      rel="stylesheet" />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
      rel="stylesheet" />

    <link rel="stylesheet" href="/css/main.css" />
    <?php foreach ($css_extra as $css) { ?>
      <link rel="stylesheet" href="<?= htmlspecialchars($css) ?>" />
    <?php } ?>
    <script src="/js/main.js" defer></script>
    <?php foreach ($js_extra as $js) { ?>
      <script src="<?= htmlspecialchars($js) ?>" defer></script>
    <?php } ?>
  </head>

  <body>
    <nav class="main-header">
      <div class="header-container">
        <button class="mobile-menu-toggle" id="menu-toggle" aria-label="Open Menu">
          <span class="material-symbols-outlined">menu</span>
        </button>
        <a href="/index.php" class="logo">ALLOY</a>

        <div class="main-nav">
          <a href="/index.php" <?= ($active === 'home') ? 'class="active"' : '' ?>>Home</a>
          <a href="/classes.php" <?= ($active === 'classes') ? 'class="active"' : '' ?>>Group Classes</a>
          <a href="/trainers.php" <?= ($active === 'trainers') ? 'class="active"' : '' ?>>Trainers</a>
          <a href="/equipment.php" <?= ($active === 'equipment') ? 'class="active"' : '' ?>>Equipment</a>
        </div>

        <div class="header-actions">
          <?php if ($is_logged_in): ?>
            <a href="/protected_pages/profile.php" class="btn btn-primary btn-sm">Private Area</a>
            <a href="/protected_pages/profile.php" aria-label="Profile" class="text-primary">
              <span class="material-symbols-outlined icon-user">person</span>
            </a>
          <?php else: ?>
            <a href="/login.php" class="btn btn-ghost btn-sm">Login</a>
            <a href="/register.php" class="btn btn-primary btn-sm">Register</a>
          <?php endif; ?>
        </div>
      </div>
    </nav>

  <?php }

function output_footer()
{
  $is_logged_in = isset($_SESSION['user_id']);
  $grid_class = $is_logged_in ? 'footer-logged-in' : 'footer-logged-out';
  ?>
    <footer class="main-footer">
      <div class="footer-container <?= $grid_class ?>">
        <div class="footer-brand">
          <p class="footer-logo">ALLOY</p>
          <p class="footer-desc">
            The leading fitness club network in Portugal, focused on delivering
            premium training experiences and real results.
          </p>
        </div>

        <nav class="footer-nav" aria-label="Explore">
          <h3 class="footer-title">Explore</h3>
          <ul>
            <li><a href="/classes.php">Group Classes</a></li>
            <li><a href="/trainers.php">Trainers</a></li>
            <li><a href="/equipment.php">Equipment</a></li>
          </ul>
        </nav>

        <?php if (!$is_logged_in): ?>
          <nav class="footer-nav" aria-label="Members">
            <h3 class="footer-title">Members</h3>
            <ul>
              <li><a href="/login.php">Login</a></li>
              <li><a href="/register.php">Join Now</a></li>
            </ul>
          </nav>
        <?php endif; ?>
      </div>

      <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> ALLOY Health &amp; Fitness. All rights reserved.</p>
      </div>
    </footer>
  </body>

  </html>
<?php
}
?>