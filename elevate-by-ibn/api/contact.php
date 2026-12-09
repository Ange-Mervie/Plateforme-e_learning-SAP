<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) { echo json_encode(['ok' => false]); exit; }
$stmt = db()->prepare('INSERT INTO demandes_contact (nom, email, telephone, pays, formation, module, niveau, message, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())');
$stmt->execute([
    $data['nom'] ?? '',
    $data['email'] ?? '',
    $data['telephone'] ?? '',
    $data['pays'] ?? '',
    $data['formation'] ?? '',
    $data['module'] ?? '',
    $data['niveau'] ?? '',
    $data['message'] ?? '',
]);
echo json_encode(['ok' => true]);
