<?php
function output_login(?string $errorMessage)
{ ?>
  <main class="main-content pt-header flex flex-1 items-center justify-center container">
    <div class="w-full max-w-lg">

      <article class="card p-8">
        <h2 class="text-xl font-bold text-on-surface mb-2">Log In</h2>
        <p class="text-sm text-muted mb-8">Enter your details to access your Private Area</p>

        <?php if (!empty($errorMessage)): ?>
          <div class="error-message flex items-center gap-2 mb-6">
            <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
            <?= htmlspecialchars($errorMessage); ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="actions/action_login.php">
          <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
          <div class="flex flex-col gap-4 mb-8">

            <div class="flex flex-col gap-2">
              <label class="form-label" for="username">Username</label>
              <input type="text" name="username" id="username" class="input-base w-full" required>
            </div>

            <div class="flex flex-col gap-2">
              <label class="form-label" for="password">Password</label>
              <input type="password" name="password" id="password" class="input-base w-full" required>
            </div>

          </div>

          <div class="flex justify-end gap-4">
            <button type="submit" class="btn btn-primary btn-md">Log In</button>
          </div>
        </form>

      </article>

    </div>
  </main>
<?php }
