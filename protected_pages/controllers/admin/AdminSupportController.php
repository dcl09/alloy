<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../database/dispute.class.php');

class AdminSupportController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $all_tickets = Dispute::getAllForAdmin($db);

        return [$user, $all_tickets];
    }
}