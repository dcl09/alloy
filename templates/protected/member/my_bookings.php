<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../components/profile_titles.php');
require_once(__DIR__ . '/../../components/classes_card.php');

function output_member_my_bookings(string $title, string $subtitle, array $my_classes, array $my_booked_ids)
{
    output_profile_title($title, $subtitle);

    if (empty($my_classes)) {
        echo '<p class="text-on-surface-variant mb-8">You are not enrolled in any upcoming classes.</p>';
        echo '<a href="?tab=class_booking" class="btn btn-primary btn-md">Browse Schedule</a>';
    } else {
        output_classes_cards($my_classes, true, $my_booked_ids);
    }
}
