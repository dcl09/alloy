<?php

declare(strict_types=1);

require_once __DIR__ . '/../../database/connection.db.php';
require_once __DIR__ . '/../../database/review.class.php';

 $db = getDatabaseConnection();

 $gym_class_id = isset($_GET['class_id']) && is_numeric($_GET['class_id'])
    ? (int)$_GET['class_id']
    : null;

 $limit = isset($_GET['limit']) && is_numeric($_GET['limit'])
    ? min(50, max(1, (int)$_GET['limit']))
    : 20;

if ($id !== null) {
    $gym_class_id = $id;
}

 $aggregates = Review::getAggregatedRatings($db);

if ($gym_class_id !== null) {
    $reviews = Review::getRecentReviews($db, $limit);

    $reviews = array_values(array_filter($reviews, fn($r) => $r->gym_class_id === $gym_class_id));

    $agg = null;
    foreach ($aggregates as $a) {
        if ((int)$a['gym_class_id'] === $gym_class_id) {
            $agg = $a;
            break;
        }
    }

    echo json_encode([
        'gym_class_id' => $gym_class_id,
        'aggregate'    => $agg ? [
            'avg_rating'   => round((float)$agg['avg_rating'], 2),
            'review_count' => (int)$agg['review_count'],
            'class_name'   => $agg['name'],
        ] : null,
        'total'   => count($reviews),
        'reviews' => array_map(fn($r) => [
            'id'         => $r->id,
            'rating'     => $r->rating,
            'comment'    => $r->comment,
            'reviewer'   => $r->user_name,
            'class_name' => $r->gym_class_name,
            'created_at' => $r->created_at,
        ], $reviews),
    ]);
    exit();
}

 $recent = Review::getRecentReviews($db, $limit);

 $agg_map = [];
foreach ($aggregates as $a) {
    $agg_map[(int)$a['gym_class_id']] = [
        'avg_rating'   => round((float)$agg['avg_rating'], 2),
        'review_count' => (int)$agg['review_count'],
        'class_name'   => $a['name'],
    ];
}

echo json_encode([
    'aggregates' => array_values($agg_map),
    'total'      => count($recent),
    'reviews'    => array_map(fn($r) => [
        'id'         => $r->id,
        'rating'     => $r->rating,
        'comment'    => $r->comment,
        'reviewer'   => $r->user_name,
        'class_name' => $r->gym_class_name,
        'created_at' => $r->created_at,
    ], $recent),
]);