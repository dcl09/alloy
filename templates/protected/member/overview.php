<?php
require_once(__DIR__ . '/../../components/profile_titles.php');

function output_member_overview(User $user, string $successMessage, string $title, string $subtitle, array $myUpcomingClasses, array $machineStats, bool $has_open_tickets)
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
                        <div class="list-item-split items-center" style="padding: var(--space-4) 0;">
                            <div class="flex flex-col">
                                <strong class="text-base text-on-surface"><?= htmlspecialchars($class->gymClass->name); ?></strong>
                                <span class="text-sm text-muted"><?= htmlspecialchars($class->trainer_name); ?></span>
                            </div>
                            
                            <div class="text-on-surface font-medium">
                                <?= $dateFormatted; ?> à(s) <?= $timeFormatted; ?>
                            </div>
                            </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/actions/action_edit_profile.php" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                <input type="hidden" name="current_tab" value="overview">
                <div class="info-grid">
                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" value="<?php echo $user->firstName; ?>" class="input-base w-full" required>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" value="<?php echo $user->lastName ?? ''; ?>" class="input-base w-full">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo $user->email; ?>" class="input-base w-full" required>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" value="<?php echo $user->phone; ?>" class="input-base w-full">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="foto_perfil">Change Profile Photo</label>
                        <input type="file" id="foto_perfil" name="foto_perfil" class="input-base w-full" accept="image/*" style="padding: 6px;">
                    </div>
                </div>

                <div class="flex gap-4 justify-end mt-4">
                    <button type="reset" class="btn btn-reset">Reset All</button>
                    <button type="submit" class="btn btn-neutral btn-md">Save</button>
                </div>
            </form>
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

        <article class="card p-6 profile-grid-full">
            <h2 class="text-lg font-bold text-on-surface mb-6">Upcoming Classes</h2>

            <?php if (empty($my_classes)): ?>
                <p class="text-on-surface-variant">You have no upcoming classes.</p>
                <a href="?tab=class_booking" class="btn btn-primary btn-md mt-4">Browse Schedule</a>
            <?php else: ?>
                <?php 
                // show max 3 classes
                $display_classes = array_slice($my_classes, 0, 3); 
                foreach ($display_classes as $class): 
                    $start = strtotime($class->start_time);
                    $end = strtotime($class->end_time);
                ?>
                    <div class="list-item-split items-center">
                        <div class="flex flex-col">
                            <strong class="text-base text-on-surface"><?= htmlspecialchars($class->gymClass->name) ?></strong>
                            <span class="text-sm text-muted"><?= htmlspecialchars($class->trainer_name) ?></span>
                        </div>
                        <div class="text-on-surface font-medium">
                            <?= date('M d, H:i', $start) ?> - <?= date('H:i', $end) ?>
                        </div>
                        <button type="submit" form="cancel-class-<?= $class->id ?>" class="btn btn-danger btn-sm">Cancel</button>
                    </div>
                    
                    <form id="cancel-class-<?= $class->id ?>" method="POST" action="/actions/action_cancel_class.php" style="display:none;">
                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                        <input type="hidden" name="class_schedule_id" value="<?= $class->id ?>">
                    </form>
                <?php endforeach; ?>
                
                <?php if (count($my_classes) > 3): ?>
                    <div class="mt-4">
                        <a href="?tab=my_bookings" class="btn btn-ghost btn-sm">View All Bookings</a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </article>

        <?php if ($has_open_tickets): ?>
            <article class="card p-6 profile-grid-full" style="border: 1px solid var(--warning); background: rgba(234, 179, 8, 0.1);">
                <div class="flex items-center gap-2 text-warning mb-2">
                    <span class="material-symbols-outlined">warning</span>
                    <small class="text-sm font-bold uppercase tracking-wide">Pending Support Ticket</small>
                </div>
                <p class="text-sm text-on-surface-variant mt-1">
                    You have an open support ticket. We are reviewing your case.
                </p>
                <a href="?tab=support_and_disputes" class="btn btn-ghost btn-sm mt-2">View Ticket</a>
            </article>
        <?php endif; ?>

    </div>
<?php
}
?>