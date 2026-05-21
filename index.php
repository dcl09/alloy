<?php

// im afraid i can't do this right now, boss
// declare(strict_types=1);

session_start();

require_once(__DIR__ . '/templates/common.php');
require_once(__DIR__ . '/templates/home.php');
require_once(__DIR__ . '/database/connection.db.php');

$db = getDatabaseConnection();

output_header('Home', 'home', ['/css/pages/home.css']); ?>

<main class="main-content">
  <?php
    output_hero("1ST MAY");
    output_features();
    output_inspo();
    output_testimonials($db);
    output_gallery();
    output_promo();
    output_services();
  ?>
</main>

<?php 
output_footer();
?>
