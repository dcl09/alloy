<?php

declare(strict_types=1);
session_start();
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/equipment_reservation.class.php');
require_once(__DIR__ . '/../includes/csrf.php');

if (!isset($_SESSION['user_id']) || !isset($_POST['equipment_id'])) {
    http_response_code(403);
    exit();
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit();
}

$db = getDatabaseConnection();
$userId = (int)$_SESSION['user_id'];
$equipmentId = (int)$_POST['equipment_id'];
$isAjax = isset($_POST['ajax']) && $_POST['ajax'] === '1';

$success = EquipmentReservation::deleteReservation($db, $userId, $equipmentId);

if ($isAjax) {
    header('Content-Type: application/json');
    echo json_encode(['status' => $success ? 'success' : 'error']);
    exit();
}

header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/protected_pages/profile.php'));
exit();
