<?php declare(strict_types=1);
require_once(__DIR__ . '/../../components/profile_titles.php');
require_once(__DIR__ . '/../../components/stars.php');

function output_member_reviews(string $title, string $subtitle, array $eligible, array $my_reviews) {
    ouput_profile_title($title, $subtitle); 
?>
    <div class="profile-grid profile-grid-full" style="align-items: flex-start;">
        
        <?php if (!empty($eligible)): ?>
        <section class="card p-6" style="border-left: 4px solid var(--primary);">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold text-on-surface">Leave a Review</h2>
                <span class="material-symbols-outlined text-primary">rate_review</span>
            </div>
            <form method="POST" action="/actions/action_review_class.php">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                <div class="info-grid" style="grid-template-columns: 1fr 1fr;">
                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="gym_class_id">Attended Class</label>
                        <select id="gym_class_id" name="gym_class_id" class="input-base w-full" required>
                            <?php foreach ($eligible as $class): ?>
                            <option value="<?= (int)$class['id'] ?>"><?= htmlspecialchars($class['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="rating">Rating (1-5)</label>
                        <input type="number" id="rating" name="rating" min="1" max="5" class="input-base w-full" required>
                    </div>
                    <div class="flex flex-col gap-2 col-span-2">
                        <label class="form-label" for="comment">Your Feedback</label>
                        <textarea id="comment" name="comment" class="input-base w-full" rows="3" required placeholder="Share your experience..."></textarea>
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button type="submit" class="btn btn-primary btn-md">Submit Review</button>
                </div>
            </form>
        </section>
        <?php endif; ?>

        <section class="card p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold text-on-surface">Your Past Reviews</h2>
                <span class="text-xs uppercase text-muted font-semibold"><?= count($my_reviews) ?> Total</span>
            </div>
            
            <?php if (empty($my_reviews)): ?>
                <div class="text-center p-12 flex flex-col items-center gap-4">
                    <span class="material-symbols-outlined text-muted" style="font-size: 3rem; opacity: 0.5;">rate_review</span>
                    <p class="text-on-surface-variant">You haven't left any reviews yet.</p>
                    <p class="text-sm text-muted">Attend a class and share your thoughts!</p>
                </div>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(18rem, 1fr)); gap: var(--space-6);">
                    <?php foreach ($my_reviews as $review): ?>
                    <article class="bg-surface-container-low rounded p-4 flex flex-col gap-3">
                        <div class="flex justify-between items-center">
                            <strong class="text-base text-on-surface"><?= htmlspecialchars($review->gym_class_name) ?></strong>
                            <?= render_stars((float)$review->rating, 'text-sm') ?>
                        </div>
                        <p class="text-sm text-on-surface-variant leading-relaxed" style="flex: 1;">
                            <?= htmlspecialchars($review->comment) ?>
                        </p>
                        <p class="text-xs text-muted text-right mt-2" style="border-top: 1px solid var(--outline-variant); padding-top: 8px;">
                            <?= date('M d, Y', strtotime($review->created_at)) ?>
                        </p>
                    </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

    </div>
<?php } ?>
