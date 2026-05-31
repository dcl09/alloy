<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../includes/csrf.php');

function output_admin_support_and_disputes(User $user, array $all_tickets = [])
{
?>
    <header class="flex justify-between items-end mb-8">
        <div>
            <span class="text-xs uppercase text-muted">Administration</span>
            <h1 class="text-xl font-bold text-on-surface">Support Management</h1>
        </div>
    </header>

    <?php if (isset($_SESSION['success_message'])): ?>
        <p style="color: #4caf50; font-size: 14px; margin-bottom: 24px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
            <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
            <?= htmlspecialchars($_SESSION['success_message']);
            unset($_SESSION['success_message']); ?>
        </p>
    <?php endif; ?>

    <div class="profile-grid profile-grid-full">
        <article class="card p-6">
            <h2 class="text-lg font-bold text-on-surface mb-6">Registered Tickets</h2>

            <div class="flex flex-col">
                <?php if (empty($all_tickets)): ?>
                    <p class="text-on-surface opacity-70 italic">No tickets found.</p>
                <?php else: ?>
                    <?php foreach ($all_tickets as $ticket):
                        $badge_class = 'badge-secondary';
                        if ($ticket->status === 'In Analysis') $badge_class = 'badge-tertiary';
                        if ($ticket->status === 'Resolved') $badge_class = 'badge-success';

                        if ($ticket->status === 'Resolved') continue;
                    ?>
                        <div class="list-item-split items-center">
                            <div class="flex flex-col gap-1">
                                <strong class="text-base text-on-surface">
                                    <?= htmlspecialchars($ticket->user_fullname); ?>
                                    <span class="text-xs text-muted">(ID: <?= $ticket->id; ?>)</span>
                                </strong>
                                <span class="text-sm text-primary font-semibold"><?= htmlspecialchars($ticket->type); ?></span>
                                <span class="text-xs text-muted"><?= htmlspecialchars($ticket->created_at); ?></span>
                            </div>

                            <div class="flex-1 px-8">
                                <p class="text-sm text-on-surface italic">"<?= htmlspecialchars($ticket->description); ?>"</p>
                            </div>

                            <div class="flex gap-4 items-center">
                                <form method="POST" action="../actions/action_update_dispute.php" class="flex gap-2 dispute-form">
                                    <input type="hidden" name="ticket_id" value="<?= $ticket->id; ?>">
                                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">

                                    <select name="new_status" required style="padding: 4px 8px; border-radius: 6px; border: 1px solid var(--outline-variant); background: var(--surface-container-high); color: var(--on-surface); font-size: 13px;">
                                        <option value="Open" <?= $ticket->status === 'Open' ? 'selected' : ''; ?>>Open</option>
                                        <option value="In Analysis" <?= $ticket->status === 'In Analysis' ? 'selected' : ''; ?>>In Analysis</option>
                                        <option value="Resolved">Resolved</option>
                                    </select>
                                    <button type="submit" class="btn btn-ghost btn-sm">Update</button>
                                </form>

                                <span class="badge <?= $badge_class ?> ticket-badge"><?= htmlspecialchars($ticket->status); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </article>
    </div>

    <script>
        document.addEventListener("submit", async (e) => {
            if (e.target.matches('.dispute-form')) {
                e.preventDefault();
                const form = e.target;
                const select = form.querySelector('select[name="new_status"]');
                const newStatus = select.value;
                const row = form.closest('.list-item-split');
                const btn = form.querySelector('button');

                btn.disabled = true;
                btn.style.opacity = '0.5';

                try {
                    const formData = new FormData(form);
                    formData.append('ajax', '1');

                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData
                    });
                    if (!response.ok) throw new Error("Request failed");

                    if (newStatus === 'Resolved') {
                        row.classList.add('item-exit-active');
                        setTimeout(() => row.remove(), 300);
                    } else {
                        const badge = row.querySelector('.ticket-badge');
                        badge.textContent = newStatus;
                        badge.className = newStatus === 'In Analysis' ? 'badge badge-tertiary ticket-badge' : 'badge badge-secondary ticket-badge';
                        btn.disabled = false;
                        btn.style.opacity = '1';
                    }
                } catch (error) {
                    console.error(error);
                    btn.disabled = false;
                    btn.style.opacity = '1';
                }
            }
        });
    </script>
<?php
}
?>