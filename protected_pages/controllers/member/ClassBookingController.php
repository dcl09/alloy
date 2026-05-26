<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../templates/components/filter.php');
require_once(__DIR__ . '/../../../templates/components/classes_card.php');
require_once(__DIR__ . '/../../../database/connection.db.php');
require_once(__DIR__ . '/../../../database/scheduled_class.class.php');
require_once(__DIR__ . '/../../../database/user.class.php');
require_once(__DIR__ . '/../../../database/enrollment.class.php');

class ClassBookingController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'Book classes';
        $subtitle = 'Class Schedule';

        // Filters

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

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        $filter_items = [
            [
                'label' => 'Activity',
                'name' => 'activity',
                'options' => $activities_options
            ],
            [
                'label' => 'Instructor',
                'name' => 'instructor',
                'options' => $instructors_options
            ],
            [
                'label' => 'Day of the Week',
                'name' => 'day',
                'options' => $days
            ]
        ];

        // Cards

        $all_gym_classes = ScheduledClass::getUpcomingClasses($db);

        $enrollment_counts = Enrollment::getEnrollmentCounts($db);

        $my_booked_ids = Enrollment::getUserBookedClassIds($db, (int)$_SESSION['user_id']);

        return [$filter_items, $title, $subtitle, $all_gym_classes, $enrollment_counts, $my_booked_ids];
    }
}
