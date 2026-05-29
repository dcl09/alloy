<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/templates/common.php');
require_once(__DIR__ . '/templates/public/equipment.php');
require_once(__DIR__ . '/templates/components/filter.php');
require_once(__DIR__ . '/templates/components/equipment_card.php');
require_once(__DIR__ . '/database/connection.db.php');
require_once(__DIR__ . '/database/equipment.class.php');

$db = getDatabaseConnection();

$all_equipment = Equipment::getAll($db);
$categories = Equipment::getCategories($db);

$category_options = ["All Categories"];
foreach ($categories as $cat) {
    $category_options[] = $cat;
}

$status_options = ['Any Status', 'Available', 'Maintenance'];

$filter_items = [
    [
        'label' => 'Category',
        'name' => 'category',
        'options' => $category_options
    ],
    [
        'label' => 'Status',
        'name' => 'status',
        'options' => $status_options
    ]
];

output_header('Equipment', 'equipment', ['/css/pages/equipment.css'], ['/js/equipment.js']);
output_equipment_header();
output_filter($filter_items);
output_equipment_cards($all_equipment);
echo '</main>';
output_footer();
