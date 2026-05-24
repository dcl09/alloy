<?php

declare(strict_types=1);

interface ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array;
}
