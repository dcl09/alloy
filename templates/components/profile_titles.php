<?php
function ouput_profile_title(string $title, string $subtitle, bool $hasClasses)
{
?>
    <header class="flex justify-between items-end mb-8">
        <div>
            <span class="text-xs uppercase text-muted"><?php htmlspecialchars($title) ?></span>
            <h1 class="text-xl font-bold text-on-surface"> <?php htmlspecialchars($subtitle) ?></h1>
        </div>

        <?php if ($hasClasses) { ?>
            <div class="widget-highlight">
                <small class="block text-xs uppercase text-muted">Proxima Aula</small>
                <strong class="text-base text-on-surface">AB:CD</strong>
            </div>
        <?php } ?>
    </header>
<?php
}
