<?php
declare(strict_types=1);

require_once(__DIR__ . '/../../../database/gym_class.class.php');

class ClassCatalogController implements ProfileTabController {
    public function getTemplateArgs(PDO $db, User $user): array {
        $classes = GymClass::getAll($db);
        $edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : null;
        
        $edit_class = null;
        if ($edit_id) {
            $edit_class = GymClass::getById($db, $edit_id);
        }

        $mensagem_sucesso = $_SESSION['mensagem_sucesso'] ?? "";
        unset($_SESSION['mensagem_sucesso']);
        
        $erro = $_SESSION['erro'] ?? "";
        unset($_SESSION['erro']);

        return [$classes, $edit_class, $mensagem_sucesso, $erro];
    }
}