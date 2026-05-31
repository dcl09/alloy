<?php
function output_profile(User $user, array $menu_items, string $output_function, array $args, string $partial_view_to_include)
{
    require_once($partial_view_to_include);
?>
    <main class="main-content pt-header flex flex-1 profile-layout">
        <div class="profile-wrapper">

            <aside class="sidebar">
                <div class="sidebar-profile-info">
                    <img src="<?php echo $user->getProfileImageUrl(); ?>" class="sidebar-avatar" alt="Foto de Perfil">
                    <h3 class="sidebar-name">
                        <?php echo $user->getFullName(); ?>
                    </h3>
                    <p class="sidebar-plan">
                        <?php
                        if ($user->role !== 'Member') {
                            echo htmlspecialchars(strtoupper($user->role));
                        } else {
                            if ($user->plan_id === 1) {
                                echo 'GOLD PLAN';
                            } elseif ($user->plan_id === 2) {
                                echo 'SILVER PLAN';
                            } else {
                                echo 'NO PLAN';
                            }
                        }
                        ?>
                    </p>
                </div>

                <nav class="sidebar-nav">
                    <ul>
                        <?php foreach ($menu_items as $item) { ?>
                            <li class="<?= $item['active'] ? 'active' : '' ?>">
                                <a href="<?= htmlspecialchars($item['link']) ?>">
                                    <?= htmlspecialchars($item['label']) ?>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                </nav>

                <div class="sidebar-footer">
                    <div class="sidebar-nav">
                        <a href="logout.php" class="btn btn-primary"> LOGOUT </a>
                    </div>
                </div>
            </aside>

            <section class="profile-body">
                <?php
                if (function_exists($output_function)) {
                    $output_function(...$args);
                } else {
                    echo "<p class='error-message'>Error: Can't open required module</p>";
                }
                ?>
            </section>
        </div>
    </main>
<?php } ?>