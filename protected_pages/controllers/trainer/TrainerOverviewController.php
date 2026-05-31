<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../database/scheduled_class.class.php');

class TrainerOverviewController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'Overview';
        $subtitle = 'General Trainer Information';

        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);

        $firstName = isset($user->first_name) ? $user->first_name : 'Trainer';
        $lastName = isset($user->last_name) ? $user->last_name : '';
        $trainerName = trim($firstName . ' ' . $lastName);
        $allClasses = ScheduledClass::getByTrainerWithEnrollments($db, $user->id, $trainerName);

        $nextClass = null;
        $agora = time();
        
        $totalRatingSum = 0;
        $ratedClassesCount = 0;
        $uniqueClassIds = [];

        foreach ($allClasses as $class) {
            $classTimestamp = strtotime($class->start_time);
            
            if ($classTimestamp >= $agora && $nextClass === null) {
                $nextClass = $class;
            }

            if (!in_array($class->gym_class_id, $uniqueClassIds)) {
                $uniqueClassIds[] = $class->gym_class_id;
                if ($class->gymClass->avg_rating !== null) {
                    $totalRatingSum += $class->gymClass->avg_rating;
                    $ratedClassesCount++;
                }
            }
        }

        $globalRating = $ratedClassesCount > 0 ? round($totalRatingSum / $ratedClassesCount, 1) : null;

        return [$user, $successMessage, $title, $subtitle, $nextClass, $globalRating];
    }
}