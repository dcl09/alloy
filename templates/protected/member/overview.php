<?php
require_once(__DIR__ . '/../../components/profile_titles.php');

function output_member_overview(User $user, string $successMessage, string $title, string $subtitle, array $myUpcomingClasses, array $machineStats)
{
    $nextClassTimeStr = "--:--";
    $agora = time();

    foreach ($myUpcomingClasses as $class) {
        $horaInicio = strtotime($class->start_time);
        if ($horaInicio > $agora) {
            $nextClassTimeStr = date('H:i', $horaInicio);
            break;
        }
    }

    output_profile_title($title, $subtitle, true, $nextClassTimeStr);
?>
    <?php if (!empty($successMessage)): ?>
        <p style="color: #4caf50; font-size: 14px; margin-bottom: 24px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
            <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
            <?= htmlspecialchars($successMessage); ?>
        </p>
    <?php endif; ?>

    <div class="profile-grid">

        <article class="card p-6">
            <h2 class="text-lg font-bold text-on-surface mb-6">Upcoming Classes</h2>

            <?php if (empty($myUpcomingClasses)): ?>
                <p class="text-sm text-muted">You are not enrolled in any classes yet.</p>
            <?php else: ?>
                <div class="flex flex-col">
                    <?php foreach ($myUpcomingClasses as $class): 
                        $timestamp = strtotime($class->start_time);
                        $dateFormatted = date('D, d M', $timestamp);
                        $timeFormatted = date('H:i', $timestamp);
                    ?>
                        <div class="list-item-split items-center">
                            <div class="flex flex-col">
                                <strong class="text-base text-on-surface"><?= htmlspecialchars($class->gymClass->name); ?></strong>
                                <span class="text-sm text-muted"><?= htmlspecialchars($class->trainer_name); ?></span>
                            </div>
                            
                            <div class="text-on-surface font-medium">
                                <?= $dateFormatted; ?> à(s) <?= $timeFormatted; ?>
                            </div>

                            <form method="POST" action="/actions/action_cancel_class.php" onsubmit="return confirm('Do you really want to cancel your enrollment?');">
                                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                                <input type="hidden" name="class_schedule_id" value="<?= $class->id; ?>">
                                <button type="submit" class="btn btn-danger btn-sm" style="padding: var(--space-2) var(--space-4);">Cancelar</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>

        <div class="profile-grid-right">

            <article class="card p-6">
                <h2 class="text-lg font-bold text-on-surface mb-6">Machines in Use</h2>

                <div class="list-item-split">
                    <span class="text-muted">Treadmills</span>
                    <strong class="text-tertiary">
                        <?= $machineStats['treadmills']['avail']; ?>/<?= $machineStats['treadmills']['total']; ?> Available
                    </strong>
                </div>

                <div class="list-item-split">
                    <span class="text-muted">Bikes</span>
                    <strong class="text-tertiary">
                        <?= $machineStats['bikes']['avail']; ?>/<?= $machineStats['bikes']['total']; ?> Available
                    </strong>
                </div>

                <div class="list-item-split">
                    <span class="text-muted">Benches</span>
                    <strong class="text-tertiary">
                        <?= $machineStats['benches']['avail']; ?>/<?= $machineStats['benches']['total']; ?> Available
                    </strong>
                </div>
            </article>

            <div class="card-bordered-center">
                <small class="text-sm font-semibold text-on-surface">Need help with your plan?</small>
                <button class="btn btn-primary btn-md">Talk to a Trainer</button>
            </div>

        </div>

    </div>
<?php
}
?>