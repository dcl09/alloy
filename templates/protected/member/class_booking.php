<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../components/filter.php');

function output_member_class_booking(array $activities_options, array $instructors_options)
{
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
    output_filter($filter_items);
}
