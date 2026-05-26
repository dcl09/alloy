<?php declare(strict_types=1);

require_once(__DIR__ . '/../../../database/review.class.php');

class ReviewsController implements ProfileTabController {
    public function getTemplateArgs(PDO $db, User $user): array {
        $title = 'Reviews';
        $subtitle = 'Class Feedback';
        
        $eligible = Review::getEligibleClassesForUser($db, (int)$user->id);
        $my_reviews = Review::getByUser($db, (int)$user->id);
        
        return [$title, $subtitle, $eligible, $my_reviews];
    }
}
