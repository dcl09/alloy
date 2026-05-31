<?php
require_once(__DIR__ . '/../../components/profile_titles.php');

function output_admin_overview(User $user, string $successMessage, string $title, string $subtitle, array $stats, array $ticketStats)
{
    output_profile_title($title, $subtitle, false);
?>

    <?php if (!empty($successMessage)): ?>
        <p style="color: var(--success); font-size: 14px; margin-bottom: 32px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
            <?= htmlspecialchars($successMessage); ?>
        </p>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--space-8); margin-bottom: var(--space-12);">

        <article class="card p-8 flex flex-col justify-between" style="min-height: 120px;">
            <small class="text-xs uppercase text-muted font-semibold tracking-widest mb-4">Total Members</small>
            <strong class="text-3xl font-black text-on-surface"><?= $stats['total_members'] ?></strong>
        </article>

        <article class="card p-8 flex flex-col justify-between" style="min-height: 120px;">
            <small class="text-xs uppercase text-muted font-semibold tracking-widest mb-4">Total Trainers</small>
            <strong class="text-3xl font-black text-on-surface"><?= $stats['total_trainers'] ?></strong>
        </article>

    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: var(--space-8);">

        <article class="card p-8 flex flex-col h-full">
            <h2 class="text-xl font-bold text-on-surface mb-8">Support Tickets</h2>

            <div class="flex flex-col gap-4 flex-1">
                <div class="flex justify-between items-center bg-surface-container-low rounded" style="padding: var(--space-4) var(--space-6);">
                    <span class="text-sm font-semibold text-muted">Open Pending</span>
                    <strong class="text-error text-sm"><?= $ticketStats['open'] ?> Tickets</strong>
                </div>

                <div class="flex justify-between items-center bg-surface-container-low rounded" style="padding: var(--space-4) var(--space-6);">
                    <span class="text-sm font-semibold text-muted">In Analysis</span>
                    <strong class="text-tertiary text-sm"><?= $ticketStats['under_review'] ?> Tickets</strong>
                </div>
            </div>

            <a href="?tab=support_and_disputes" class="btn btn-ghost btn-md w-full mt-8">Manage Tickets</a>
        </article>

        <div class="flex flex-col h-full">
            <?php
            $hasMaintenance = $stats['maintenance_count'] > 0;
            $alertStyle = $hasMaintenance
                ? 'border: 1px solid var(--cancel-color); background: rgba(255, 77, 77, 0.08);'
                : 'border: 1px solid var(--success); background: rgba(76, 175, 80, 0.08);';
            $textColor = $hasMaintenance ? 'text-error' : 'text-success';
            $icon = $hasMaintenance ? 'build' : 'check_circle';
            $alertTitle = $hasMaintenance ? 'Maintenance Alert' : 'Systems Operational';
            ?>
            <div class="card p-8 flex flex-col gap-2 h-full" style="border-radius: 12px; <?= $alertStyle ?>">
                <div class="flex items-center gap-2 <?= $textColor ?>">
                    <span class="material-symbols-outlined" style="font-size: 20px;"><?= $icon ?></span>
                    <small class="text-sm font-bold uppercase tracking-wide"><?= $alertTitle ?></small>
                </div>

                <?php if ($hasMaintenance): ?>
                    <p class="text-sm text-on-surface-variant mt-4 leading-relaxed flex-1">
                        There are <strong><?= $stats['maintenance_count'] ?></strong> equipment pieces marked as inactive or awaiting repairs.
                    </p>
                    <a href="?tab=equipment" class="btn btn-danger btn-sm w-full mt-4 text-center">
                        Review Equipment
                    </a>
                <?php else: ?>
                    <p class="text-sm text-on-surface-variant mt-4 leading-relaxed flex-1">
                        All gym equipment is currently fully operational and available for members.
                    </p>
                    <a href="?tab=equipment" class="btn btn-ghost btn-sm w-full mt-4 text-center">
                        View Inventory
                    </a>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <article class="card p-8 mt-8">
        <h2 class="text-xl font-bold text-on-surface mb-6">Quick Admin Actions</h2>
        <div class="flex gap-4 flex-wrap">
            <a href="?tab=users&action=create" class="btn btn-neutral btn-md flex-1 text-center">Create User Account</a>
            <a href="?tab=schedule_management" class="btn btn-primary btn-md flex-1 text-center">Manage Weekly Schedule</a>
            <a href="?tab=class_catalog" class="btn btn-ghost btn-md flex-1 text-center">Edit Class Catalog</a>
        </div>
    </article>

<?php
}
?>