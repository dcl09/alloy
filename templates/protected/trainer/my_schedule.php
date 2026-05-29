<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../components/profile_titles.php');

function output_trainer_schedule(string $title, string $subtitle, array $classes)
{
    output_profile_title($title, $subtitle);
?>

    <!-- edit schedule modal (we keep this hidden by default) -->
    <div id="edit-modal" class="fixed inset-0 z-[100] flex items-center justify-center bg-black bg-opacity-80 backdrop-blur-sm hidden" aria-hidden="true">
        <div class="card p-8 max-w-lg w-full mx-4 shadow-lg relative" role="dialog" aria-modal="true">

            <div class="flex justify-between items-center mb-6 border-b border-outline-variant pb-4">
                <h2 class="text-xl font-bold text-on-surface">Edit Schedule</h2>
                <button type="button" id="cancel-modal-btn" onclick="closeEditModal()" class="text-muted hover:text-on-surface">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form id="edit-schedule-form" method="POST" action="/actions/action_trainer_schedule.php">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                <input type="hidden" name="id" id="modal-id">
                <input type="hidden" name="action" value="edit">

                <div class="flex flex-col gap-6 mb-8">
                    <div class="bg-surface-container-low p-4 rounded border-l-4 border-primary">
                        <span class="block text-xs text-muted uppercase tracking-wide mb-1">Editing Class</span>
                        <strong class="text-lg text-on-surface block mb-1" id="modal-class-name">Class Name</strong>
                        <span class="text-sm text-tertiary" id="modal-class-date">Date Info</span>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="flex flex-col gap-2">
                            <label class="form-label" for="edit-start">Start</label>
                            <input type="datetime-local" name="start_time" id="edit-start" class="input-base w-full" required>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="form-label" for="edit-end">End</label>
                            <input type="datetime-local" name="end_time" id="edit-end" class="input-base w-full" required>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="edit-capacity">Max Capacity</label>
                        <input type="number" name="capacity" id="edit-capacity" class="input-base w-full" min="1" required>
                    </div>
                </div>

                <div class="flex justify-end gap-4">
                    <button type="button" onclick="closeEditModal()" class="btn btn-ghost btn-md">Cancel</button>
                    <button type="submit" class="btn btn-neutral btn-md">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($classes)): ?>
        <div class="card p-12 flex flex-col items-center justify-center text-center w-full col-span-full">
            <span class="material-symbols-outlined text-muted mb-4" style="font-size: 3rem; opacity: 0.3;">event_busy</span>
            <h3 class="text-lg font-bold text-on-surface mb-2">No Classes Scheduled</h3>
            <p class="text-sm text-on-surface-variant max-w-sm">You don't have any upcoming classes assigned at the moment.</p>
        </div>
    <?php else: ?>
        <div class="classes-grid">
            <?php foreach ($classes as $class):
                $start = strtotime($class->start_time);
                $end = strtotime($class->end_time);
                $day_str = date('M d', $start);
                $time_str = date('H:i', $start);
                $duration = round(($end - $start) / 60);

                // data for script
                $js_start = date('Y-m-d\TH:i', $start);
                $js_end = date('Y-m-d\TH:i', $end);
                $img_url = ltrim($class->gymClass->image_url, '/');
            ?>
                <article class="card shadow hover-zoom-img flex flex-col h-full">
                    <div class="card-image-wrapper">
                        <img src="/<?= htmlspecialchars($img_url) ?>" alt="<?= htmlspecialchars($class->gymClass->name) ?>" class="card-img" loading="lazy" />
                        <div class="absolute top-4 left-4 bg-surface-container-high bg-opacity-90 backdrop-blur-md rounded px-3 py-2 border border-outline-variant">
                            <span class="block text-[10px] text-tertiary uppercase tracking-wider font-bold"><?= date('l', $start) ?></span>
                            <span class="block text-lg font-bold text-on-surface leading-none"><?= htmlspecialchars($day_str) ?></span>
                        </div>
                    </div>

                    <div class="card-content flex-1 flex flex-col">
                        <div class="mb-4">
                            <span class="badge badge-tertiary mb-2 inline-block"><?= htmlspecialchars($class->gymClass->category) ?></span>
                            <h3 class="text-xl font-bold text-on-surface leading-tight"><?= htmlspecialchars($class->gymClass->name) ?></h3>
                        </div>

                        <div class="flex items-center justify-between text-sm text-muted mb-6 mt-auto">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-tertiary">schedule</span>
                                <span><?= htmlspecialchars($time_str) ?> (<?= $duration ?>m)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-tertiary">groups</span>
                                <span><?= (int)$class->current_enrolled ?> / <?= (int)$class->capacity ?></span>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="btn btn-ghost btn-sm w-full border-outline-variant hover:bg-surface-container-high"
                            onclick="openEditModal(<?= $class->id ?>, '<?= htmlspecialchars($class->gymClass->name) ?>', '<?= $js_start ?>', '<?= $js_end ?>', <?= $class->capacity ?>)">
                            <span class="material-symbols-outlined text-sm align-middle mr-1">edit</span>
                            Edit Schedule
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
<?php }
?>