<?php

declare(strict_types=1);
require_once(__DIR__ . '/../../../database/scheduled_class.class.php');

class AdminOverviewController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'Dashboard';
        $subtitle = 'General system status and activity';
        
        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);

        $todayDate = date('Y-m-d');

        $todayClasses = [];
        try {
            $all_upcoming = ScheduledClass::getUpcomingClasses($db);
            foreach ($all_upcoming as $c) {
                if (date('Y-m-d', strtotime($c->start_time)) === $todayDate) {
                    $todayClasses[] = $c;
                }
            }
        } catch (Exception $e) {
        }

        $totalMembers = 0;
        $totalTrainers = 0;
        try {
            $totalMembers = (int)$db->query("SELECT COUNT(*) FROM User WHERE role = 'Member'")->fetchColumn();
            $totalTrainers = (int)$db->query("SELECT COUNT(*) FROM User WHERE role = 'Trainer'")->fetchColumn();
        } catch (PDOException $e) {}

        $maintenanceCount = 0;
        try {
            $maintenanceCount = (int)$db->query("SELECT COUNT(*) FROM Equipment WHERE status = 'Maintenance'")->fetchColumn();
        } catch (PDOException $e) {}

        $stats = [
            'total_members'     => $totalMembers,
            'total_trainers'    => $totalTrainers,
            'ongoing_classes'   => count($todayClasses),
            'maintenance_count' => $maintenanceCount
        ];

        $ticketsOpen = 0;
        $ticketsReview = 0;
        try {
            $ticketsOpen = (int)$db->query("SELECT COUNT(*) FROM Dispute WHERE status = 'Open'")->fetchColumn();
            $ticketsReview = (int)$db->query("SELECT COUNT(*) FROM Dispute WHERE status = 'Under Review'")->fetchColumn();
        } catch (PDOException $e) {}

        $ticketStats = [
            'open'         => $ticketsOpen,
            'under_review' => $ticketsReview
        ];

        return [$user, $successMessage, $title, $subtitle, $stats, $todayClasses, $ticketStats];
    }
}