<?php
function output_profile(User $user, string $mensagem_sucesso, array $menu_items) { ?>
    <main class="main-content pt-header flex flex-1 container">
      <div class="profile-wrapper">

        <aside class="sidebar">
          <div class="sidebar-profile-info">
            <img src="<?php echo $user->getProfileImageUrl(); ?>" class="sidebar-avatar" alt="Foto de Perfil">
            <h3 class="sidebar-name">
              <?php echo $user->getFullName(); ?>
            </h3>
            <p class="sidebar-plan">
              <?php echo $user->plan_id ? "PLANO ATIVO" : 'SEM PLANO'; ?>
            </p>
          </div>

          <nav class="sidebar-nav">
            <ul>
              <?php foreach ($menu_items as $item) { ?>
                <li class="<?= $item['active'] ? 'active' : '' ?>">
                  <a href="<?= htmlspecialchars($item['link']) ?>">
                    <?= htmlspecialchars($item['label']) ?>
                  </a>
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
              <span class="text-xs uppercase text-muted">Visão Geral</span>
              <h1 class="text-xl font-bold text-on-surface">Painel de Controlo</h1>
            </div>

            <div class="widget-highlight">
              <small class="block text-xs uppercase text-muted">Proxima Aula</small>
              <strong class="text-base text-on-surface">AB:CD</strong>
            </div>
          </header>

          <div class="profile-grid">
            
            <article class="card p-6">
              <h2 class="text-lg font-bold text-on-surface mb-6">Informações Pessoais</h2>

              <?php if (!empty($mensagem_sucesso)): ?>
                <p style="color: #4caf50; font-size: 14px; margin-bottom: 24px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                  <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
                  <?php echo $mensagem_sucesso; ?>
                </p>
              <?php endif; ?>

              <form method="POST" action="actions/action_edit_profile.php" enctype="multipart/form-data">
                <div class="info-grid">
                  <div class="flex flex-col gap-2">
                    <label class="form-label" for="first_name">Primeiro Nome</label>
                    <input type="text" id="first_name" name="first_name" value="<?php echo $user->firstName; ?>" class="input-base w-full" required>
                  </div>

                  <div class="flex flex-col gap-2">
                    <label class="form-label" for="last_name">Apelido</label>
                    <input type="text" id="last_name" name="last_name" value="<?php echo $user->lastName ?? ''; ?>" class="input-base w-full">
                  </div>

                  <div class="flex flex-col gap-2">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo $user->email; ?>" class="input-base w-full" required>
                  </div>

                  <div class="flex flex-col gap-2">
                    <label class="form-label" for="phone">Número de Telémovel</label>
                    <input type="text" id="phone" name="phone" value="<?php echo $user->phone; ?>" class="input-base w-full">
                  </div>

                  <div class="flex flex-col gap-2">
                    <label class="form-label" for="foto_perfil">Alterar Foto de Perfil</label>
                    <input type="file" id="foto_perfil" name="foto_perfil" class="input-base w-full" accept="image/*" style="padding: 6px;">
                  </div>
                </div>

                <div class="flex gap-4 justify-end mt-4">
                  <button type="reset" class="btn btn-reset">Remover Tudo</button>
                  <button type="submit" class="btn btn-neutral btn-md">Guardar</button>
                </div>
              </form>
            </article>

            <div class="profile-grid-right">
              
              <article class="card p-6">
                <h2 class="text-lg font-bold text-on-surface mb-6">Máquinas em uso</h2>

                <div class="list-item-split">
                  <span class="text-muted">Passadeiras</span>
                  <strong class="text-tertiary">X/10 Livres</strong>
                </div>

                <div class="list-item-split">
                  <span class="text-muted">Bicicletas</span>
                  <strong class="text-tertiary">Y/10 Livres</strong>
                </div>

                <div class="list-item-split">
                  <span class="text-muted">Bancos</span>
                  <strong class="text-tertiary">Z/10 Livres</strong>
                </div>
              </article>

              <div class="card-bordered-center">
                <small class="text-sm font-semibold text-on-surface">Precisas de ajuda com o teu plano?</small>
                <button class="btn btn-primary btn-md">Falar com um Treinador</button>
              </div>

            </div>

            <article class="card p-6 profile-grid-full">
              <h2 class="text-lg font-bold text-on-surface mb-6">Próximas Aulas</h2>

              <div class="list-item-split items-center">
                <div class="flex flex-col">
                  <strong class="text-base text-on-surface">Aula 1</strong>
                  <span class="text-sm text-muted">Treinador 1</span>
                </div>
                <div class="text-on-surface">Dia, Hora</div>
                <button type="button" class="btn btn-danger btn-sm">Cancelar</button>
              </div>

              <div class="list-item-split items-center">
                <div class="flex flex-col">
                  <strong class="text-base text-on-surface">Aula 2</strong>
                  <span class="text-sm text-muted">Treinador 2</span>
                </div>
                <div class="text-on-surface">Dia, Hora</div>
                <button type="button" class="btn btn-danger btn-sm">Cancelar</button>
              </div>

              <div class="list-item-split items-center">
                <div class="flex flex-col">
                  <strong class="text-base text-on-surface">Aula 3</strong>
                  <span class="text-sm text-muted">Treinador 3</span>
                </div>
                <div class="text-on-surface">Dia, Hora</div>
                <button type="button" class="btn btn-danger btn-sm">Cancelar</button>
              </div>
            </article>

          </div>
        </section>
      </div>
    </main>
<?php } ?>