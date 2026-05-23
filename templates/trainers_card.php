<?php
function output_trainers_cards(array $trainers_infos)
{
?>
    <div class="classes-grid">
        <?php
        foreach ($trainers_infos as $trainer_info) {
            $trainer_name = $trainer_info["trainer_name"];   
            $trainer_bio = $trainer_info["trainer_bio"];
            output_trainer_card($trainer_name, $trainer_bio);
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

function output_trainer_card(string $trainer_name, string $trainer_bio)
{
    // TODO: get trainer info from DB
    // getPfp from trainer

?>
    <article class="card shadow hover-zoom-img">
        <div class="card-image-wrapper">
            <!-- TODO: add image fetching logic -->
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

            <div class="flex justify-between items-center">
                <p class="flex items-center gap-1 text-sm text-muted mb-0">
                    <?= htmlspecialchars($trainer_bio) ?>
                </p>
            </div>
        </div>
    </article>
<?php
}
