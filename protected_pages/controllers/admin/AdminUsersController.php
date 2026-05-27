<?php

declare(strict_types=1);

class AdminUsersController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $all_users = User::getAll($db);

        $mensagem_sucesso = $_SESSION['mensagem_sucesso'] ?? "";
        unset($_SESSION['mensagem_sucesso']);
        
        $mensagem_erro = $_SESSION['mensagem_erro'] ?? "";
        unset($_SESSION['mensagem_erro']);

        return [$all_users, $mensagem_sucesso, $mensagem_erro];
    }
}