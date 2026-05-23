<?php
function output_login(?string $erro) { ?>
  <main class="main-content pt-header flex flex-1 items-center justify-center container">
    <div class="w-full max-w-lg">

      <article class="card p-8">
        <h2 class="text-xl font-bold text-on-surface mb-2">Iniciar Sessão</h2>
        <p class="text-sm text-muted mb-8">Insere os teus dados para aceder à tua Área Privada</p>

        <?php if (!empty($erro)): ?>
          <div class="error-message flex items-center gap-2">
            <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
            <?= htmlspecialchars($erro); ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="actions/action_login.php">
          <div class="flex flex-col gap-4 mb-8">

            <div class="flex flex-col gap-2">
              <label class="form-label" for="username">Username</label>
              <input type="text" name="username" id="username" placeholder="Ex: admin" class="input-base w-full" required>
            </div>

            <div class="flex flex-col gap-2">
              <label class="form-label" for="password">Password</label>
              <input type="password" name="password" id="password" placeholder="••••••••" class="input-base w-full" required>
            </div>

          </div>

          <div class="flex justify-end gap-4">
            <button type="submit" class="btn btn-primary btn-md">Entrar</button>
          </div>
        </form>

      </article>

    </div>
  </main>
<?php } ?>