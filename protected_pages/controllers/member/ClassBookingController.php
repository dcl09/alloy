<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../templates/components/filter.php');
require_once(__DIR__ . '/../../../templates/components/classes_card.php');
require_once(__DIR__ . '/../../../database/connection.db.php');
require_once(__DIR__ . '/../../../database/scheduled_class.class.php');
require_once(__DIR__ . '/../../../database/user.class.php');

class ClassBookingController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $all_gym_classes = ScheduledClass::getUpcomingClasses($db);
        $trainers_names = User::getNamesTrainers($db);

        $activities_options = ["All Classes"];
        foreach ($all_gym_classes as $scheduled_class) {
            if (!in_array($scheduled_class->gymClass->name, $activities_options)) {
                $activities_options[] = $scheduled_class->gymClass->name;
            }
        }

        $instructors_options = ["Any Instructor"];
        foreach ($trainers_names as $row) {
            $instructors_options[] = $row['trainer_name'];
        }
        return [$activities_options, $instructors_options];
    }
}
