<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../includes/csrf.php');

function output_member_support_and_disputes(User $user, array $tickets = [])
{
?>
    <header class="flex justify-between items-end mb-8">
        <div>
            <span class="text-xs uppercase text-muted">Personal Area</span>
            <h1 class="text-xl font-bold text-on-surface">Support & Disputes</h1>
        </div>
    </header>

    <?php if (isset($_SESSION['success_message'])): ?>
        <p style="color: var(--success); font-size: 14px; margin-bottom: 32px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
            <?= htmlspecialchars($_SESSION['success_message']);
            unset($_SESSION['success_message']); ?>
        </p>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="error-message flex items-center gap-2 mb-6">
            <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
            <?= htmlspecialchars($_SESSION['error_message']);
            unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>

    <section class="profile-grid" style="align-items: flex-start;">

        <article class="card p-8">
            <h2 class="text-lg font-bold text-on-surface mb-6">Report an Issue</h2>

            <form action="../actions/action_create_dispute.php" method="POST" class="flex flex-col gap-6">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">

                <div class="flex flex-col gap-2">
                    <label class="form-label">Issue Category</label>
                    <select name="category" required class="input-base w-full">
                        <option value="Equipment">Equipment</option>
                        <option value="Class">Class</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="5" required class="input-base w-full" style="resize: none;" placeholder="Please describe the issue in detail..."></textarea>
                </div>

                <div class="flex justify-end mt-2">
                    <button type="submit" class="btn btn-primary btn-md">Submit Report</button>
                </div>
            </form>
        </article>

        <div class="profile-grid-right">
            <h2 class="text-lg font-bold text-on-surface mb-6">Past Reports</h2>

            <?php if (empty($tickets)): ?>
                <div class="card p-8 text-center bg-surface-container-low border border-outline-variant">
                    <p class="text-on-surface opacity-70">You haven't submitted any reports yet.</p>
                </div>
            <?php else: ?>
                <div class="flex flex-col gap-4">
                    <?php foreach ($tickets as $ticket):
                        $badge_class = 'badge-secondary';
                        if ($ticket->status === 'In Analysis') $badge_class = 'badge-tertiary';
                        if ($ticket->status === 'Resolved') $badge_class = 'badge-primary-container';
                    ?>
                        <div class="card p-6 flex flex-col gap-4 bg-surface-container-low" style="border: 1px solid var(--outline-variant);">

                            <div class="flex justify-between items-center">
                                <div class="flex flex-col gap-1">
                                    <strong class="text-base text-on-surface"><?= htmlspecialchars($ticket->type) ?></strong>
                                    <span class="text-xs text-muted"><?= htmlspecialchars($ticket->created_at) ?></span>
                                </div>
                                <span class="badge <?= $badge_class ?>" style="white-space: nowrap; display: inline-flex; align-items: center; justify-content: center; height: 24px; padding: 0 12px; line-height: 1; box-sizing: border-box;">
                                    <?= htmlspecialchars($ticket->status) ?>
                                </span>
                            </div>

                            <p class="text-sm text-on-surface-variant leading-relaxed">
                                <?= htmlspecialchars($ticket->description) ?>
                            </p>

                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </section>
<?php
}
?>