<?php

declare(strict_types=1);

function output_equipment_cards(array $equipments, bool $show_actions = false, array $user_reservations = [], array $currently_in_use_ids = [])
{
    $csrf_token = "";
    if ($show_actions && function_exists('generate_csrf_token')) {
        $csrf_token = generate_csrf_token();
    }

    $color_mapping = [
        'Cardio' => 'badge-tertiary',
        'Back' => 'badge-secondary',
        'Chest' => 'badge-primary-container',
        'Legs' => 'badge-secondary'
    ];

    $now = new DateTime();
    $min_datetime = $now->format('Y-m-d\TH:i');
    $max_datetime = (clone $now)->modify('+7 days')->format('Y-m-d\TH:i');
?>
    <section class="equipment-grid mt-8" id="equipment-container">
        <?php foreach ($equipments as $eq):
            $reservation_data = $user_reservations[$eq->id] ?? null;
            $is_reserved = $reservation_data !== null;
            $is_in_use = in_array($eq->id, $currently_in_use_ids);
            $is_maintenance = $eq->status === 'Maintenance';
            $badge_class = $color_mapping[$eq->category_name] ?? 'badge-primary-container';
        ?>
            <article class="card shadow hover-zoom-img flex flex-col" style="height: 100%; min-height: 24rem;">
                <div class="card-image-tall" style="flex-shrink: 0;">
                    <img src="/<?= htmlspecialchars($eq->image_url) ?>" alt="<?= htmlspecialchars($eq->identifier) ?>" class="card-img" loading="lazy" />
                    <span class="badge <?= $badge_class ?> card-badge"><?= htmlspecialchars($eq->category_name) ?></span>
                    <div class="card-gradient" aria-hidden="true"></div>
                </div>

                <div class="card-content flex flex-col flex-1">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-on-surface mb-1"><?= htmlspecialchars($eq->identifier) ?></h3>
                        </div>
                        <div class="flex flex-col items-end">
                            <?php if ($is_maintenance): ?>
                                <span class="badge bg-error text-background">Maintenance</span>
                            <?php elseif ($is_in_use && $show_actions): ?>
                                <span class="badge" style="background-color: var(--in-use); color: var(--on-in-use);">In Use</span>
                            <?php else: ?>
                                <span class="badge" style="background-color: var(--available); color: var(--on-available);">Available</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($show_actions): ?>
                        <div class="w-full pt-4" style="margin-top: auto; border-top: 1px solid var(--outline-variant);">
                            <?php if ($is_reserved):
                                $start_dt = new DateTime($reservation_data['start_time']);
                                $end_dt = new DateTime($reservation_data['end_time']);
                                $res_day = $start_dt->format('d / m');
                                $res_time = $start_dt->format('H:i') . ' - ' . $end_dt->format('H:i');
                            ?>
                                <div class="flex justify-between items-center mb-4 px-1">
                                    <span class="text-xs font-bold text-on-surface uppercase tracking-wide">Reserved: <?= htmlspecialchars($res_day) ?></span>
                                    <span class="text-sm text-tertiary font-bold"><?= htmlspecialchars($res_time) ?></span>
                                </div>

                                <form method="POST" action="/actions/action_cancel_equipment.php" class="mb-0 w-full">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                    <input type="hidden" name="equipment_id" value="<?= $eq->id ?>">
                                    <button type="submit" class="btn btn-tertiary btn-sm hover-to-danger min-w-action w-full">
                                        <div class="text-swap">
                                            <span class="text-swap-default">Cancel Reservation</span>
                                            <span class="text-swap-hover">Confirm</span>
                                        </div>
                                    </button>
                                </form>
                            <?php else: ?>
                                <form method="POST" action="/actions/action_reserve_equipment.php" class="mb-0 flex flex-col gap-4 w-full">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                    <input type="hidden" name="equipment_id" value="<?= $eq->id ?>">

                                    <div class="flex flex-col gap-2">
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-muted text-sm">schedule</span>
                                            <input type="datetime-local" name="start_time" class="input-base text-xs w-full" required min="<?= $min_datetime ?>" max="<?= $max_datetime ?>" style="padding: 0.5rem;" aria-label="Start Time">
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-muted text-sm">update</span>
                                            <input type="datetime-local" name="end_time" class="input-base text-xs w-full" required style="padding: 0.5rem;" aria-label="End Time">
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-neutral btn-sm min-w-action w-full" <?= $is_maintenance ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : '' ?>>
                                        Reserve
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php }
