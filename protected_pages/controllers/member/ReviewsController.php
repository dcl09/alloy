<?php

declare(strict_types=1);
require_once(__DIR__ . '/../../../database/review.class.php');

class ReviewsController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'Reviews';
        $subtitle = 'Class Feedback';
        $eligible = Review::getEligibleClassesForUser($db, (int)$user->id);
        $my_reviews = Review::getByUser($db, (int)$user->id);
        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);
        $errorMessage = $_SESSION['erro'] ?? "";
        unset($_SESSION['erro']);
        $edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : null;

        // only allow edit_id that matches one of the user's reviews
        if ($edit_id !== null) {
            $found = false;
            foreach ($my_reviews as $review) {
                if ($review->id === $edit_id) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $edit_id = null;
            }
        }

        return [$title, $subtitle, $eligible, $my_reviews, $successMessage, $errorMessage, $edit_id];
    }
}
