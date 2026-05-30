<?php

declare(strict_types=1);

function output_user_info_form(User $user, string $currentTab)
{
?>
    <form method="POST" action="/actions/action_edit_profile.php" enctype="multipart/form-data" class="flex flex-col flex-1">
        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
        <input type="hidden" name="current_tab" value="<?= htmlspecialchars($currentTab) ?>">

        <div class="info-grid">
            <div class="flex flex-col gap-2">
                <label class="form-label" for="first_name">First Name</label>
                <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($user->firstName) ?>" class="input-base w-full" required>
            </div>

            <div class="flex flex-col gap-2">
                <label class="form-label" for="last_name">Last Name</label>
                <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($user->lastName ?? '') ?>" class="input-base w-full">
            </div>

            <div class="flex flex-col gap-2">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($user->email) ?>" class="input-base w-full" required>
            </div>

            <div class="flex flex-col gap-2">
                <label class="form-label" for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($user->phone ?? '') ?>" class="input-base w-full">
            </div>

            <div class="flex flex-col gap-2 col-span-2">
                <label class="form-label" for="foto_perfil">Change Profile Photo</label>
                <input type="file" id="foto_perfil" name="foto_perfil" class="input-base w-full" accept="image/*" style="padding: 8px;">
            </div>
        </div>

        <div class="flex gap-4 justify-end items-center mt-10 pt-6" style="border-top: 1px solid var(--outline-variant);">
            <button type="reset" class="btn btn-reset">Reset All</button>
            <button type="submit" class="btn btn-neutral btn-md">Save Changes</button>
        </div>
    </form>
<?php
}
?>