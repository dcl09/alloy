<?php

declare(strict_types=1);

require_once __DIR__ . '/../../database/connection.db.php';
require_once __DIR__ . '/../../database/user.class.php';

 $db = getDatabaseConnection();

function serialize_trainer(User $t): array
{
    return [
        'id'              => $t->id,
        'name'            => $t->getFullName(),
        'bio'             => $t->bio,
        'specializations' => $t->specializations,
        'profile_image'   => $t->getProfileImageUrl(),
    ];
}

if ($id !== null) {
    $trainer = User::getById($db, $id);

    if ($trainer === null || $trainer->role !== 'Trainer' || !$trainer->is_active) {
        http_response_code(404);
        echo json_encode(['error' => 'Trainer not found']);
        exit();
    }

    echo json_encode(serialize_trainer($trainer));
    exit();
}

 $all_users = User::getAll($db);

 $trainers = array_values(array_filter($all_users, fn(User $u) => $u->role === 'Trainer' && $u->is_active));

echo json_encode([
    'total'    => count($trainers),
    'trainers' => array_map('serialize_trainer', $trainers),
]);