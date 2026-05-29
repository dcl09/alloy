<?php
require_once(__DIR__ . '/../../components/profile_titles.php');

function output_admin_class_catalog(array $classes, ?GymClass $edit_class, string $successMessage, string $errorMessage)
{
    output_profile_title('Class Catalog', 'Manage gym classes');

    if ($successMessage): ?>
        <p style="color: var(--success); font-size: 14px; margin-bottom: 24px; font-weight: 600;"><?= htmlspecialchars($successMessage) ?></p>
    <?php endif;

    if ($errorMessage): ?>
        <div class="error-message"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <div class="profile-grid">
        <article class="card p-6">
            <h2 class="text-lg font-bold text-on-surface mb-6"><?= $edit_class ? 'Edit Class' : 'Add New Class' ?></h2>
            <form method="POST" action="/actions/action_admin_gym_class.php" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                <input type="hidden" name="action" value="<?= $edit_class ? 'edit' : 'create' ?>">
                <?php if ($edit_class): ?>
                    <input type="hidden" name="id" value="<?= $edit_class->id ?>">
                    <input type="hidden" name="existing_image" value="<?= htmlspecialchars($edit_class->image_url) ?>">
                <?php endif; ?>

                <div class="flex flex-col gap-4 mb-6">
                    <div class="flex flex-col gap-2">
                        <label class="form-label">Class Name</label>
                        <input type="text" name="name" class="input-base w-full" required
                            value="<?= $edit_class ? htmlspecialchars($edit_class->name) : '' ?>">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="form-label">Category</label>
                        <select name="category" class="input-base w-full" required>
                            <option value="Mind & Body" <?= $edit_class && $edit_class->category === 'Mind & Body' ? 'selected' : '' ?>>Mind & Body</option>
                            <option value="Cardio" <?= $edit_class && $edit_class->category === 'Cardio' ? 'selected' : '' ?>>Cardio</option>
                            <option value="Strength" <?= $edit_class && $edit_class->category === 'Strength' ? 'selected' : '' ?>>Strength</option>
                            <option value="Intensity" <?= $edit_class && $edit_class->category === 'Intensity' ? 'selected' : '' ?>>Intensity</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="input-base w-full" rows="3"><?= $edit_class ? htmlspecialchars($edit_class->description) : '' ?></textarea>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="form-label">Class Image</label>
                        <input type="file" name="class_image" class="input-base w-full" accept="image/*">
                        <?php if ($edit_class): ?>
                            <small class="text-muted">Current: <?= htmlspecialchars($edit_class->image_url) ?></small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="flex justify-between">
                    <?php if ($edit_class): ?>
                        <a href="?tab=class_catalog" class="btn btn-ghost btn-md">Cancel Edit</a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-neutral btn-md"><?= $edit_class ? 'Update Class' : 'Create Class' ?></button>
                </div>
            </form>
        </article>

        <div class="profile-grid-full">
            <h3 class="text-lg font-bold text-on-surface mb-4">Existing Classes</h3>
            <div class="classes-grid">
                <?php foreach ($classes as $class):
                    $img = $class->image_url ?? '/img/classes/default.jpeg';
                ?>
                    <article class="card shadow flex flex-col h-full">
                        <div class="card-image-wrapper">
                            <img src="/<?= htmlspecialchars(ltrim($img, '/')) ?>" alt="<?= htmlspecialchars($class->name) ?>" class="card-img">
                            <span class="badge badge-primary-container card-badge"><?= htmlspecialchars($class->category) ?></span>
                        </div>
                        <div class="card-content flex flex-col flex-1">
                            <h4 class="text-md font-bold text-on-surface mb-1"><?= htmlspecialchars($class->name) ?></h4>
                            <p class="text-xs text-muted mb-4 flex-1"><?= htmlspecialchars($class->description) ?></p>

                            <div class="flex justify-between items-center mt-auto">
                                <a href="?tab=class_catalog&edit_id=<?= $class->id ?>" class="btn btn-ghost btn-sm">Edit</a>

                                <form method="POST" action="/actions/action_admin_gym_class.php" onsubmit="return confirm('Are you sure? This will delete all scheduled instances.');">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $class->id ?>">
                                    <button type="submit" class="btn btn-ghost btn-sm hover-to-danger">Delete</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php } ?>