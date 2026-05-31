<?php
require_once(__DIR__ . '/../../components/profile_titles.php');

function output_trainer_overview(User $user, string $successMessage, string $title, string $subtitle, ?ScheduledClass $nextClass, ?float $globalRating)
{
    $headerTime = "--:--";
    if ($nextClass) {
        $headerTime = date('H:i', strtotime($nextClass->start_time));
    }

    output_profile_title($title, $subtitle, true, $headerTime);
?>
    <div class="profile-grid">

        <article class="card p-6">
            <h2 class="text-lg font-bold text-on-surface mb-6">Next Class To Teach</h2>

            <?php if ($nextClass === null): ?>
                <p class="text-sm text-muted">You have no upcoming classes scheduled.</p>
            <?php else: ?>
                <?php 
                    $timestamp = strtotime($nextClass->start_time);
                    $dateFormatted = date('l, d F', $timestamp);
                    $timeFormatted = date('H:i', $timestamp);
                    $enrolledCount = count($nextClass->students);
                ?>
                
                <div class="mb-6" style="padding-left: 4px;">
                    <div class="mb-2" style="margin-left: -4px;">
                        <span class="text-xs font-bold text-tertiary uppercase" style="background: rgba(var(--tertiary-rgb), 0.1); padding: 4px 8px; border-radius: 4px; display: inline-block;">
                            <?= htmlspecialchars($nextClass->gymClass->category); ?>
                        </span>
                    </div>
                    <h3 class="text-2xl font-black text-on-surface" style="margin: 0; line-height: 1.2;">
                        <?= htmlspecialchars($nextClass->gymClass->name); ?>
                    </h3>
                </div>

                <div class="list-item-split">
                    <span class="text-muted">Date</span>
                    <span class="text-on-surface"><?= $dateFormatted; ?></span>
                </div>

                <div class="list-item-split">
                    <span class="text-muted">Time</span>
                    <strong class="text-on-surface"><?= $timeFormatted; ?> <small class="text-muted" style="font-weight: normal;">(<?= $nextClass->capacity; ?> min)</small></strong>
                </div>

                <div class="list-item-split">
                    <span class="text-muted">Students</span>
                    <span class="text-on-surface"><strong><?= $enrolledCount; ?></strong> / <?= $nextClass->capacity; ?></span>
                </div>
            <?php endif; ?>
        </article>

        <div class="profile-grid-right">
            
            <article class="card p-6">
                <h2 class="text-lg font-bold text-on-surface mb-4">Class Reviews</h2>
                <div class="flex items-center" style="gap: 16px; padding-left: 4px;">
                    <div class="text-4xl font-black text-primary">
                        <?= $globalRating !== null ? $globalRating : 'N/A'; ?>
                    </div>
                    <div>
                        <div class="flex text-primary">
                            <?php 
                            $stars = $globalRating !== null ? (int)round($globalRating) : 0;
                            for ($i = 1; $i <= 5; $i++): 
                            ?>
                                <span class="material-symbols-outlined" style="font-size: 20px; font-variation-settings: 'FILL' <?= $i <= $stars ? 1 : 0 ?>;">star</span>
                            <?php endfor; ?>
                        </div>
                        <p class="text-xs text-muted mt-1">Average performance</p>
                    </div>
                </div>
            </article>

            <div class="card-bordered-center">
                <p class="text-sm font-semibold text-on-surface mb-4">Check today's attendance list</p>
                <a href="profile.php?tab=my_students" class="btn btn-primary btn-md" style="text-decoration: none; display: inline-block; width: 100%; text-align: center;">
                    VIEW MY STUDENTS
                </a>
            </div>

        </div>

    </div>
<?php
}
?>