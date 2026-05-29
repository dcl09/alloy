<?php

declare(strict_types=1);
require_once(__DIR__ . '/../../components/profile_titles.php');

function output_trainer_overview(User $user, string $successMessage, string $errorMessage, string $title, string $subtitle)
{
    output_profile_title($title, $subtitle, true);
?>
    <div class="profile-grid">
        <article class="card p-12 profile-grid-full flex flex-col items-center justify-center text-center">
            <h2 class="text-xl font-bold text-on-surface mb-2"></h2>
        </article>
    </div>
<?php
}
?>