<?php
function output_admin_users(array $all_users, string $mensagem_sucesso = "", string $mensagem_erro = "")
{
?>
    <header class="flex justify-between items-end mb-8">
        <div>
            <span class="text-xs uppercase text-muted">Administração</span>
            <h1 class="text-xl font-bold text-on-surface">Gestão de Utilizadores</h1>
        </div>
        <button type="button" class="btn btn-primary btn-md">Criar Conta</button>
    </header>

    <?php if (!empty($mensagem_sucesso)): ?>
        <p style="color: #4caf50; font-size: 14px; margin-bottom: 24px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
            <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
            <?= htmlspecialchars($mensagem_sucesso); ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($mensagem_erro)): ?>
        <div class="error-message flex items-center gap-2 mb-6">
            <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
            <?= htmlspecialchars($mensagem_erro); ?>
        </div>
    <?php endif; ?>

    <div class="profile-grid profile-grid-full">
        <article class="card p-6">
            <h2 class="text-lg font-bold text-on-surface mb-6">Contas Registadas</h2>

            <div class="flex flex-col">
                <?php foreach ($all_users as $u): 
                    $badge_role = 'badge-secondary';
                    if ($u->role === 'Admin') $badge_role = 'badge-primary';
                    if ($u->role === 'Trainer') $badge_role = 'badge-tertiary';
                ?>
                    <div class="list-item-split items-center">
                        
                        <div class="flex flex-col gap-1">
                            <strong class="text-base text-on-surface">
                                <?= htmlspecialchars($u->getFullName()); ?>
                                <span class="text-xs text-muted">(<?= htmlspecialchars($u->username); ?>)</span>
                            </strong>
                            <span class="text-sm text-muted"><?= htmlspecialchars($u->email); ?></span>
                        </div>

                        <div class="flex items-center gap-4">
                            <span class="badge <?= $badge_role ?>"><?= htmlspecialchars($u->role); ?></span>
                            
                            <?php if ($u->is_active === 1): ?>
                                <span class="text-xs text-success font-semibold uppercase tracking-wide">Ativo</span>
                            <?php else: ?>
                                <span class="text-xs text-error font-semibold uppercase tracking-wide">Inativo</span>
                            <?php endif; ?>
                        </div>

                        <div class="flex gap-2">
                            <button type="button" class="btn btn-ghost btn-sm">Editar</button>

                            <form method="POST" action="../actions/action_admin_toggle_activate.php">
                                <input type="hidden" name="user_id" value="<?= $u->id; ?>">
                                <input type="hidden" name="current_status" value="<?= $u->is_active; ?>">

                                <?php if ($u->is_active === 1): ?>
                                    <button type="submit" class="btn btn-danger btn-sm">Desativar</button>
                                <?php else: ?>
                                    <button type="submit" class="submit btn btn-neutral btn-sm">Ativar</button>
                                <?php endif; ?>
                            </form>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>

        </article>
    </div>
<?php
}
?>