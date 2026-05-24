<?php
function output_trainer_overview(User $user, string $mensagem_sucesso)
{
?>
    <header class="flex justify-between items-end mb-8">
        <div>
            <span class="text-xs uppercase text-muted">Visão Geral</span>
            <h1 class="text-xl font-bold text-on-surface">Painel de Controlo</h1>
        </div>

        <div class="widget-highlight">
            <small class="block text-xs uppercase text-muted">Proxima Aula</small>
            <strong class="text-base text-on-surface">AB:CD</strong>
        </div>
    </header>

    <div class="profile-grid">

        <article class="card p-6">
            <h2 class="text-lg font-bold text-on-surface mb-6">Informações Pessoais</h2>

            <?php if (!empty($mensagem_sucesso)): ?>
                <p style="color: #4caf50; font-size: 14px; margin-bottom: 24px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                    <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
                    <?php echo $mensagem_sucesso; ?>
                </p>
            <?php endif; ?>

            <form method="POST" action="../actions/action_edit_profile.php" enctype="multipart/form-data">
                <input type="hidden" name="current_tab" value="overview">
                <div class="info-grid">
                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="first_name">Primeiro Nome</label>
                        <input type="text" id="first_name" name="first_name" value="<?php echo $user->firstName; ?>" class="input-base w-full" required>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="last_name">Apelido</label>
                        <input type="text" id="last_name" name="last_name" value="<?php echo $user->lastName ?? ''; ?>" class="input-base w-full">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo $user->email; ?>" class="input-base w-full" required>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="phone">Número de Telémovel</label>
                        <input type="text" id="phone" name="phone" value="<?php echo $user->phone; ?>" class="input-base w-full">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="foto_perfil">Alterar Foto de Perfil</label>
                        <input type="file" id="foto_perfil" name="foto_perfil" class="input-base w-full" accept="image/*" style="padding: 6px;">
                    </div>
                </div>

                <div class="flex gap-4 justify-end mt-4">
                    <button type="reset" class="btn btn-reset">Remover Tudo</button>
                    <button type="submit" class="btn btn-neutral btn-md">Guardar</button>
                </div>
            </form>
        </article>
    </div>
<?php
}
