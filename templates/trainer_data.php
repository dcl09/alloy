<?php
require_once(__DIR__ . '/profile.php');

function output_trainer_data(User $user, string $mensagem_sucesso, array $menu_items) { ?>
    <main class="main-content pt-header flex flex-1 container">
      <div class="profile-wrapper">

        <aside class="sidebar">
          <div class="sidebar-profile-info">
            <img src="<?php echo $user->getProfileImageUrl(); ?>" class="sidebar-avatar" alt="Foto de Perfil">
            <h3 class="sidebar-name"><?php echo $user->getFullName(); ?></h3>
            <p class="sidebar-plan">
              <?php echo $user->role === 'Trainer' ? 'TREINADOR' : ($user->plan_id ? "PLANO ATIVO" : 'SEM PLANO'); ?>
            </p>
          </div>

          <nav class="sidebar-nav">
            <ul>
              <?php foreach ($menu_items as $item) { ?>
                <li class="<?= $item['active'] ? 'active' : '' ?>">
                  <a href="<?= htmlspecialchars($item['link']) ?>"><?= htmlspecialchars($item['label']) ?></a>
                </li>
              <?php } ?>
            </ul>
          </nav>

          <div class="sidebar-footer">
            <div class="sidebar-nav">
              <a href="logout.php" class="btn btn-primary"> LOGOUT </a>
            </div>
          </div>
        </aside>

        <section class="profile-body">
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
        </section>
      </div>
    </main>
<?php } ?>