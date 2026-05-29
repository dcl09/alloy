<?php
declare(strict_types=1);

require_once(__DIR__ . '/../../../includes/csrf.php');

function output_member_support_and_disputes(User $user, array $tickets = []) { 
?>
    <header class="flex justify-between items-end mb-8">
        <div>
            <span class="text-xs uppercase text-muted">Personal Area</span>
            <h1 class="text-xl font-bold text-on-surface">Support & Disputes</h1>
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

    <section class="profile-grid">
        
        <article class="card p-6">
            <h2 class="text-lg font-bold text-on-surface mb-6">Report an Issue</h2>
            
            <form action="../actions/action_create_dispute.php" method="POST" class="flex flex-col gap-4">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-semibold text-on-surface">Issue Category</label>
                    <select name="category" required class="input-base" style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface);">
                        <option value="Equipment">Equipment</option>
                        <option value="Class">Class</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-semibold text-on-surface">Description</label>
                    <textarea name="description" rows="5" required class="input-base" style="padding: 8px; border-radius: 6px; border: 1px solid var(--outline); background: var(--surface); color: var(--on-surface); resize: none;"></textarea>
                </div>

                <div class="flex justify-end mt-4">
                    <button type="submit" class="btn btn-primary btn-md">Submit Report</button>
                </div>
            </form>
        </article>

        <div class="profile-grid-right">
            <h2 class="text-lg font-bold text-on-surface mb-6">Past Reports</h2>
            
            <?php if (empty($tickets)): ?>
                <p class="text-on-surface opacity-70 italic">You haven't submitted any reports yet.</p>
            <?php else: ?>
                <div class="flex flex-col gap-3">
                    <?php foreach ($tickets as $ticket): ?>
                        <div class="list-item-split card p-4">
                            <div class="flex flex-col gap-1">
                                <strong class="text-base text-on-surface"><?= htmlspecialchars($ticket->type) ?></strong>
                                <span class="text-xs text-muted"><?= htmlspecialchars($ticket->created_at) ?></span>
                                <p class="text-sm text-on-surface mt-2"><?= htmlspecialchars($ticket->description) ?></p>
                            </div>
                            
                            <div class="flex items-center">
                                <?php 
                                    $badge_class = 'badge-secondary';
                                    if ($ticket->status === 'In Analysis') $badge_class = 'badge-tertiary';
                                    if ($ticket->status === 'Resolved') $badge_class = 'badge-success';
                                ?>
                                <span class="badge <?= $badge_class ?>">
                                    <?= htmlspecialchars($ticket->status) ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </section>
<?php 
} 
?>