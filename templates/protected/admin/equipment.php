<?php
require_once(__DIR__ . '/../../components/profile_titles.php');

function output_admin_equipment(User $user, array $equipmentList, string $successMessage, string $errorMessage, string $title, string $subtitle)
{
    if (isset($_GET['action']) && $_GET['action'] === 'create') {
        output_admin_create_equipment_form($errorMessage);
        return;
    }
?>
    <header class="flex justify-between items-end mb-8">
        <div>
            <span class="text-xs uppercase text-muted"><?= htmlspecialchars($title); ?></span>
            <h1 class="text-xl font-bold text-on-surface"><?= htmlspecialchars($subtitle); ?></h1>
        </div>
        <a href="profile.php?tab=equipment&action=create" class="btn btn-primary btn-md">Add New Machine</a>
    </header>

    <?php if (!empty($successMessage)): ?>
        <div class="error-message flex items-center gap-2 mb-6" style="background: rgba(76, 175, 80, 0.1); border-color: var(--success); color: var(--success);">
            <span class="material-symbols-outlined">check_circle</span>
            <?= htmlspecialchars($successMessage); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errorMessage)): ?>
        <div class="error-message flex items-center gap-2 mb-6">
            <span class="material-symbols-outlined">error</span>
            <?= htmlspecialchars($errorMessage); ?>
        </div>
    <?php endif; ?>

    <div class="profile-grid profile-grid-full">
        <article class="card p-6">
            <h2 class="text-lg font-bold text-on-surface mb-6">Gym Floor Inventory</h2>

            <div class="flex flex-col">
                <?php if (empty($equipmentList)): ?>
                    <p class="text-sm text-muted p-4">No equipment registered yet.</p>
                <?php else: ?>
                    <?php foreach ($equipmentList as $item): 
                        $isMaintenance = $item->status === 'Maintenance';
                    ?>
                        <div class="list-item-split items-center">
                            
                            <div class="flex flex-col gap-1">
                                <strong class="text-base text-on-surface">
                                    <?= htmlspecialchars($item->identifier); ?>
                                    <span class="text-xs text-muted">(ID: <?= $item->id; ?>)</span>
                                </strong>
                            </div>

                            <div class="flex items-center gap-4">
                                <?php if (!$isMaintenance): ?>
                                    <span class="badge badge-tertiary">Available</span>
                                <?php else: ?>
                                    <span class="badge" style="background: rgba(255, 77, 77, 0.2); color: var(--cancel-color);">Under Maintenance</span>
                                <?php endif; ?>
                            </div>

                            <div class="flex gap-2 items-center">
                                
                                <form method="POST" action="../actions/action_admin_equipment.php">
                                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="equipment_id" value="<?= $item->id; ?>">
                                    <input type="hidden" name="current_status" value="<?= htmlspecialchars($item->status); ?>">
                                    
                                    <?php if (!$isMaintenance): ?>
                                        <button type="submit" class="btn btn-ghost btn-sm" style="padding: var(--space-2) var(--space-4);">Set Maintenance</button>
                                    <?php else: ?>
                                        <button type="submit" class="btn btn-neutral btn-sm" style="padding: var(--space-2) var(--space-4);">Set Available</button>
                                    <?php endif; ?>
                                </form>

                                <form method="POST" action="../actions/action_admin_equipment.php" onsubmit="return confirm('Are you sure you want to remove this item?');">
                                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="equipment_id" value="<?= $item->id; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: var(--space-2) var(--space-4);">Remove</button>
                                </form>
                            </div>

                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </article>
    </div>
<?php
}

function output_admin_create_equipment_form(string $errorMessage = "")
{
?>
    <header class="flex justify-between items-end mb-8">
        <div>
            <span class="text-xs uppercase text-muted">Administration</span>
            <h1 class="text-xl font-bold text-on-surface">Add New Equipment</h1>
        </div>
        <a href="profile.php?tab=equipment" class="btn btn-neutral btn-md">Return To List</a>
    </header>

    <?php if (!empty($errorMessage)): ?>
        <div class="error-message flex items-center gap-2 mb-6">
            <span class="material-symbols-outlined">error</span>
            <?= htmlspecialchars($errorMessage); ?>
        </div>
    <?php endif; ?>

    <div class="profile-grid profile-grid-full">
        <article class="card p-6" style="max-width: 600px;">
            <form method="POST" action="../actions/action_admin_equipment.php" class="flex flex-col gap-4">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                <input type="hidden" name="action" value="create">

                <div class="flex flex-col gap-2">
                    <label class="form-label" for="machine_name">Machine / Equipment Name</label>
                    <input type="text" id="machine_name" name="name" placeholder="e.g., Row Tank Premium, Squat Rack 2" required class="input-base w-full">
                </div>

                <div class="flex flex-col gap-2">
                    <label class="form-label" for="initial_status">Initial Status</label>
                    <select id="initial_status" name="status" class="input-base w-full" style="background-color: var(--surface-container-high); color: var(--on-surface);">
                        <option value="Available">Available</option>
                        <option value="Maintenance">Maintenance</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2 mt-4">
                    <a href="profile.php?tab=equipment" class="btn btn-ghost btn-md">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-md">Register Item</button>
                </div>
            </form>
        </article>
    </div>
<?php
}
?>