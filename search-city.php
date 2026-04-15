<?php
header('Content-Type: application/json; charset=utf-8');

include 'config.php';

$q = trim($_GET['q'] ?? '');
$cityList = [];

if ($q !== '' && strlen($q) >= 2) {
    $stmt = $pdo->prepare("SELECT id, name FROM cities WHERE name LIKE ? ORDER BY name LIMIT 10");
    $stmt->execute(["%$q%"]);
    while ($row = $stmt->fetch()) {
        $cityList[] = ['id' => $row['id'], 'name' => $row['name']];
    }
}

echo json_encode($cityList, JSON_UNESCAPED_UNICODE);
?>