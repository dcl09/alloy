<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../database/scheduled_class.class.php');

class TrainerScheduleController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'My Schedule';
        $subtitle = 'Upcoming Sessions';

        $classes = ScheduledClass::getByTrainerWithEnrollments($db, $user->id, $user->getFullName());

        return [$title, $subtitle, $classes];
    }
}