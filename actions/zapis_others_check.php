<?php
require_once(__DIR__ . "/../helpers.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/../main.php');
}

$data = json_decode(file_get_contents('php://input'), true);
$pdo = getPDO();
$query = "SELECT time FROM Other_Zapises
            WHERE date = :date AND name = :name AND address = :address";
$stmt = $pdo->prepare($query);
$params = [
    'address' => $data['address'],
    'date' => $data['date'],
    'name'=> $data['name'],
];

try {
    $stmt->execute($params);
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($res, JSON_PRETTY_PRINT);
} catch (Exception $e) {
    die($e->getMessage());
}