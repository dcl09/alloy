<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../components/profile_titles.php');
require_once(__DIR__ . '/../../components/classes_card.php');
require_once(__DIR__ . '/../../components/equipment_card.php');

function output_member_my_bookings(string $title, string $subtitle, array $my_classes, array $my_booked_ids, array $reserved_equipment, array $my_reservations, array $currently_in_use_ids)
{
    output_profile_title($title, $subtitle);
?>
    <div class="flex flex-col gap-12">

        <section id="my-class-bookings">
            <h2 class="text-xl font-bold text-on-surface mb-6 flex items-center gap-2">
                Class Bookings
            </h2>
            <?php
            if (empty($my_classes)) {
                echo '<p class="text-on-surface-variant mb-8">You are not enrolled in any upcoming classes.</p>';
                echo '<a href="?tab=class_booking" class="btn btn-primary btn-md inline-flex">Browse Schedule</a>';
            } else {
                output_classes_cards($my_classes, true, $my_booked_ids);
            }
            ?>
        </section>

        <section id="my-equipment-bookings">
            <h2 class="text-xl font-bold text-on-surface mb-6 flex items-center gap-2">
                Equipment Reservations
            </h2>
            <?php
            if (empty($reserved_equipment)) {
                echo '<p class="text-on-surface-variant mb-8">You have no upcoming equipment reservations.</p>';
                echo '<a href="?tab=reserve_equipment" class="btn btn-primary btn-md inline-flex">Reserve Equipment</a>';
            } else {
                output_equipment_cards($reserved_equipment, true, $my_reservations, $currently_in_use_ids);
            }
            ?>
        </section>

    </div>
<?php
}
?>