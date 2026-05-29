<?php

declare(strict_types=1);
require_once(__DIR__ . '/../../components/profile_titles.php');
require_once(__DIR__ . '/../../components/change_password_form.php');
require_once(__DIR__ . '/../../components/user_info_form.php');

function output_member_profile_settings(User $user, string $successMessage, string $errorMessage, string $title, string $subtitle)
{
    output_profile_title($title, $subtitle, false);
?>

    <?php if (!empty($successMessage)): ?>
        <div class="flex items-center gap-2 mb-8 p-4 rounded" style="color: var(--success); background: rgba(76, 175, 80, 0.08); border-left: 4px solid var(--success); font-size: 0.875rem; font-weight: 600;">
            <span class="material-symbols-outlined" style="font-size: 20px;">check_circle</span>
            <?= htmlspecialchars($successMessage) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errorMessage)): ?>
        <div class="error-message flex items-center gap-2 mb-8">
            <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
            <?= htmlspecialchars($errorMessage) ?>
        </div>
    <?php endif; ?>

    <div class="flex flex-col gap-8 w-full max-w-4xl">

        <!-- Personal Information Section -->
        <article class="card p-8 flex flex-col">
            <h2 class="text-xl font-bold text-on-surface mb-8">Personal Information</h2>

            <?php
            output_user_info_form($user, 'profile_settings');
            ?>

        </article>

        <!-- Security Section -->
        <article class="card p-8 flex flex-col">
            <h2 class="text-xl font-bold text-on-surface mb-8">Security</h2>

            <?php
            output_change_password_form('protected_pages/profile.php?tab=profile_settings');
            ?>

        </article>

    </div>
<?php
}
?>