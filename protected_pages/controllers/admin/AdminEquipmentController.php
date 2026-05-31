<?php

declare(strict_types=1);

class AdminEquipmentController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'Administration';
        $subtitle = 'Equipment & Maintenance';
        
        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);
        
        $errorMessage = $_SESSION['error_message'] ?? "";
        unset($_SESSION['error_message']);

        $stmt = $db->query("SELECT * FROM Equipment ORDER BY id DESC");
        $equipmentList = $stmt->fetchAll(PDO::FETCH_OBJ);

        return [$user, $equipmentList, $successMessage, $errorMessage, $title, $subtitle];
    }
}