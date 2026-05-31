<?php
require_once(__DIR__ . '/../../components/profile_titles.php');

function output_admin_overview(User $user, string $successMessage, string $title, string $subtitle, array $stats, array $todayClasses, array $ticketStats)
{
    $nextClassTimeStr = "--:--";
    $agora = time();
    foreach ($todayClasses as $c) {
        $horaInicio = strtotime($c->start_time);
        if ($horaInicio > $agora) {
            $nextClassTimeStr = date('H:i', $horaInicio);
            break;
        }
    }

    output_profile_title($title, $subtitle, true, $nextClassTimeStr);
?>
    
    <div class="classes-grid mb-8">
        
        <article class="card p-6 flex flex-col gap-1">
            <small class="text-xs uppercase text-muted font-semibold tracking-wide">Total Members</small>
            <div class="flex items-center gap-3 mt-2">
                <span class="material-symbols-outlined text-primary" style="font-size: 28px;">groups</span>
                <strong class="text-2xl font-bold text-on-surface"><?= $stats['total_members'] ?></strong>
            </div>
        </article>

        <article class="card p-6 flex flex-col gap-1">
            <small class="text-xs uppercase text-muted font-semibold tracking-wide">Total Trainers</small>
            <div class="flex items-center gap-3 mt-2">
                <span class="material-symbols-outlined text-tertiary" style="font-size: 28px;">fitness_center</span>
                <strong class="text-2xl font-bold text-on-surface"><?= $stats['total_trainers'] ?></strong>
            </div>
        </article>

        <article class="card p-6 flex flex-col gap-1">
            <small class="text-xs uppercase text-muted font-semibold tracking-wide">Today's Classes</small>
            <div class="flex items-center gap-3 mt-2">
                <span class="material-symbols-outlined text-secondary" style="font-size: 28px;">bolt</span>
                <strong class="text-2xl font-bold text-on-surface"><?= $stats['ongoing_classes'] ?></strong>
            </div>
        </article>

    </div>

    <div class="profile-grid">

        <article class="card p-6">
            <h2 class="text-lg font-bold text-on-surface mb-6">Today's Schedule</h2>

            <?php if (empty($todayClasses)): ?>
                <p class="text-sm text-muted">No classes scheduled for today.</p>
            <?php else: ?>
                <div class="flex flex-col gap-4">
                    <?php foreach ($todayClasses as $class): 
                        $isFull = $class->current_enrolled >= $class->capacity;
                    ?>
                        <div class="list-item-split items-center">
                            <div class="flex flex-col">
                                <strong class="text-base text-on-surface"><?= htmlspecialchars($class->gymClass->name) ?></strong>
                                <span class="text-sm text-muted"><?= htmlspecialchars($class->trainer_name) ?></span>
                            </div>
                            
                            <div class="text-on-surface font-medium">
                                <?= date('H:i', strtotime($class->start_time)) ?> - <?= date('H:i', strtotime($class->end_time)) ?>
                            </div>
                            
                            <strong class="text-sm <?= $isFull ? 'text-error' : 'text-primary' ?>">
                                <?= $class->current_enrolled ?>/<?= $class->capacity ?> Inscritos
                            </strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>

        <div class="profile-grid-right">

            <article class="card p-6">
                <h2 class="text-lg font-bold text-on-surface mb-6">Support Tickets</h2>

                <div class="list-item-split">
                    <span class="text-muted">Open Pending</span>
                    <strong class="text-error"><?= $ticketStats['open'] ?> Tickets</strong>
                </div>

                <div class="list-item-split">
                    <span class="text-muted">Under Review</span>
                    <strong class="text-tertiary"><?= $ticketStats['under_review'] ?> Tickets</strong>
                </div>
            </article>

            <div class="card p-6 flex flex-col gap-2" style="border: 1px solid #ffb4ab; background: rgba(255, 180, 171, 0.15); border-radius: 12px;">
                <div class="flex items-center gap-2 text-error">
                    <span class="material-symbols-outlined" style="font-size: 20px;">build</span>
                    <small class="text-sm font-bold uppercase tracking-wide">Maintenance Alert</small>
                </div>
                <p class="text-xs text-on-surface-variant mt-1">
                    Existem <strong><?= $stats['maintenance_count'] ?></strong> equipamentos marcados como inativos ou a necessitar de reparação mecânica.
                </p>
                <a href="?tab=equipment" class="btn btn-danger btn-sm mt-2 text-center" style="width: 100%; display: block;">
                    Review Equipment
                </a>
            </div>

        </div>

        <article class="card p-6 profile-grid-full">
            <h2 class="text-lg font-bold text-on-surface mb-4">Quick Admin Actions</h2>
            <div class="flex gap-4 flex-wrap">
                <a href="?tab=users&action=create" class="btn btn-neutral btn-md">Create User Account</a>
                <a href="?tab=schedule_management" class="btn btn-primary btn-md">Manage Weekly Schedule</a>
                <a href="?tab=class_catalog" class="btn btn-ghost btn-md">Edit Class Catalog</a>
            </div>
        </article>

    </div>
<?php
}
?>