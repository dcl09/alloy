<?php
function output_trainers_cards(array $trainers_infos)
{
?>
    <div class="classes-grid">
        <?php
        foreach ($trainers_infos as $trainer_info) {
            $trainer_name = $trainer_info["trainer_name"];   
            $trainer_bio = $trainer_info["trainer_bio"];
            $upcoming = $trainer_info["upcoming_classes"] ?? [];
            output_trainer_card($trainer_name, $trainer_bio, $upcoming);
        }
        ?>

        <div class="card-ad shadow">
            <h2 class="card-ad-title">Need Personalized Support?</h2>
            <p class="card-ad-desc">
                Our Personal Trainers help you reach your goals faster.
            </p>
            <button class="btn btn-inverted btn-md" type="button">
                Learn More
            </button>
        </div>
    </div>
    </main>
<?php
}

function output_trainer_card(string $trainer_name, string $trainer_bio, array $upcoming_classes)
{
?>
    <article class="card shadow hover-zoom-img">
        <div class="card-image-wrapper">
            <img src="/img/profile/foto_de_perfil.png" alt="profile-picture"class="card-img" loading="lazy" />
            <div class="card-gradient" aria-hidden="true"></div>
        </div>
        <div class="card-content">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-lg font-bold text-on-surface mb-1">
                        <?= htmlspecialchars($trainer_name) ?>
                    </h3>
                </div>
            </div>

            <p class="text-sm text-muted mb-4 line-clamp-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                <?= htmlspecialchars($trainer_bio) ?>
            </p>

            <?php if (!empty($upcoming_classes)): ?>
                <div class="mt-auto border-t border-outline-variant pt-4">
                    <h4 class="text-xs font-bold text-on-surface uppercase tracking-wide mb-2">Upcoming Classes</h4>
                    <div class="flex flex-col gap-2">
                        <?php foreach ($upcoming_classes as $class): 
                            $start = strtotime($class->start_time);
                            $day = date('D', $start);
                            $time = date('H:i', $start);
                            $name = $class->gymClass->name;
                        ?>
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-on-surface-variant"><?= htmlspecialchars($name) ?></span>
                                <span class="font-bold text-primary"><?= $day ?> <?= $time ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </article>
<?php
}
?>