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

    try {
        $db = getDatabaseConnection();
        $sucesso = EquipmentReservation::deleteReservation($db, (int)$_SESSION['user_id'], (int)$_POST['equipment_id']);
        if (!$sucesso) {
            $_SESSION['erro'] = "Could not cancel the reservation.";
        } else {
            $_SESSION['mensagem_sucesso'] = "Reservation cancelled successfully.";
        }
    } catch (PDOException $e) {
        $_SESSION['erro'] = "Database error: " . $e->getMessage();
    }
}

header("Location: ../protected_pages/profile.php?tab=reserve_equipment");
exit();
