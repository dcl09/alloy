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
        <form id="trainer-filter-form" method="GET">
            <input type="hidden" name="tab" value="my_students">
            
            <div class="filter-grid" style="grid-template-columns: repeat(auto-fit, minmax(16rem, 1fr));">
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
            </div>
        </form>
    </section>
<?php
    echo '<div id="roster-grid-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(20rem, 1fr)); gap: var(--space-8);">';
    
    output_roster_class_cards($classes);
    
    echo '</div>';
}

function output_roster_class_cards(array $classes)
{
    foreach ($classes as $class) {
        output_roster_class_card($class);
    }
}

function output_roster_class_card(ScheduledClass $class)
{
    $studentCount = count($class->students);
    $start = strtotime($class->start_time);
    $end = strtotime($class->end_time);
    $dateDisplay = date('F jS Y', $start); 
?>
    <div class="card">
        <div class="card-content p-6 flex flex-col gap-4">
            <div>
                <div class="text-xs text-muted uppercase tracking-wider mb-2">
                    <?= htmlspecialchars($dateDisplay) ?>
                </div>

                <span class="badge badge-tertiary mb-1 inline-block">
                    <?= htmlspecialchars(date('l', $start)) ?>
                </span>
                
                <h3 class="text-on-surface text-xl tracking-tight font-bold">
                    <?= htmlspecialchars($class->gymClass->name) ?>
                </h3>
                
                <p class="text-on-surface-variant text-sm mt-1">
                    <?= date('H:i', $start) ?> - <?= date('H:i', $end) ?>
                </p>
            </div>

            <div class="border-t border-outline-variant pt-4">
                <div class="flex justify-between items-center mb-3">
                    <p class="text-2xl text-primary font-bold"><?= $studentCount ?></p>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wide">Enrolled</p>
                </div>
            </div>

            <div class="flex flex-col gap-2 mt-2">
                <?php foreach ($class->students as $student) { ?>
                    <div class="list-item-split py-1">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-on-surface-variant text-sm">person</span>
                            <span class="text-sm text-on-surface">
                                <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>
                            </span>
                        </div>
                    </div>
                <?php } ?>
                
                <?php if ($studentCount === 0) { ?>
                    <p class="text-sm text-on-surface-variant italic">No members enrolled.</p>
                <?php } ?>
            </div>
        </div>
    </div>
<?php
}
?>