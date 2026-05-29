<?php
declare(strict_types=1);

require_once(__DIR__ . '/../../../includes/csrf.php');

function output_admin_support_and_disputes(User $user, array $all_tickets = []) {
?>
    <header class="flex justify-between items-end mb-8">
        <div>
            <span class="text-xs uppercase text-muted">Administration</span>
            <h1 class="text-xl font-bold text-on-surface">Support Management</h1>
        </div>
    </header>

    <?php if (isset($_SESSION['mensagem_sucesso'])): ?>
        <p style="color: #4caf50; font-size: 14px; margin-bottom: 24px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
            <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
            <?= htmlspecialchars($_SESSION['mensagem_sucesso']); unset($_SESSION['mensagem_sucesso']); ?>
        </p>
    <?php endif; ?>

    <?php if (isset($_SESSION['mensagem_erro'])): ?>
        <div class="error-message flex items-center gap-2 mb-6">
            <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
            <?= htmlspecialchars($_SESSION['mensagem_erro']); unset($_SESSION['mensagem_erro']); ?>
        </div>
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
                                <form method="POST" action="../actions/action_update_dispute.php" class="flex gap-2">
                                    <input type="hidden" name="ticket_id" value="<?= $ticket->id; ?>">
                                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                                    
                                    <select name="new_status" required style="padding: 4px 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface); font-size: 13px;">
                                        <option value="Open" <?= $ticket->status === 'Open' ? 'selected' : ''; ?>>Open</option>
                                        <option value="In Analysis" <?= $ticket->status === 'In Analysis' ? 'selected' : ''; ?>>In Analysis</option>
                                        <option value="Resolved" <?= $ticket->status === 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                                    </select>
                                    
                                    <button type="submit" class="btn btn-ghost btn-sm">Update</button>
                                </form>
                                
                                <span class="badge <?= $badge_class ?>"><?= htmlspecialchars($ticket->status); ?></span>
                            </div>

                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </article>
    </div>
<?php
}
?>