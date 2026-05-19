<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/templates/common.php');

output_header('Home', 'home', ['/css/pages/home.css']);

output_footer();
