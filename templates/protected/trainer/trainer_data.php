<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../components/profile_titles.php');
require_once(__DIR__ . '/../../components/user_info_form.php');
require_once(__DIR__ . '/../../components/change_password_form.php');
require_once(__DIR__ . '/../../components/form_helpers.php');

function output_trainer_data(User $user, string $successMessage, string $errorMessage, string $title, string $subtitle)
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
      output_user_info_form($user, 'profile');
      ?>
    </article>

    <!-- Professional Profile Section -->
    <article class="card p-8 flex flex-col">
      <h2 class="text-xl font-bold text-on-surface mb-8">Biography & Specialties</h2>

      <form method="POST" action="/actions/action_edit_profile.php" class="flex flex-col flex-1">
        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
        <input type="hidden" name="current_tab" value="profile">

        <div class="info-grid">
          <?php
          $camposTreinador = [
            ['name' => 'bio',             'property' => 'bio',             'label' => 'Biography',       'type' => 'textarea', 'required' => false],
            ['name' => 'specializations', 'property' => 'specializations', 'label' => 'Specializations', 'type' => 'text',     'required' => false]
          ];

          render_profile_fields($camposTreinador, $user);
          ?>
        </div>

        <div class="flex gap-4 justify-end items-center mt-10 pt-6" style="border-top: 1px solid var(--outline-variant);">
          <button type="reset" class="btn btn-reset">Reset</button>
          <button type="submit" class="btn btn-neutral btn-md">Save Changes</button>
        </div>
      </form>
    </article>

    <!-- Security Section -->
    <article class="card p-8 flex flex-col">
      <h2 class="text-xl font-bold text-on-surface mb-8">Security</h2>
      <?php
      output_change_password_form('protected_pages/profile.php?tab=profile');
      ?>
    </article>

  </div>
<?php
}
?>