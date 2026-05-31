<?php

declare(strict_types=1);

class AdminOverviewController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'Dashboard';
        $subtitle = 'General Statistics';

        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);

        $totalMembers = 0;
        $totalTrainers = 0;
        try {
            $totalMembers = (int)$db->query("SELECT COUNT(*) FROM User WHERE role = 'Member'")->fetchColumn();
            $totalTrainers = (int)$db->query("SELECT COUNT(*) FROM User WHERE role = 'Trainer'")->fetchColumn();
        } catch (PDOException $e) {
        }

        $maintenanceCount = 0;
        try {
            $maintenanceCount = (int)$db->query("SELECT COUNT(*) FROM Equipment WHERE status = 'Maintenance'")->fetchColumn();
        } catch (PDOException $e) {
        }

        $stats = [
            'total_members'     => $totalMembers,
            'total_trainers'    => $totalTrainers,
            'maintenance_count' => $maintenanceCount
        ];

        $ticketsOpen = 0;
        $ticketsReview = 0;
        try {
            $ticketsOpen = (int)$db->query("SELECT COUNT(*) FROM Dispute WHERE status = 'Open'")->fetchColumn();
            $ticketsReview = (int)$db->query("SELECT COUNT(*) FROM Dispute WHERE status = 'In Analysis'")->fetchColumn();
        } catch (PDOException $e) {
        }

        $ticketStats = [
            'open'         => $ticketsOpen,
            'under_review' => $ticketsReview
        ];

        return [$user, $successMessage, $title, $subtitle, $stats, $ticketStats];
    }
}
