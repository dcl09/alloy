<?php
function output_profile_title(string $title, string $subtitle, bool $overviewAndHasClasses = false, string $nextClassTime = "--:--")
{
?>
    <header class="flex justify-between items-end mb-8">
        <div>
            <span class="text-xs uppercase text-muted"><?= htmlspecialchars($title) ?></span>
            <h1 class="text-xl font-bold text-on-surface"> <?= htmlspecialchars($subtitle) ?></h1>
        </div>

        <?php if ($overviewAndHasClasses) { ?>
            <div class="widget-highlight">
                <small class="block text-xs uppercase text-muted">Next Class</small>
                <strong class="text-base text-on-surface"><?= htmlspecialchars($nextClassTime) ?></strong>
            </div>
        <?php } ?>
    </header>
<?php
}