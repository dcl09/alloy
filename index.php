<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/templates/common.php');
require_once(__DIR__ . '/templates/public/home.php');
require_once(__DIR__ . '/database/connection.db.php');

$db = getDatabaseConnection();

output_header('Home', 'home', ['/css/pages/home.css']);

output_hero("1ST MAY");
output_inspo();
output_gallery();
output_features();
output_testimonials($db);
output_promo();

output_footer();
