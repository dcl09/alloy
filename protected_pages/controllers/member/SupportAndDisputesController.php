<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../database/dispute.class.php');

class SupportAndDisputesController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $tickets = Dispute::getByUserId($db, $user->id);

        return [$user, $tickets];
    }
}