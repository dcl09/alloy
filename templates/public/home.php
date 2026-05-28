<?php

// TODO: check if we should pass free promo date as string and
// add logic to convert date to string (if needed)
function output_hero(string $promoDate)
{
?>
    <!-- Hero Section -->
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

        <button class="btn-floating" aria-label="Chat with us">
            <span
                class="material-symbols-outlined"
                aria-hidden="true"
                style="font-variation-settings: &quot;FILL&quot; 1">chat_bubble</span>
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

function output_testimonials($db)
{
    require_once(__DIR__ . '/../components/stars.php');
    require_once(__DIR__ . '/../../database/review.class.php');

    $aggregates = Review::getAggregatedRatings($db);
    $reviews = Review::getRecentReviews($db, 8);
?>
    <section class="testimonials-section container">
        <h2 class="text-title-lg mb-4 text-on-surface">What Our Members Say</h2>
        <p class="text-on-surface-variant mb-12 max-w-xl">Trust in the process.</p>

        <?php if (!empty($aggregates)): ?>
            <div class="aggregate-grid mb-12">
                <?php foreach ($aggregates as $agg):
                    $img = $agg['image_url'] ?? '/img/classes/default.jpeg';
                ?>
                    <article class="card shadow hover-shade" style="padding: var(--space-4); display: flex; align-items: center; gap: var(--space-4);">
                        <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($agg['name']) ?>" class="rounded" style="width: 48px; height: 48px; object-fit: cover;">
                        <div class="flex flex-col" style="flex: 1; min-width: 0;">
                            <h3 class="text-sm font-bold text-on-surface tracking-tight"><?= htmlspecialchars($agg['name']) ?></h3>
                            <div class="flex items-center gap-2">
                                <?= render_stars((float)$agg['avg_rating'], 'text-xs') ?>
                                <span class="text-xs font-bold text-tertiary"><?= number_format((float)$agg['avg_rating'], 2) ?></span>
                                <span class="text-xs text-muted">(<?= (int)$agg['review_count'] ?>)</span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($reviews)): ?>
            <div class="reviews-grid-dense">
                <?php foreach ($reviews as $review): ?>
                    <article class="card p-6 flex flex-col gap-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="badge badge-primary-container mb-2"><?= htmlspecialchars($review->gym_class_name) ?></span>
                                <?= render_stars((float)$review->rating, 'text-sm') ?>
                            </div>
                            <span class="material-symbols-outlined text-primary-container" style="font-size: 2rem; opacity: 0.2;" aria-hidden="true">format_quote</span>
                        </div>
                        <p class="text-sm text-on-surface-variant leading-relaxed" style="flex: 1;">
                            "<?= htmlspecialchars($review->comment) ?>"
                        </p>
                        <div class="flex items-center gap-3 pt-2" style="border-top: 1px solid var(--outline-variant);">
                            <div class="w-8 h-8 rounded-full bg-surface-high flex items-center justify-center">
                                <span class="material-symbols-outlined text-muted" style="font-size: 16px;">person</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-on-surface"><?= htmlspecialchars($review->user_name) ?></p>
                                <p class="text-xs text-muted"><?= date('M Y', strtotime($review->created_at)) ?></p>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php
}
// TODO: fetch images from DB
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

// TODO: fetch promos from DB
function output_promo()
{
    /* might need to restructure the website's styling to accommodate for dynamic promotions */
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
                <button class="btn btn-primary btn-lg hover-lift">Start Now</button>
            </div>
        </div>
    </section>
<?php
}

function output_services()
{
?>
    <section class="services-section container" style="margin-bottom: 96px">
        <div class="services-grid">
            <article class="service-card">
                <img
                    src="img/home/personal_trainer.jpeg"
                    alt="Personal trainer assisting client"
                    class="service-bg" />
                <div class="service-overlay"></div>
                <div class="service-content">
                    <h3 class="service-title">Personal Training</h3>
                    <p class="service-desc">
                        Reach your goals faster with exclusive plans.
                    </p>
                    <span
                        class="material-symbols-outlined service-link"
                        aria-hidden="true">arrow_forward</span>
                </div>
            </article>

            <article class="service-card">
                <img
                    src="img/home/nutrition.jpeg"
                    alt="Healthy fresh salad and supplements"
                    class="service-bg" />
                <div class="service-overlay"></div>
                <div class="service-content">
                    <h3 class="service-title">Nutrition</h3>
                    <p class="service-desc">
                        The perfect balance between what you eat and how you train.
                    </p>
                    <span
                        class="material-symbols-outlined service-link"
                        aria-hidden="true">arrow_forward</span>
                </div>
            </article>
        </div>
    </section>
<?php
}
