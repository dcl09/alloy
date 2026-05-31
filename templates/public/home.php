<?php

function output_hero(string $promoDate)
{
?>
    <section class="hero-section">
        <div class="hero-bg">
            <img
                src="img/home/pool.jpeg"
                alt="Luxury indoor swimming pool"
                class="hero-img" />
            <div class="hero-overlay"></div>
        </div>

        <div class="hero-content container">
            <h1 class="text-display-lg">
                TRAIN FOR FREE<br />
                <span class="text-primary italic">UNTIL <?php echo $promoDate; ?></span>
            </h1>
            <div class="hero-actions">
                <button class="btn btn-primary btn-lg shadow hover-lift">Free Schedule</button>
                <button class="btn btn-ghost btn-lg">Enrollment Offer</button>
            </div>
        </div>

        <button class="btn-floating" aria-label="Join Now" onclick="window.location.href='/register.php'">
            <span
                class="material-symbols-outlined"
                aria-hidden="true"
                style="font-variation-settings: 'FILL' 1">chat_bubble</span>
            Want to join?
        </button>
    </section>
<?php
}

function output_features()
{
?>
    <section class="features-section container">
        <div class="features-grid">
            <div class="card p-10 bg-surface-low rounded hover-shade">
                <span
                    class="material-symbols-outlined text-tertiary"
                    style="font-size: 2.5rem; margin-bottom: var(--space-6);"
                    aria-hidden="true">fitness_center</span>
                <h3 class="text-xl font-bold text-on-surface mb-4">Diverse Offering</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    More than 50 different modalities designed for all performance
                    levels.
                </p>
            </div>
            <div class="card p-10 bg-surface-low rounded hover-shade">
                <span
                    class="material-symbols-outlined text-tertiary"
                    style="font-size: 2.5rem; margin-bottom: var(--space-6);"
                    aria-hidden="true">precision_manufacturing</span>
                <h3 class="text-xl font-bold text-on-surface mb-4">Top Equipment</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Cutting-edge technology in cardio and strength training to
                    maximize every movement.
                </p>
            </div>
            <div class="card p-10 bg-surface-low rounded hover-shade">
                <span
                    class="material-symbols-outlined text-tertiary"
                    style="font-size: 2.5rem; margin-bottom: var(--space-6);"
                    aria-hidden="true">child_care</span>
                <h3 class="text-xl font-bold text-on-surface mb-4">Kids</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Dedicated spaces and activities for the little ones to grow up
                    healthy.
                </p>
            </div>
            <div class="card p-10 bg-surface-low rounded hover-shade">
                <span
                    class="material-symbols-outlined text-tertiary"
                    style="font-size: 2.5rem; margin-bottom: var(--space-6);"
                    aria-hidden="true">location_on</span>
                <h3 class="text-xl font-bold text-on-surface mb-4">Over 30 Gyms</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    A premium national network always close to where life happens.
                </p>
            </div>
            <div class="card p-10 bg-surface-low rounded hover-shade">
                <span
                    class="material-symbols-outlined text-tertiary"
                    style="font-size: 2.5rem; margin-bottom: var(--space-6);"
                    aria-hidden="true">pool</span>
                <h3 class="text-xl font-bold text-on-surface mb-4">Swimming Pool</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Swimming and relaxation in water treated to the highest standards.
                </p>
            </div>
            <div class="card p-10 bg-surface-low rounded hover-shade">
                <span
                    class="material-symbols-outlined text-tertiary"
                    style="font-size: 2.5rem; margin-bottom: var(--space-6);"
                    aria-hidden="true">restaurant</span>
                <h3 class="text-xl font-bold text-on-surface mb-4">Nutrition</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Personalized guidance to align your plate with your goals.
                </p>
            </div>
        </div>
    </section>
<?php
}

function output_inspo()
{
?>
    <section class="inspo-section">
        <div class="container inspo-wrapper">
            <span class="text-label text-tertiary mb-6 text-center block">The ALLOY Experience</span>
            <h2 class="text-title-lg mb-12 text-center max-w-xl mx-auto text-on-surface">
                Trust in every repetition, excellence in every service.
            </h2>
            <div class="inspo-player shadow">
                <img
                    src="img/home/gym_indoor.jpeg"
                    alt="Gym interior overview"
                    class="inspo-thumbnail" />
            </div>
        </div>
    </section>
<?php
}

function output_testimonials(PDO $db)
{
    require_once(__DIR__ . '/../components/stars.php');
    require_once(__DIR__ . '/../../database/review.class.php');

    $reviews = Review::getRecentReviews($db, 8);
?>
    <section class="testimonials-section container">
        <h2 class="text-title-lg mb-4 text-on-surface">What Our Members Say</h2>
        <p class="text-on-surface-variant mb-12 max-w-xl">Real feedback from our community.</p>

        <?php if (!empty($reviews)): ?>
            <div class="reviews-grid-dense">
                <?php foreach ($reviews as $review): ?>
                    <article class="card p-8 flex flex-col gap-6 bg-surface-container-low" style="border: 1px solid var(--outline-variant);">
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold text-primary tracking-wide uppercase"><?= htmlspecialchars($review->gym_class_name) ?></span>
                            <?= render_stars((float)$review->rating, 'text-sm') ?>
                        </div>

                        <p class="text-base text-on-surface leading-relaxed italic flex-1">
                            "<?= htmlspecialchars($review->comment) ?>"
                        </p>

                        <div class="pt-4 mt-2" style="border-top: 1px solid var(--outline-variant);">
                            <strong class="block text-sm text-on-surface"><?= htmlspecialchars($review->user_name) ?></strong>
                            <span class="block text-xs text-muted mt-1"><?= date('F Y', strtotime($review->created_at)) ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center p-12 bg-surface-container-low rounded border border-outline-variant">
                <p class="text-on-surface-variant">Be the first to share your experience.</p>
            </div>
        <?php endif; ?>
    </section>
<?php
}

function output_gallery()
{
?>
    <section class="gallery-section">
        <div class="container">
            <div class="gallery-header">
                <h2 class="text-title-lg mb-12 text-on-surface">Performance Spaces</h2>
                <button class="btn btn-ghost btn-sm">View All</button>
            </div>
            <div class="gallery-grid">
                <img
                    src="img/home/weights.jpeg"
                    alt="Weight training area"
                    class="gallery-img gallery-img--1" />
                <img
                    src="img/home/pilates.jpeg"
                    alt="Modern pilates studio"
                    class="gallery-img gallery-img--2" />
                <img
                    src="img/home/cardio.jpeg"
                    alt="Professional cardio zone"
                    class="gallery-img gallery-img--3" />
                <img
                    src="img/home/locker.jpeg"
                    alt="Minimal locker room"
                    class="gallery-img gallery-img--4" />
            </div>
        </div>
    </section>
<?php
}

function output_promo()
{
?>
    <section class="promo-section container">
        <div class="promo-card">
            <div class="promo-overlay"></div>
            <img
                src="img/home/group_training.jpeg"
                alt="Three people exercising"
                class="promo-bg" />
            <div class="promo-content">
                <h2 class="text-display-lg text-on-surface mb-6">1 FREE DAY</h2>
                <p class="text-lg text-on-surface mb-8">
                    Experience the most complete gym in Portugal with no commitment.
                </p>
                <button class="btn btn-primary btn-lg hover-lift" onclick="window.location.href='/register.php'">Start Now</button>
            </div>
        </div>
    </section>
<?php
}
?>