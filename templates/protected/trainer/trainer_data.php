<?php
require_once(__DIR__ . '/templates/components/form_helpers.php');
function output_trainer_data(User $user, string $mensagem_sucesso)
{ ?>
  <header class="flex justify-between items-end mb-8">
    <div>
      <span class="text-xs uppercase text-muted">Perfil Profissional</span>
      <h1 class="text-xl font-bold text-on-surface">Dados de Treinador</h1>
    </div>
  </header>

  <div class="profile-grid profile-grid-full">

    <section class="card p-6">
      <h2 class="text-lg font-bold text-on-surface mb-2">A tua Biografia e Especialidades</h2>

      <?php if (!empty($mensagem_sucesso)): ?>
        <p style="color: #4caf50; font-size: 14px; margin-bottom: 24px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
          <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
          <?php echo $mensagem_sucesso; ?>
        </p>
      <?php endif; ?>

      <form method="POST" action="actions/action_edit_profile.php">
        <input type="hidden" name="pagina_origem" value="trainer_data.php">

        <div class="info-grid">
          <?php
          $camposTreinador = [
            ['name' => 'bio',             'property' => 'bio',             'label' => 'Biografia',       'type' => 'textarea', 'required' => false],
            ['name' => 'specializations', 'property' => 'specializations', 'label' => 'Especializações', 'type' => 'text',     'required' => false]
          ];

          render_profile_fields($camposTreinador, $user);
          ?>
        </div>

        <div class="flex gap-4 justify-end mt-6">
          <button type="submit" class="btn btn-neutral btn-md">Guardar</button>
        </div>
      </form>
    </section>
  </div>
<?php } ?>