<?php
function output_admin_users(array $all_users, string $successMessage = "", string $errorMessagerMessage = "", array $plans = [])
{

    if (isset($_GET['action']) && $_GET['action'] === 'create') {
        output_admin_create_user_form($errorMessagerMessage);
        return;
    }

    if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
        $target_id = (int)$_GET['id'];
        $user_to_edit = null;

        foreach ($all_users as $user) {
            if ((int)$user->id === $target_id) {
                $user_to_edit = $user;
                break;
            }
        }

        if ($user_to_edit) {
            output_admin_edit_user_form($user_to_edit, $errorMessagerMessage, $plans);
            return;
        }
    }

?>
    <header class="flex justify-between items-end mb-8">
        <div>
            <span class="text-xs uppercase text-muted">Administration</span>
            <h1 class="text-xl font-bold text-on-surface">User Management</h1>
        </div>
        <a href="profile.php?tab=users&action=create" class="btn btn-primary btn-md">Create Account</a>
    </header>

    <?php if (!empty($successMessage)): ?>
        <p style="color: #4caf50; font-size: 14px; margin-bottom: 24px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
            <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
            <?= htmlspecialchars($successMessage); ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($errorMessagerMessage)): ?>
        <div class="error-message flex items-center gap-2 mb-6">
            <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
            <?= htmlspecialchars($errorMessagerMessage); ?>
        </div>
    <?php endif; ?>

    <div class="profile-grid profile-grid-full">
        <article class="card p-6">
            <h2 class="text-lg font-bold text-on-surface mb-6">Registered Accounts</h2>

            <div class="flex flex-col">
                <?php foreach ($all_users as $u):
                    $badge_role = 'badge-secondary';
                    if ($u->role === 'Admin') $badge_role = 'badge-primary';
                    if ($u->role === 'Trainer') $badge_role = 'badge-tertiary';

                    $plan_name = "No Plan";
                    foreach ($plans as $p) {
                        if ($p['id'] === $u->plan_id) $plan_name = $p['name'];
                    }
                ?>
                    <div class="list-item-split items-center">

                        <div class="flex flex-col gap-1">
                            <strong class="text-base text-on-surface">
                                <?= htmlspecialchars($u->getFullName()); ?>
                                <span class="text-xs text-muted">(<?= htmlspecialchars($u->username); ?>)</span>
                            </strong>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-sm text-muted"><?= htmlspecialchars($u->email); ?></span>
                                <?php if ($u->role === 'Member'): ?>
                                    <span class="text-xs text-primary font-bold ml-2 border-l border-outline-variant pl-2">Plan: <?= htmlspecialchars($plan_name) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <span class="badge <?= $badge_role ?>"><?= htmlspecialchars($u->role); ?></span>

                            <?php if ($u->is_active === 1): ?>
                                <span class="text-xs text-success font-semibold uppercase tracking-wide">Active</span>
                            <?php else: ?>
                                <span class="text-xs text-error font-semibold uppercase tracking-wide">Inactive</span>
                            <?php endif; ?>
                        </div>

                        <div class="flex gap-2">
                            <a href="profile.php?tab=users&action=edit&id=<?= $u->id ?>" class="btn btn-ghost btn-sm">Edit</a>

                            <form method="POST" action="../actions/action_admin_toggle_activate.php">
                                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                                <input type="hidden" name="user_id" value="<?= $u->id; ?>">
                                <input type="hidden" name="current_status" value="<?= $u->is_active; ?>">

                                <?php if ($u->is_active === 1): ?>
                                    <button type="submit" class="btn btn-danger btn-sm">Deactivate</button>
                                <?php else: ?>
                                    <button type="submit" class="submit btn btn-neutral btn-sm">Activate</button>
                                <?php endif; ?>
                            </form>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>

        </article>
    </div>
<?php
}

function output_admin_create_user_form(string $errorMessagerMessage = "")
{
?>
    <header class="flex justify-between items-end mb-8">
        <div>
            <span class="text-xs uppercase text-muted">Administration</span>
            <h1 class="text-xl font-bold text-on-surface">Create New Account</h1>
        </div>
        <a href="profile.php?tab=users" class="btn btn-neutral btn-md">Return To List</a>
    </header>

    <?php if (!empty($errorMessagerMessage)): ?>
        <div class="error-message flex items-center gap-2 mb-6">
            <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
            <?= htmlspecialchars($errorMessagerMessage); ?>
        </div>
    <?php endif; ?>

    <div class="profile-grid profile-grid-full">
        <article class="card p-6" style="max-width: 600px;">
            <form method="POST" action="../actions/action_admin_create_user.php" class="flex flex-col gap-4">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">

                <div class="flex gap-4">
                    <div class="flex flex-col gap-1 flex-1">
                        <label class="text-sm font-semibold text-on-surface">First Name</label>
                        <input type="text" name="first_name" required style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                    </div>
                    <div class="flex flex-col gap-1 flex-1">
                        <label class="text-sm font-semibold text-on-surface">Surname</label>
                        <input type="text" name="last_name" required style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-semibold text-on-surface">Username</label>
                    <input type="text" name="username" required style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-semibold text-on-surface">E-mail</label>
                    <input type="email" name="email" required style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-semibold text-on-surface">Phone Number</label>
                    <input type="text" name="phone" required style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-semibold text-on-surface">Initial Password</label>
                    <input type="password" name="password" required style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-semibold text-on-surface">Role</label>
                    <select name="role" required style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                        <option value="Member">Member</option>
                        <option value="Trainer">Trainer</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2 mt-4">
                    <a href="profile.php?tab=users" class="btn btn-ghost btn-md">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-md">Register Account</button>
                </div>
            </form>
        </article>
    </div>
<?php
}

function output_admin_edit_user_form(User $user, string $errorMessagerMessage = "", array $plans = [])
{
?>
    <header class="flex justify-between items-end mb-8">
        <div>
            <span class="text-xs uppercase text-muted">Administration</span>
            <h1 class="text-xl font-bold text-on-surface">Edit Account</h1>
        </div>
        <a href="profile.php?tab=users" class="btn btn-neutral btn-md">Return To List</a>
    </header>

    <?php if (!empty($errorMessagerMessage)): ?>
        <div class="error-message flex items-center gap-2 mb-6">
            <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
            <?= htmlspecialchars($errorMessagerMessage); ?>
        </div>
    <?php endif; ?>

    <div class="profile-grid profile-grid-full">
        <article class="card p-6" style="max-width: 600px;">
            <form method="POST" action="../actions/action_admin_edit_user.php" class="flex flex-col gap-4">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">

                <input type="hidden" name="user_id" value="<?= $user->id; ?>">

                <div class="flex gap-4">
                    <div class="flex flex-col gap-1 flex-1">
                        <label class="text-sm font-semibold text-on-surface">First Name</label>
                        <input type="text" name="first_name" value="<?= htmlspecialchars($user->firstName); ?>" required style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                    </div>
                    <div class="flex flex-col gap-1 flex-1">
                        <label class="text-sm font-semibold text-on-surface">Surname</label>
                        <input type="text" name="last_name" value="<?= htmlspecialchars($user->lastName ?? ''); ?>" required style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-semibold text-on-surface">Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($user->username); ?>" required style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-semibold text-on-surface">E-mail</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user->email); ?>" required style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-semibold text-on-surface">Phone Number</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($user->phone ?? ''); ?>" required style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                </div>

                <div class="flex gap-4">
                    <div class="flex flex-col gap-1 flex-1">
                        <label class="text-sm font-semibold text-on-surface">Role</label>
                        <select name="role" required style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                            <option value="Member" <?= $user->role === 'Member' ? 'selected' : ''; ?>>Member</option>
                            <option value="Trainer" <?= $user->role === 'Trainer' ? 'selected' : ''; ?>>Trainer</option>
                            <option value="Admin" <?= $user->role === 'Admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>

                    <?php if ($user->role === 'Member'): ?>
                        <div class="flex flex-col gap-1 flex-1">
                            <label class="text-sm font-semibold text-on-surface">Gym Plan</label>
                            <select name="plan_id" style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                                <option value="">No Plan</option>
                                <?php foreach ($plans as $plan): ?>
                                    <option value="<?= $plan['id'] ?>" <?= $user->plan_id === $plan['id'] ? 'selected' : '' ?>><?= htmlspecialchars($plan['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-semibold text-on-surface">New Password (Leave blank to keep current)</label>
                    <input type="password" name="password" style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                </div>


                <div class="flex justify-end gap-2 mt-4">
                    <a href="profile.php?tab=users" class="btn btn-ghost btn-md">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-md">Save Changes</button>
                </div>
            </form>
        </article>
    </div>
<?php
}
?>