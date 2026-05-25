<?php

declare(strict_types=1);

class TrainerOverviewController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'Overview';
        $subtitle = 'Control Panel';

        $mensagem_sucesso = $_SESSION['mensagem_sucesso'] ?? "";
        unset($_SESSION['mensagem_sucesso']);

        return [$user, $mensagem_sucesso, $title, $subtitle];
    }
}
