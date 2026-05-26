<?php
function output_change_password($user) { ?>
  <div class="w-full max-w-lg">
    
    <h2 class="text-xl font-bold text-on-surface mb-2">Segurança da Conta</h2>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="error-message flex items-center gap-2 mb-6">
        <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
        <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
      </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
      <div class="flex items-center gap-2 mb-6" style="color: #2e7d32;">
        <span class="material-symbols-outlined" style="font-size: 20px;">check_circle</span>
        <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="../actions/action_change_password.php">
      <input type="hidden" name="pagina_origem" value="protected_pages/profile.php?tab=security">
      
      <div class="flex flex-col gap-4 mb-8">

        <div class="flex flex-col gap-2">
          <label class="form-label" for="current_password">Palavra-passe Atual</label>
          <input type="password" name="current_password" id="current_password" class="input-base w-full" required>
        </div>

        <div class="flex flex-col gap-2">
          <label class="form-label" for="new_password">Nova Palavra-passe</label>
          <input type="password" name="new_password" id="new_password" class="input-base w-full" required>
        </div>

        <div class="flex flex-col gap-2">
          <label class="form-label" for="confirm_password">Confirmar Nova Palavra-passe</label>
          <input type="password" name="confirm_password" id="confirm_password" class="input-base w-full" required>
        </div>

      </div>

      <div class="flex justify-end">
        <button type="submit" class="btn btn-primary btn-md">Atualizar Palavra-passe</button>
      </div>
    </form>

  </div>
<?php } ?>