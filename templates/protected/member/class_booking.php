<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../components/filter.php');
require_once(__DIR__ . '/../../components/profile_titles.php');

function output_member_class_booking(array $filter_items, string $title, string $subtitle, array $all_gym_classes, array $enrollment_counts, array $my_booked_ids)
{
    ouput_profile_title($title, $subtitle);
    output_filter($filter_items);
    output_classes_cards($all_gym_classes, true, $my_booked_ids, $enrollment_counts);
}
