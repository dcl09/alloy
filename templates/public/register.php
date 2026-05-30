<?php
function output_register(?string $errorMessage)
{ ?>
  <main class="main-content pt-header flex flex-1 items-center justify-center container">
    <div class="w-full max-w-lg">

      <article class="card p-8">
        <h2 class="text-xl font-bold text-on-surface mb-2">Criar Nova Conta</h2>
        <p class="text-sm text-muted mb-8">Preenche os dados abaixo para te registares no Ginásio</p>

        <?php if (!empty($errorMessage)): ?>
          <div class="error-message flex items-center gap-2 mb-6">
            <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
            <?= htmlspecialchars($errorMessage); ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="actions/action_register.php">
          <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
          <div class="flex flex-col gap-4 mb-8">

            <div class="flex flex-col gap-2">
              <label class="form-label" for="username">Username</label>
              <input type="text" name="username" id="username" class="input-base w-full" required>
            </div>

            <div class="flex gap-4">
              <div class="flex flex-1 flex-col gap-2">
                <label class="form-label" for="first_name">Primeiro Nome</label>
                <input type="text" name="first_name" id="first_name" class="input-base w-full" required>
              </div>
              <div class="flex flex-1 flex-col gap-2">
                <label class="form-label" for="last_name">Apelido (Opcional)</label>
                <input type="text" name="last_name" id="last_name" class="input-base w-full">
              </div>
            </div>

            <div class="flex flex-col gap-2">
              <label class="form-label" for="email">E-mail</label>
              <input type="email" name="email" id="email" class="input-base w-full" required>
            </div>

            <div class="flex flex-col gap-2">
              <label class="form-label" for="phone">Telemóvel</label>
              <input type="tel" name="phone" id="phone" class="input-base w-full" required>
            </div>

            <div class="flex flex-col gap-2">
              <label class="form-label" for="password">Password</label>
              <input type="password" name="password" id="password" class="input-base w-full" required>
            </div>

          </div>

          <div class="flex justify-between items-center gap-4">
            <a href="login.php" class="text-sm text-primary">Já tens conta? Entra aqui</a>
            <button type="submit" class="btn btn-primary btn-md">Registar</button>
          </div>
        </form>

      </article>

    </div>
  </main>
<?php } ?>