<?php declare(strict_types=1);

function render_stars(float $rating, string $size_class = 'text-sm'): string {
    $full_stars = floor($rating);
    $decimal = $rating - $full_stars;

    $has_half = $decimal >= 0.50;

    $html = '<div class="flex items-center" style="gap: 2px;">';
    
    for ($i = 0; $i < $full_stars; $i++) {
        $html .= '<span class="material-symbols-outlined ' . $size_class . ' text-tertiary" style="font-variation-settings: \'FILL\' 1">star</span>';
    }
    
    if ($has_half) {
        $html .= '<span class="material-symbols-outlined ' . $size_class . ' text-tertiary" style="font-variation-settings: \'FILL\' 1">star_half</span>';
        $full_stars++; // count the half slot for empty loop
    }
    
    for ($i = $full_stars; $i < 5; $i++) {
        $html .= '<span class="material-symbols-outlined ' . $size_class . ' text-muted" style="font-variation-settings: \'FILL\' 0">star</span>';
    }
    
    $html .= '</div>';
    return $html;
}
