<?php
require_once(__DIR__ . "/../helpers.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/../main.php');
}

$data = json_decode(file_get_contents('php://input'), true);
$pdo = getPDO();
$query = "SELECT time FROM Doctor_Zapises
            WHERE Doctor_Zapises.doctor_name = :doctor AND Doctor_Zapises.date = :date AND
            Doctor_Zapises.hospital = :hospital AND Doctor_Zapises.address = :address";
$stmt = $pdo->prepare($query);
$params = [
    'address' => $data['address'],
    'doctor' => $data['doctor'],
    'date' => $data['date'],
    'hospital'=> $data['hospital'],
];

try {
    $stmt->execute($params);
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($res, JSON_PRETTY_PRINT);
} catch (Exception $e) {
    die($e->getMessage());
}