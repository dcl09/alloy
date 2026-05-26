<?php

declare(strict_types=1);
session_start();

if (!isset($_SESSION['user_id'])) {
    die(header('Location: login.php'));
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../templates/common.php');
require_once(__DIR__ . '/../templates/protected/profile_layout.php');

require_once(__DIR__ . '/controllers/autoloader.php');

$db = getDatabaseConnection();

$user = User::getById($db, (int)$_SESSION['user_id']);

if (!$user) {
    die(header('Location: /logout.php'));
}

$mensagem_sucesso = "";
if (isset($_SESSION['mensagem_sucesso'])) {
    $mensagem_sucesso = $_SESSION['mensagem_sucesso'];
    unset($_SESSION['mensagem_sucesso']);
}

$role_menus = [
    'Member' => [
        'overview' => ['label' => 'Overview', 'file' => 'member/overview.php', 'function' => 'output_member_overview', 'controller' => MemberOverviewController::class],
        'class_booking'  => ['label' => 'Book Class', 'file' => 'member/class_booking.php', 'function' => 'output_member_class_booking'],
        'my_bookings'  => ['label' => 'My Bookings', 'file' => 'member/my_bookings.php', 'function' => 'output_member_my_bookings'],
        'reserve_equipment' => ['label' => 'Reserve Equipment', 'file' => 'member/reserve_equipment.php', 'function' => 'output_member_reserve_equipment'],
        'support_and_disputes' => ['label' => 'Support & Disputes', 'file' => 'member/support_and_disputes.php', 'function' => 'output_member_support_and_disputes'],
        'settings' => ['label' => 'Settings', 'file' => 'settings.php', 'function' => 'output_member_settings'],
        'security' => ['label' => 'Segurança', 'file' => 'change_password.php', 'function' => 'output_change_password']
    ],
    'Trainer' => [
        'overview' => ['label' => 'Overview', 'file' => 'trainer/overview.php', 'function' => 'output_trainer_overview', 'controller' => TrainerOverviewController::class],
        'my_students' => ['label' => 'My Students', 'file' => 'trainer/my_students.php', 'function' => 'output_trainer_my_students'],
        'settings' => ['label' => 'Settings', 'file' => 'settings.php', 'function' => 'output_trainer_settings'],
        'profile' => ['label' => 'Profile', 'file' => 'trainer/trainer_data.php', 'function' => 'output_trainer_data', 'controller' => TrainerDataController::class],
        'security' => ['label' => 'Segurança', 'file' => 'change_password.php', 'function' => 'output_change_password']
    ],
    'Admin' => [
        'overview' => ['label' => 'Overview', 'file' => 'admin/overview.php', 'function' => 'output_admin_overview'],
        'users' => ['label' => 'Manage Users', 'file' => 'admin/users.php', 'function' => 'output_admin_users', 'controller' => AdminUsersController::class],
        'equipment' => ['label' => 'Manage Equipment', 'file' => 'admin/equipment.php', 'function' => 'output_admin_equipment'],
        'settings' => ['label' => 'Settings', 'file' => 'settings.php', 'function' => 'output_admin_settings'],
        'security' => ['label' => 'Segurança', 'file' => 'change_password.php', 'function' => 'output_change_password']
    ]
];

$allowed_tabs = $role_menus[$user->role] ?? [];
$default_tab = array_key_first($allowed_tabs);

$current_tab = $_GET['tab'] ?? $default_tab;

if (!array_key_exists($current_tab, $allowed_tabs)) {
    $current_tab = $default_tab;
}

$tab_config = $allowed_tabs[$current_tab];

$menu_items = [];
foreach ($allowed_tabs as $tab_id => $tab_data) {
    $menu_items[] = [
        'label'  => $tab_data['label'],
        'link'   => '?tab=' . $tab_id,
        'active' => ($tab_id === $current_tab)
    ];
}

if (isset($tab_config['controller']) && class_exists($tab_config['controller'])) {
    $controllerClass = $tab_config['controller'];
    $controller = new $controllerClass();
    $args = $controller->getTemplateArgs($db, $user);
} else {
    $args = [$user];
}

$partial_view_to_include = __DIR__ . '/../templates/protected/' . $tab_config['file'];

output_header('Profile', 'profile', ['/css/pages/profile.css']);
output_profile($user, $menu_items, $tab_config['function'], $args, $partial_view_to_include);
output_footer();
