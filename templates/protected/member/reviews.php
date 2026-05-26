<?php declare(strict_types=1);
require_once(__DIR__ . '/../../components/profile_titles.php');

function output_member_reviews(string $title, string $subtitle, array $eligible, array $my_reviews) {
    ouput_profile_title($title, $subtitle);
    
    if (!empty($eligible)) {
?>
        <article class="card p-6 mb-8">
            <h2 class="text-lg font-bold text-on-surface mb-6">Leave a Review</h2>
            <form method="POST" action="/actions/action_review_class.php">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                <div class="info-grid">
                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="gym_class_id">Class</label>
                        <select id="gym_class_id" name="gym_class_id" class="input-base w-full" required>
                            <?php foreach ($eligible as $class) { ?>
                                <option value="<?= (int)$class['id'] ?>"><?= htmlspecialchars($class['name']) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="form-label" for="rating">Rating (1-5)</label>
                        <input type="number" id="rating" name="rating" min="1" max="5" class="input-base w-full" required>
                    </div>
                    <div class="flex flex-col gap-2 col-span-2">
                        <label class="form-label" for="comment">Comment</label>
                        <textarea id="comment" name="comment" class="input-base w-full" rows="3" required></textarea>
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button type="submit" class="btn btn-neutral btn-md">Submit Review</button>
                </div>
            </form>
        </article>
<?php
    }

    if (!empty($my_reviews)) {
?>
        <article class="card p-6">
            <h2 class="text-lg font-bold text-on-surface mb-6">Your Past Reviews</h2>
            <?php foreach ($my_reviews as $review) { ?>
                <div class="list-item-split items-center">
                    <div class="flex flex-col gap-1">
                        <strong class="text-base text-on-surface"><?= htmlspecialchars($review->gym_class_name) ?></strong>
                        <div class="flex gap-1">
                            <?php for ($i = 0; $i < 5; $i++) { ?>
                                <span class="material-symbols-outlined text-sm <?= $i < $review->rating ? 'text-tertiary' : 'text-muted' ?>" style="font-variation-settings: 'FILL' 1">star</span>
                            <?php } ?>
                        </div>
                        <p class="text-sm text-on-surface-variant"><?= htmlspecialchars($review->comment) ?></p>
                    </div>
                    <span class="text-xs text-muted"><?= date('M d, Y', strtotime($review->created_at)) ?></span>
                </div>
            <?php } ?>
        </article>
<?php
    } else {
        echo '<p class="text-on-surface-variant">You have not left any reviews yet.</p>';
    }
}
