<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../components/filter.php');
require_once(__DIR__ . '/../../components/profile_titles.php');
require_once(__DIR__ . '/../../components/equipment_card.php');
require_once(__DIR__ . '/../../../includes/csrf.php');

function output_member_reserve_equipment(array $filter_items, string $title, string $subtitle, array $all_equipment, array $my_reservations, array $currently_in_use_ids)
{
    output_profile_title($title, $subtitle);
?>
    <input type="hidden" id="csrf_token_store" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
<?php
    output_filter($filter_items);
    output_equipment_cards($all_equipment, true, $my_reservations, $currently_in_use_ids);
}
