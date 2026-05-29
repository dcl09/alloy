<?php
require_once(__DIR__ . '/../../components/profile_titles.php');

function output_admin_schedule(
    array $schedule,
    array $gym_classes,
    array $trainers,
    array $gyms,
    ?ScheduledClass $edit_schedule,
    string $successMessage,
    string $errorMessage
) {
    output_profile_title('Schedule Management', 'Assign trainers & manage times');

    if ($successMessage): ?>
        <p style="color: var(--success); font-size: 14px; margin-bottom: 24px; font-weight: 600;"><?= htmlspecialchars($successMessage) ?></p>
    <?php endif; ?>

    <?php if ($errorMessage): ?>
        <div class="error-message"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <div class="profile-grid">
        <article class="card p-6">
            <h2 class="text-lg font-bold text-on-surface mb-6"><?= $edit_schedule ? 'Edit Schedule' : 'Schedule New Class' ?></h2>
            <form method="POST" action="/actions/action_admin_scheduled_class.php">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                <input type="hidden" name="action" value="<?= $edit_schedule ? 'edit' : 'create' ?>">
                <?php if ($edit_schedule): ?>
                    <input type="hidden" name="id" value="<?= $edit_schedule->id ?>">
                <?php endif; ?>

                <div class="flex flex-col gap-4 mb-6">
                    <?php if (!$edit_schedule): ?>
                        <div class="flex flex-col gap-2">
                            <label class="form-label">Class Type</label>
                            <select name="gym_class_id" class="input-base w-full" required>
                                <?php foreach ($gym_classes as $gc): ?>
                                    <option value="<?= $gc->id ?>"><?= htmlspecialchars($gc->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php else: ?>
                        <div class="p-2 bg-surface-container-low rounded mb-2">
                            <strong class="text-on-surface"><?= htmlspecialchars($edit_schedule->gymClass->name) ?></strong>
                        </div>
                        <input type="hidden" name="gym_class_id" value="<?= $edit_schedule->gym_class_id ?>">
                    <?php endif; ?>

                    <div class="flex flex-col gap-2">
                        <label class="form-label">Trainer</label>
                        <select name="trainer_id" class="input-base w-full" required>
                            <?php foreach ($trainers as $t): ?>
                                <option value="<?= $t['id'] ?>" <?= $edit_schedule && $edit_schedule->trainer_id == $t['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($t['trainer_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="flex gap-6">
                        <div class="flex flex-1 flex-col gap-2">
                            <label class="form-label">Date & Start Time</label>
                            <input type="datetime-local" name="start_time" class="input-base w-full" required
                                value="<?= $edit_schedule ? date('Y-m-d\TH:i', strtotime($edit_schedule->start_time)) : '' ?>">
                        </div>
                        <div class="flex flex-1 flex-col gap-2">
                            <label class="form-label">End Time</label>
                            <input type="datetime-local" name="end_time" class="input-base w-full" required
                                value="<?= $edit_schedule ? date('Y-m-d\TH:i', strtotime($edit_schedule->end_time)) : '' ?>">
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="form-label">Capacity</label>
                        <input type="number" name="capacity" class="input-base w-full" required
                            value="<?= $edit_schedule ? $edit_schedule->capacity : '20' ?>">
                    </div>

                    <?php if ($edit_schedule): ?>
                        <div class="flex flex-col gap-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="input-base w-full">
                                <option value="Scheduled" <?= $edit_schedule->status === 'Scheduled' ? 'selected' : '' ?>>Scheduled</option>
                                <option value="Cancelled" <?= $edit_schedule->status === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-col gap-2">
                            <label class="form-label">Gym Location</label>
                            <select name="gym_id" class="input-base w-full" required>
                                <?php foreach ($gyms as $gym): ?>
                                    <option value="<?= $gym['id'] ?>"><?= htmlspecialchars($gym['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="flex justify-between">
                    <?php if ($edit_schedule): ?>
                        <a href="?tab=schedule_management" class="btn btn-ghost btn-md">Cancel</a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-neutral btn-md"><?= $edit_schedule ? 'Update Schedule' : 'Add to Schedule' ?></button>
                </div>
            </form>
        </article>

        <div class="profile-grid-full">
            <h3 class="text-lg font-bold text-on-surface mb-4">All Scheduled Classes</h3>
            <div class="card">
                <div class="p-4 bg-surface-container-low border-b border-outline-variant font-bold text-xs uppercase text-muted schedule-header-row">
                    <span class="schedule-header-col">Class / Trainer</span>
                    <span class="schedule-header-col">Time / Capacity</span>
                    <div class="schedule-header-actions">Actions</div>
                </div>
                <?php foreach ($schedule as $item):
                    $date = date('M d, H:i', strtotime($item->start_time));
                    $isPast = strtotime($item->start_time) < time();
                ?>
                    <div class="list-item-split items-center <?= $isPast ? 'text-muted' : '' ?>">
                        <div class="flex flex-col">
                            <strong class="text-on-surface"><?= htmlspecialchars($item->gymClass->name) ?></strong>
                            <span class="text-xs"><?= htmlspecialchars($item->trainer_name) ?></span>
                        </div>
                        <div class="text-right flex flex-col">
                            <span class="text-sm font-medium"><?= $date ?></span>
                            <span class="text-xs text-muted"><?= $item->current_enrolled ?>/<?= $item->capacity ?> Enrolled</span>
                        </div>
                        <div class="flex gap-2 justify-end schedule-header-actions">
                            <a href="?tab=schedule_management&edit_id=<?= $item->id ?>" class="btn btn-ghost btn-sm">Edit</a>
                            <form method="POST" action="/actions/action_admin_scheduled_class.php" onsubmit="return confirm('Remove this class from schedule?');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $item->id ?>">
                                <button type="submit" class="btn btn-ghost btn-sm hover-to-danger">Remove</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php } ?>