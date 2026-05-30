<?php

declare(strict_types=1);

function output_change_password_form(string $originPage)
{
?>
    <form method="POST" action="/actions/action_change_password.php" class="flex flex-col flex-1">
        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
        <input type="hidden" name="pagina_origem" value="<?= htmlspecialchars($originPage) ?>">

        <div class="info-grid">
            <div class="flex flex-col gap-2 col-span-2 max-w-lg">
                <label class="form-label" for="current_password">Current Password</label>
                <input type="password" name="current_password" id="current_password" class="input-base w-full" required>
            </div>

            <div class="flex flex-col gap-2">
                <label class="form-label" for="new_password">New Password</label>
                <input type="password" name="new_password" id="new_password" class="input-base w-full" required>
            </div>

            <div class="flex flex-col gap-2">
                <label class="form-label" for="confirm_password">Confirm New Password</label>
                <input type="password" name="confirm_password" id="confirm_password" class="input-base w-full" required>
            </div>
        </div>

        <div class="flex justify-end mt-10 pt-6" style="border-top: 1px solid var(--outline-variant);">
            <button type="submit" class="btn btn-primary btn-md">Update Password</button>
        </div>
    </form>
<?php
}
?>