<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/templates/common.php');

output_header('Classes', 'classes', ['/css/pages/classes.css']);

output_footer();
