<?php
declare(strict_types=1);

require_once(__DIR__ . '/../../../database/scheduled_class.class.php');

class MyStudentsController implements ProfileTabController {
    public function getTemplateArgs(PDO $db, User $user): array {
        $title = 'My Students';
        $subtitle = 'Class Roster';

        $all_classes = ScheduledClass::getByTrainerWithEnrollments($db, $user->id, $user->getFullName());

        $class_options = ['All My Classes'];
        foreach ($all_classes as $class) {
            $name = $class->gymClass->name;
            if (!in_array($name, $class_options)) {
                $class_options[] = $name;
            }
        }

        $day_options = ['Any Day', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        $selected_class = $_GET['class'] ?? 'All My Classes';
        if (!in_array($selected_class, $class_options)) {
            $selected_class = 'All My Classes';
        }

        $selected_day = $_GET['day'] ?? 'Any Day';
        if (!in_array($selected_day, $day_options)) {
            $selected_day = 'Any Day';
        }

        $filter_items = [
            ['label' => 'Class', 'name' => 'class', 'options' => $class_options, 'selected' => $selected_class],
            ['label' => 'Day of the Week', 'name' => 'day', 'options' => $day_options, 'selected' => $selected_day]
        ];

        $filtered_classes = $all_classes;

        if ($selected_class !== 'All My Classes') {
            $filtered_classes = array_filter($filtered_classes, fn($c) => $c->gymClass->name === $selected_class);
        }

        if ($selected_day !== 'Any Day') {
            $filtered_classes = array_filter($filtered_classes, function($c) use ($selected_day) {
                return date('l', strtotime($c->start_time)) === $selected_day;
            });
        }

        $filtered_classes = array_values($filtered_classes);

        return [$filter_items, $filtered_classes, $title, $subtitle];
    }
}
