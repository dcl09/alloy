<?php
declare(strict_types=1);

require_once(__DIR__ . '/../../../database/scheduled_class.class.php');
require_once(__DIR__ . '/../../../database/gym_class.class.php');
require_once(__DIR__ . '/../../../database/user.class.php');

class ScheduleController implements ProfileTabController {
    public function getTemplateArgs(PDO $db, User $user): array {
        $schedule = ScheduledClass::getAllForAdmin($db);
        $gym_classes = GymClass::getAll($db);
        $trainers = User::getNamesTrainers($db);
        
        $gyms = [['id' => 1, 'name' => 'GYM #1'], ['id' => 2, 'name' => 'GYM #2']];

        $edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : null;
        $edit_schedule = null;
        if ($edit_id) {
            $edit_schedule = ScheduledClass::getByIdForAdmin($db, $edit_id);
        }

        $mensagem_sucesso = $_SESSION['mensagem_sucesso'] ?? "";
        unset($_SESSION['mensagem_sucesso']);
        
        $erro = $_SESSION['erro'] ?? "";
        unset($_SESSION['erro']);

        return [$schedule, $gym_classes, $trainers, $gyms, $edit_schedule, $mensagem_sucesso, $erro];
    }
}