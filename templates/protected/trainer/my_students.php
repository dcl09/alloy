<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../components/filter.php');
require_once(__DIR__ . '/../../../database/scheduled_class.class.php');
require_once(__DIR__ . '/../../components/profile_titles.php');

function output_trainer_my_students(array $filter_items, array $classes, string $title, string $subtitle)
{
    output_profile_title($title, $subtitle);
?>
    <section class="filter-section shadow" aria-label="Filter roster">
        <form method="GET">
            <input type="hidden" name="tab" value="my_students">
            <div class="filter-grid">
                <?php foreach ($filter_items as $filter) {
                ?>
                    <div class="form-group">
                        <label class="form-label" for="<?= htmlspecialchars('filter-' . $filter['name']) ?>">
                            <?= htmlspecialchars($filter['label']) ?>
                        </label>
                        <select id="<?= htmlspecialchars('filter-' . $filter['name']) ?>"
                            name="<?= htmlspecialchars($filter['name']) ?>"
                            class="input-base w-full">
                            <?php foreach ($filter['options'] as $option) {
                            ?>
                                <option value="<?= htmlspecialchars($option) ?>"
                                    <?= (isset($filter['selected']) && $filter['selected'] === $option) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($option) ?>
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                <?php
                }
                ?>
                <div class="filter-action">
                    <button class="btn btn-primary btn-md w-full" type="submit">Filter Roster</button>
                </div>
            </div>
        </form>
    </section>
<?php
    output_roster_class_cards($classes);
}

function output_roster_class_cards(array $classes)
{
?>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(20rem, 1fr)); gap: var(--space-8);">
        <?php foreach ($classes as $class) {
            output_roster_class_card($class);
        } ?>
    </div>
<?php
}

function output_roster_class_card(ScheduledClass $class)
{
    $studentCount = count($class->students);
    $start = strtotime($class->start_time);
    $end = strtotime($class->end_time);
?>
    <div class="card">
        <div class="card-content p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <span class="badge badge-tertiary mb-2">
                        <?= htmlspecialchars(date('l', $start)) ?>
                    </span>
                    <h3 class="text-on-surface text-xl tracking-tight">
                        <?= htmlspecialchars($class->gymClass->name) ?>
                    </h3>
                    <p class="text-on-surface-variant text-sm mt-1">
                        <?= date('H:i', $start) ?> - <?= date('H:i', $end) ?>
                    </p>
                </div>
                <div class="text-center">
                    <p class="text-2xl text-primary font-bold"><?= $studentCount ?></p>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wide">Enrolled</p>
                </div>
            </div>
            <?php foreach ($class->students as $student) { ?>
                <div class="list-item-split">
                    <div class="flex items-center gap-4">
                        <span class="material-symbols-outlined text-on-surface-variant text-sm">person</span>
                        <span class="text-sm text-on-surface">
                            <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>
                        </span>
                    </div>
                </div>
            <?php } ?>
            <?php if ($studentCount === 0) { ?>
                <p class="text-sm text-on-surface-variant">No members enrolled.</p>
            <?php } ?>
        </div>
    </div>
<?php
}
