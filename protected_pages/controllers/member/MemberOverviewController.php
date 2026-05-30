<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../database/connection.db.php');
require_once(__DIR__ . '/../../../database/scheduled_class.class.php');
require_once(__DIR__ . '/../../../database/enrollment.class.php');

class MemberOverviewController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'Overview';
        $subtitle = 'Control Panel';
        
        $my_classes = ScheduledClass::getEnrolledClassesByUser($db, $user->id);

        require_once(__DIR__ . '/../../../database/dispute.class.php');
        $tickets = Dispute::getByUserId($db, $user->id);
        $has_open_tickets = false;
        foreach ($tickets as $t) {
            if ($t->status === 'Open') {
                $has_open_tickets = true;
                break;
            }
        }

        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);

        return [$user, $successMessage, $title, $subtitle, $my_classes, $has_open_tickets];
    }
}