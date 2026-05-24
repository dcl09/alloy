<?php
function render_profile_fields(array $campos, User $user)
{
    foreach ($campos as $campo) {
        $nomeForm = $campo['name'];
        $propObjeto = $campo['property'];

        $valorAtual = ($campo['type'] !== 'file' && $propObjeto) ? $user->$propObjeto : '';
?>

        <div class="flex flex-col gap-2 <?= $campo['type'] === 'textarea' ? 'col-span-full' : '' ?>">
            <label class="form-label" for="<?= $nomeForm ?>"><?= $campo['label'] ?></label>

            <?php if ($campo['type'] === 'textarea'): ?>
                <textarea id="<?= $nomeForm ?>" name="<?= $nomeForm ?>" class="input-base w-full" rows="4" style="resize: none;"><?= htmlspecialchars((string)$valorAtual) ?></textarea>
            <?php elseif ($campo['type'] === 'file'): ?>
                <input type="file" id="<?= $nomeForm ?>" name="<?= $nomeForm ?>" class="input-base w-full" accept="image/*" style="padding: 6px;">
            <?php else: ?>
                <input type="<?= $campo['type'] ?>" id="<?= $nomeForm ?>" name="<?= $nomeForm ?>" value="<?= htmlspecialchars((string)$valorAtual) ?>" class="input-base w-full" <?= $campo['required'] ? 'required' : '' ?>>
            <?php endif; ?>
        </div>

<?php }
}
?>