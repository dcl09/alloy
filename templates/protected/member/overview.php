<?php
require_once(__DIR__ . '/../../components/profile_titles.php');

function output_member_overview(User $user, string $successMessage, string $title, string $subtitle, array $myUpcomingClasses, ?ScheduledClass $nextClass, array $machineStats, int $activeReservationsCount, string $planName = 'No Plan', bool $has_open_tickets)
{
    $nextClassTimeStr = "--:--";
    if ($nextClass) {
        $nextClassTimeStr = date('H:i', strtotime($nextClass->start_time));
    }

    output_profile_title($title, $subtitle, true, $nextClassTimeStr);
?>
    <?php if (!empty($successMessage)): ?>
        <p style="color: var(--success); font-size: 14px; margin-bottom: 32px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
            <?= htmlspecialchars($successMessage); ?>
        </p>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--space-8); margin-bottom: var(--space-12);">
        <article class="card p-8 flex flex-col justify-between" style="min-height: 120px;">
            <small class="text-xs uppercase text-muted font-semibold tracking-widest mb-4">My Active Plan</small>
            <strong class="text-3xl font-black text-on-surface"><?= htmlspecialchars($planName) ?></strong>
        </article>

        <article class="card p-8 flex flex-col justify-between" style="min-height: 120px;">
            <small class="text-xs uppercase text-muted font-semibold tracking-widest mb-4">Upcoming Classes</small>
            <strong class="text-3xl font-black text-on-surface"><?= count($myUpcomingClasses) ?></strong>
        </article>

        <article class="card p-8 flex flex-col justify-between" style="min-height: 120px;">
            <small class="text-xs uppercase text-muted font-semibold tracking-widest mb-4">Equip. Reserved</small>
            <strong class="text-3xl font-black text-on-surface"><?= $activeReservationsCount ?></strong>
        </article>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: var(--space-8);">

        <article class="card p-8 flex flex-col h-full">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-xl font-bold text-on-surface">Your Schedule</h2>
                <a href="?tab=class_booking" class="btn btn-ghost btn-sm text-xs">Book More</a>
            </div>

            <?php if (empty($myUpcomingClasses)): ?>
                <div class="flex flex-col items-center justify-center p-8 text-center bg-surface-container-low rounded border border-outline-variant h-full">
                    <p class="text-base text-on-surface font-semibold mb-2">No upcoming classes</p>
                    <p class="text-sm text-muted mb-6">You haven't booked any classes yet.</p>
                    <a href="?tab=class_booking" class="btn btn-primary btn-sm">View Schedule</a>
                </div>
            <?php else: ?>
                <div class="flex flex-col gap-4">
                    <?php
                    foreach (array_slice($myUpcomingClasses, 0, 4) as $class):
                        $timestamp = strtotime($class->start_time);
                        $dateFormatted = date('D, d M', $timestamp);
                        $timeFormatted = date('H:i', $timestamp);
                        $isNext = ($nextClass !== null && $nextClass->id === $class->id);
                    ?>
                        <div class="flex justify-between items-center rounded <?= $isNext ? 'bg-primary-container bg-opacity-20 border-l-4 border-primary' : 'bg-surface-container-low' ?>" style="padding: var(--space-4) var(--space-6);">
                            <div class="flex flex-col gap-1">
                                <strong class="text-base text-on-surface flex items-center gap-2">
                                    <?= htmlspecialchars($class->gymClass->name); ?>
                                    <?php if ($isNext): ?>
                                        <span class="badge badge-tertiary" style="font-size: 9px; padding: 3px 6px;">NEXT</span>
                                    <?php endif; ?>
                                </strong>
                                <span class="text-xs text-muted">with <?= htmlspecialchars($class->trainer_name); ?></span>
                            </div>

                            <div class="text-on-surface font-medium text-right flex flex-col gap-1">
                                <span class="text-sm font-bold"><?= $timeFormatted; ?></span>
                                <span class="text-xs text-muted"><?= $dateFormatted; ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if (count($myUpcomingClasses) > 4): ?>
                        <a href="?tab=my_bookings" class="text-xs text-center text-primary mt-4 uppercase font-bold tracking-wide hover:underline">View all <?= count($myUpcomingClasses) ?> bookings</a>
                    <?php endif; ?>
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

        <div class="flex flex-col gap-8 h-full">

            <article class="card p-8 flex flex-col">
                <h2 class="text-xl font-bold text-on-surface mb-8">Machines in Use</h2>

                <div class="flex flex-col gap-4 flex-1">
                    <div class="flex justify-between items-center bg-surface-container-low rounded" style="padding: var(--space-4) var(--space-6);">
                        <span class="text-sm font-semibold text-muted">Treadmills</span>
                        <strong class="text-tertiary text-sm">
                            <?= $machineStats['treadmills']['avail']; ?>/<?= $machineStats['treadmills']['total']; ?> Available
                        </strong>
                    </div>

                    <div class="flex justify-between items-center bg-surface-container-low rounded" style="padding: var(--space-4) var(--space-6);">
                        <span class="text-sm font-semibold text-muted">Bikes</span>
                        <strong class="text-tertiary text-sm">
                            <?= $machineStats['bikes']['avail']; ?>/<?= $machineStats['bikes']['total']; ?> Available
                        </strong>
                    </div>

                    <div class="flex justify-between items-center bg-surface-container-low rounded" style="padding: var(--space-4) var(--space-6);">
                        <span class="text-sm font-semibold text-muted">Benches</span>
                        <strong class="text-tertiary text-sm">
                            <?= $machineStats['benches']['avail']; ?>/<?= $machineStats['benches']['total']; ?> Available
                        </strong>
                    </div>
                </div>

                <a href="?tab=reserve_equipment" class="btn btn-ghost btn-md w-full mt-8">Reserve Equipment</a>
            </article>

            <div class="card p-8 bg-surface-container-low mt-auto" style="border: 1px solid var(--outline-variant);">
                <h3 class="text-base font-bold text-on-surface mb-3">Need to leave feedback?</h3>
                <p class="text-xs text-muted mb-6 leading-relaxed">Did a machine break? Did you love the last class? Let us know!</p>
                <div class="flex gap-4">
                    <a href="?tab=reviews" class="btn btn-neutral btn-sm flex-1 text-center">Rate Class</a>
                    <a href="?tab=support_and_disputes" class="btn btn-ghost btn-sm flex-1 text-center">Report Issue</a>
                </div>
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