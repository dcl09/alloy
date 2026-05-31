<?php
require_once(__DIR__ . '/stars.php');

function output_classes_cards(
    array $scheduled_classes,
    bool $show_actions = false,
    array $user_booked_classes = []
) {
?>
    <div class="classes-grid">
        <?php
        if (empty($scheduled_classes)) {
            echo '
            <div class="col-span-full flex flex-col items-center justify-center min-h-empty mb-16">
                <span class="material-symbols-outlined text-muted text-3xl mb-4" aria-hidden="true">search_off</span>
                <h2 class="text-xl font-bold text-on-surface mb-2">No classes found</h2>
                <p class="text-muted text-base">Try adjusting your filters to find what you\'re looking for.</p>
            </div>';
        } else {
            foreach ($scheduled_classes as $class) {
                $is_enrolled = in_array($class->id, $user_booked_classes);
                output_class_card($class, $show_actions, $is_enrolled, $class->current_enrolled);
            }
        }

        if (!$show_actions && !empty($scheduled_classes)) {
        ?>
            <div class="card-ad shadow">
                <h2 class="card-ad-title">Need Personalized Support?</h2>
                <p class="card-ad-desc">
                    Our Personal Trainers help you reach your goals faster.
                </p>
                <button class="btn btn-inverted btn-md" type="button">
                    Learn More
                </button>
            </div>
        <?php } ?>
    </div>
<?php
}

function output_class_card(
    ScheduledClass $class,
    bool $show_actions = false,
    bool $is_enrolled = false,
    int $current_enrolled = 0
) {
    $color_mapping = [
        'Mind & Body' => 'badge-primary',
        'Cardio' => 'badge-tertiary',
        'Strength' => 'badge-primary-container',
        'Intensity' => 'badge-secondary'
    ];
    $category_name = $class->gymClass->category ?? 'Cardio';
    $badge_class = $color_mapping[$category_name] ?? 'badge-primary';
    $start = strtotime($class->start_time);
    $end = strtotime($class->end_time);
    $duration_minutes = round(($end - $start) / 60);
    $formatted_hour = date('H:i', $start);

    $date_display = date('D, M d', $start);
?>
    <article class="card shadow hover-zoom-img">
        <div class="card-image-wrapper">
            <img src="/<?= htmlspecialchars(ltrim($class->gymClass->image_url, '/')) ?>" alt="<?= htmlspecialchars($class->gymClass->name) ?>" class="card-img" loading="lazy" />
            <span class="badge <?= htmlspecialchars($badge_class) ?> card-badge"><?= htmlspecialchars($category_name) ?></span>
            <div class="card-gradient" aria-hidden="true"></div>
        </div>
        <div class="card-content">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-lg font-bold text-on-surface mb-1">
                        <?= htmlspecialchars($class->gymClass->name) ?>
                    </h3>
                    <p class="text-xs font-semibold text-primary uppercase tracking-wider">
                        <?= htmlspecialchars($date_display) ?>
                    </p>
                    <?php if ($class->gymClass->avg_rating !== null): ?>
                        <div class="flex items-center gap-2 mt-1">
                            <?= render_stars((float)$class->gymClass->avg_rating, 'text-xs') ?>
                            <span class="text-xs font-bold text-tertiary"><?= number_format((float)$class->gymClass->avg_rating, 2) ?></span>
                            <span class="text-xs text-muted">(<?= $class->gymClass->review_count ?>)</span>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="flex flex-col items-center minimum-width-hour">
                    <span class="text-lg font-bold text-on-surface leading-tight">
                        <?= htmlspecialchars($formatted_hour) ?>
                    </span>
                </div>
            </div>
            <div class="flex justify-between items-center <?= $show_actions ? 'mb-4' : '' ?>">
                <p class="flex items-center gap-1 text-sm text-muted mb-0">
                    <span class="material-symbols-outlined" aria-hidden="true">person</span>
                    <?= htmlspecialchars($class->trainer_name) ?>
                </p>
                <div class="flex flex-col items-center minimum-width-hour">
                    <span class="text-xs text-muted">
                        <?= (int)$duration_minutes ?> min
                    </span>
                </div>
            </div>
            <?php if ($show_actions):
                $csrf_token = function_exists('generate_csrf_token') ? generate_csrf_token() : '';
            ?>
                <div class="flex justify-between items-center mt-2">
                    <span class="text-xs text-muted font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined" style="font-size: 16px;">groups</span>
                        <?= $current_enrolled ?> / <?= $class->capacity ?> Spots
                    </span>
                    <?php if ($is_enrolled): ?>
                        <form method="POST" action="/actions/action_cancel_class.php" class="mb-0">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                            <input type="hidden" name="class_schedule_id" value="<?= $class->id ?>">
                            <button type="submit" class="btn btn-tertiary btn-sm hover-to-danger min-w-action">
                                <div class="text-swap">
                                    <span class="text-swap-default">Enrolled</span>
                                    <span class="text-swap-hover">Cancel</span>
                                </div>
                            </button>
                        </form>
                    <?php else: ?>
                        <form method="POST" action="/actions/action_book_class.php" class="mb-0">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                            <input type="hidden" name="class_schedule_id" value="<?= $class->id ?>">
                            <button type="submit" class="btn btn-neutral btn-sm min-w-action">
                                Enroll
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </article>
<?php
}
