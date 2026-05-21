<?php
function output_classes_cards(array $scheduled_classes)
{
?>
    <div class="classes-grid">
        <?php
        foreach ($scheduled_classes as $class) {
            output_class_card($class);
        }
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
    </div>
    </main>
<?php
}

function output_class_card(ScheduledClass $class)
{
    // Mapear categorias a classes css
    $color_mapping = [
        'Mind & Body' => 'badge-primary',
        'Cardio'      => 'badge-tertiary',
        'Strength'    => 'badge-primary-container',
        'Intensity'   => 'badge-secondary'
    ];

    $category_name = $class->gymClass->category ?? 'Cardio';
    $badge_class = $color_mapping[$category_name] ?? 'badge-primary';

    $start = strtotime($class->start_time);
    $end = strtotime($class->end_time);
    $duration_minutes = round(($end - $start) / 60);
    $formatted_hour = date('H:i', $start);
    $day_of_week = date('l', $start);
?>
    <article class="card shadow hover-zoom-img">
        <div class="card-image-wrapper">
            <img src="<?= htmlspecialchars($class->gymClass->image_url) ?>" alt="<?= htmlspecialchars($class->gymClass->name) ?>" class="card-img" loading="lazy" />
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
                        <?= htmlspecialchars($day_of_week) ?>
                    </p>
                </div>
                <div class="flex flex-col items-center minimum-width-hour">
                    <span class="text-lg font-bold text-on-surface leading-tight">
                        <?= htmlspecialchars($formatted_hour) ?>
                    </span>
                </div>
            </div>

            <div class="flex justify-between items-center">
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
        </div>
    </article>
<?php
}
