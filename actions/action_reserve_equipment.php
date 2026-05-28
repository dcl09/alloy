<?php

declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/equipment_reservation.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['erro'] = "Invalid or missing CSRF token.";
        header("Location: ../protected_pages/profile.php?tab=reserve_equipment");
        exit();
    }

    $equipment_id = (int)$_POST['equipment_id'];
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';

    if (empty($start_time) || empty($end_time)) {
        $_SESSION['erro'] = "Please select both start and end times.";
        header("Location: ../protected_pages/profile.php?tab=reserve_equipment");
        exit();
    }

    $start_ts = strtotime($start_time);
    $end_ts = strtotime($end_time);
    $now_ts = time();
    $max_ts = strtotime('+7 days');

    if ($start_ts >= $end_ts) {
        $_SESSION['erro'] = "End time must be after start time.";
        header("Location: ../protected_pages/profile.php?tab=reserve_equipment");
        exit();
    }

    if ($start_ts < $now_ts) {
        $_SESSION['erro'] = "You cannot reserve equipment in the past.";
        header("Location: ../protected_pages/profile.php?tab=reserve_equipment");
        exit();
    }

    if ($start_ts > $max_ts) {
        $_SESSION['erro'] = "You can only reserve equipment up to 7 days in advance.";
        header("Location: ../protected_pages/profile.php?tab=reserve_equipment");
        exit();
    }

    if (($end_ts - $start_ts) > (45 * 60)) {
        $_SESSION['erro'] = "You can only reserve equipment for a maximum of 45 minutes.";
        header("Location: ../protected_pages/profile.php?tab=reserve_equipment");
        exit();
    }

    try {
        $db = getDatabaseConnection();

        if (!EquipmentReservation::isEquipmentAvailable($db, $equipment_id, $start_time, $end_time)) {
            $_SESSION['erro'] = "Equipamento já reservado para este horário. Por favor, escolhe outra hora.";
            header("Location: ../protected_pages/profile.php?tab=reserve_equipment");
            exit();
        }

        $sucesso = EquipmentReservation::createReservation($db, (int)$_SESSION['user_id'], $equipment_id, $start_time, $end_time);

        if (!$sucesso) {
            $_SESSION['erro'] = "Error during reservation. Please try again.";
        } else {
            $_SESSION['mensagem_sucesso'] = "Equipment reserved successfully!";
        }
    } catch (PDOException $e) {
        $_SESSION['erro'] = "Database error: " . $e->getMessage();
    }
}

header("Location: ../protected_pages/profile.php?tab=reserve_equipment");
exit();
