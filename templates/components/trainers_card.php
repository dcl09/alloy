<?php

function output_trainers_cards(array $trainers)
{
?>
    <div class="classes-grid">
        <?php
        foreach ($trainers as $trainer) {
            output_trainer_card($trainer);
        }
        ?>
    </div>
    </main>
<?php
}

function output_trainer_card(User $trainer)
{
    $badges_html = '';
    if (!empty($trainer->specializations)) {
        $specs = array_map('trim', explode(',', $trainer->specializations));
        
        $badges_html = '<div class="flex flex-wrap gap-2 mb-4">';
        foreach ($specs as $spec) {
            $badges_html .= '<span class="badge badge-tertiary text-xs font-semibold tracking-wide">' . htmlspecialchars($spec) . '</span>';
        }
        $badges_html .= '</div>';
    }

    $image_src = !empty($trainer->profile_image_url) 
        ? '/' . ltrim($trainer->profile_image_url, '/') 
        : '/img/profile/foto_de_perfil.png';
?>
    <article class="card shadow hover-zoom-img flex flex-col h-full">
        <div class="card-image-wrapper" style="height: 16rem;"> 
            <img src="<?= htmlspecialchars($image_src) ?>" alt="<?= htmlspecialchars($trainer->getFullName()) ?>" class="card-img" loading="lazy" style="object-position: top;" />
        </div>

        <div class="card-content flex flex-col flex-1">
            <h3 class="text-xl font-bold text-on-surface mb-1 font-headline">
                <?= htmlspecialchars($trainer->getFullName()) ?>
            </h3>
            
            <div class="w-8 h-0.5 bg-primary-container mb-4"></div> 

            <?= $badges_html ?>

            <p class="text-sm text-muted leading-relaxed line-clamp-3 flex-1" 
               style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                <?= htmlspecialchars($trainer->bio ?? 'Certified professional trainer dedicated to helping you achieve your fitness goals.') ?>
            </p>
        </div>
    </article>
<?php
}
?>