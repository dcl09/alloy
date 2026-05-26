<?php
require_once(__DIR__ . '/../../components/form_helpers.php');
function output_trainer_data(User $user, string $mensagem_sucesso)
{ ?>
  <header class="flex justify-between items-end mb-8">
    <div>
      <span class="text-xs uppercase text-muted">Professional Profile</span>
      <h1 class="text-xl font-bold text-on-surface">Trainer Data</h1>
    </div>
  </header>

  <div class="profile-grid profile-grid-full">

    <section class="card p-6">
      <h2 class="text-lg font-bold text-on-surface mb-2">Your Biography & Specialties</h2>

      <?php if (!empty($mensagem_sucesso)): ?>
        <p style="color: #4caf50; font-size: 14px; margin-bottom: 24px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
          <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
          <?php echo $mensagem_sucesso; ?>
        </p>
      <?php endif; ?>

      <form method="POST" action="../actions/action_edit_profile.php">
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

        <div class="flex gap-4 justify-end mt-6">
          <button type="submit" class="btn btn-neutral btn-md">Save</button>
        </div>
      </form>
    </section>
  </div>
<?php } ?>