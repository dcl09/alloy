<?php

declare(strict_types=1);
require_once(__DIR__ . '/../../components/profile_titles.php');
require_once(__DIR__ . '/../../components/stars.php');

function output_member_reviews(string $title, string $subtitle, array $eligible, array $my_reviews, string $successMessage, string $errorMessage, ?int $edit_id)
{
    output_profile_title($title, $subtitle);
?>

    <?php if (!empty($successMessage)): ?>
        <div class="flex items-center gap-2 mb-8 p-4 rounded" style="color: var(--success); background: rgba(76, 175, 80, 0.08); border-left: 4px solid var(--success); font-size: 0.875rem; font-weight: 600;">
            <span class="material-symbols-outlined" style="font-size: 20px;">check_circle</span>
            <?= htmlspecialchars($successMessage) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errorMessage)): ?>
        <div class="error-message flex items-center gap-2 mb-8">
            <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
            <?= htmlspecialchars($errorMessage) ?>
        </div>
    <?php endif; ?>

    <div class="profile-grid" style="align-items: flex-start;">
        <?php if (!empty($eligible)): ?>
            <article class="card p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-lg font-bold text-on-surface">Leave a Review</h2>
                    <span class="material-symbols-outlined text-primary" style="font-size: 1.5rem;">rate_review</span>
                </div>
                <form method="POST" action="/actions/action_review_class.php">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                    <div class="info-grid">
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
                            <input type="number" id="rating" name="rating" min="1" max="5" class="input-base w-full" required placeholder="1 - 5">
                        </div>
                        <div class="flex flex-col gap-2 col-span-2">
                            <label class="form-label" for="comment">Your Feedback</label>
                            <textarea id="comment" name="comment" class="input-base w-full" rows="4" required placeholder="Share your experience..."></textarea>
                        </div>
                    </div>
                    <div class="flex justify-end mt-6">
                        <button type="submit" class="btn btn-neutral btn-md">Submit Review</button>
                    </div>
                </form>
            </article>
        <?php else: ?>
            <article class="card p-6">
                <h2 class="text-lg font-bold text-on-surface mb-2">No Classes to Review</h2>
                <p class="text-sm text-on-surface-variant">Attend a scheduled class to unlock the review form.</p>
            </article>
        <?php endif; ?>

        <div class="profile-grid-right">
            <div class="card-bordered-center">
                <span class="material-symbols-outlined text-tertiary mb-4" style="font-size: 2.5rem;">forum</span>
                <small class="text-sm font-semibold text-on-surface">Your voice matters</small>
                <p class="text-xs text-muted mt-2">Feedback helps trainers improve and guides other members in choosing the right classes.</p>
            </div>
            <div class="card-bordered-center">
                <span class="text-2xl font-bold text-primary"><?= count($my_reviews) ?></span>
                <small class="text-xs uppercase text-muted font-semibold tracking-wide">Reviews Submitted</small>
            </div>
        </div>

        <article class="card p-6 profile-grid-full">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-lg font-bold text-on-surface">Your Past Reviews</h2>
                <?php if (!empty($my_reviews)): ?>
                    <span class="badge badge-primary"><?= count($my_reviews) ?> Total</span>
                <?php endif; ?>
            </div>

            <?php if (empty($my_reviews)): ?>
                <div class="text-center p-12 flex flex-col items-center gap-4">
                    <span class="material-symbols-outlined text-muted" style="font-size: 3rem; opacity: 0.3;">rate_review</span>
                    <p class="text-on-surface-variant">You haven't left any reviews yet.</p>
                    <p class="text-sm text-muted">Attend a class and share your thoughts!</p>
                </div>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(24rem, 1fr)); gap: var(--space-8);">
                    <?php foreach ($my_reviews as $review): ?>
                        <?php if ($edit_id !== null && $edit_id === $review->id): ?>
                            <!-- EDIT MODE -->
                            <article class="card p-6 flex flex-col gap-4" style="border: 1px solid var(--primary-container);">
                                <div class="flex justify-between items-center mb-2">
                                    <div>
                                        <span class="badge badge-tertiary mb-2">Editing</span>
                                        <h3 class="text-lg font-bold text-on-ssurface"><?= htmlspecialchars($review->gym_class_name) ?></h3>
                                    </div>
                                    <a href="?tab=reviews" class="btn btn-ghost btn-md">Cancel</a>
                                </div>
                                <form method="POST" action="/actions/action_edit_review.php">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                                    <input type="hidden" name="review_id" value="<?= (int)$review->id ?>">
                                    <div class="info-grid" style="margin-bottom: 0;">
                                        <div class="flex flex-col gap-2">
                                            <label class="form-label" for="edit-rating-<?= (int)$review->id ?>">Rating (1-5)</label>
                                            <input type="number" id="edit-rating-<?= (int)$review->id ?>" name="rating" min="1" max="5" value="<?= (int)$review->rating ?>" class="input-base w-full" required>
                                        </div>
                                        <div class="flex flex-col gap-2">
                                            <label class="form-label" for="edit-comment-<?= (int)$review->id ?>">Updated Feedback</label>
                                            <textarea id="edit-comment-<?= (int)$review->id ?>" name="comment" class="input-base w-full" rows="3" required><?= htmlspecialchars($review->comment) ?></textarea>
                                        </div>
                                    </div>
                                    <div class="flex justify-end mt-6">
                                        <button type="submit" class="btn btn-neutral btn-md">Save Changes</button>
                                    </div>
                                </form>
                            </article>
                        <?php else: ?>
                            <!-- VIEW MODE -->
                            <article class="card p-6 flex flex-col gap-4 bg-surface-container-low">
                                <div class="flex justify-between items-center">
                                    <div class="flex flex-col gap-1">
                                        <span class="badge badge-tertiary"><?= htmlspecialchars($review->gym_class_name) ?></span>
                                        <div class="flex items-center gap-2 mt-1">
                                            <?= render_stars((float)$review->rating, 'text-sm') ?>
                                            <span class="text-xs font-bold text-tertiary"><?= number_format((float)$review->rating, 2) ?></span>
                                        </div>
                                    </div>
                                    <span class="text-xs text-muted"><?= date('M d, Y', strtotime($review->created_at)) ?></span>
                                </div>

                                <p class="text-sm text-on-surface-variant leading-relaxed" style="flex: 1;">
                                    "<?= htmlspecialchars($review->comment) ?>"
                                </p>

                                <div class="flex justify-end gap-4 mt-auto pt-4" style="border-top: 1px solid var(--outline-variant);">
                                    <a href="?tab=reviews&edit_id=<?= (int)$review->id ?>" class="btn btn-ghost btn-md">
                                        <span class="material-symbols-outlined" style="font-size: 16px; margin-right: 4px;">edit</span>
                                        Edit
                                    </a>
                                    <form method="POST" action="/actions/action_delete_review.php">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                                        <input type="hidden" name="review_id" value="<?= (int)$review->id ?>">
                                        <button type="submit" class="btn btn-ghost btn-md hover-to-danger">
                                            <div class="text-swap">
                                                <span class="text-swap-default" style="display: inline-flex; align-items: center; gap: 4px;">
                                                    <span class="material-symbols-outlined" style="font-size: 16px;">delete</span>
                                                    Delete
                                                </span>
                                                <span class="text-swap-hover" style="display: inline-flex; align-items: center; gap: 4px;">
                                                    <span class="material-symbols-outlined" style="font-size: 16px;">warning</span>
                                                    Confirm
                                                </span>
                                            </div>
                                        </button>
                                    </form>
                                </div>
                            </article>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>
    </div>
<?php } ?>