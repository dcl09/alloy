<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../templates/components/classes_card.php');
require_once(__DIR__ . '/../../../database/connection.db.php');
require_once(__DIR__ . '/../../../database/scheduled_class.class.php');
require_once(__DIR__ . '/../../../database/enrollment.class.php');

class MyBookingsController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'My Bookings';
        $subtitle = 'Your Upcoming Classes';

        $my_classes = ScheduledClass::getEnrolledClassesByUser($db, $user->id);

        $my_booked_ids = array_map(function ($class) {
            return $class->id;
        }, $my_classes);

        return [$title, $subtitle, $my_classes, $my_booked_ids];
    }
}
