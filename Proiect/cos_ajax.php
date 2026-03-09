<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "not_logged"]);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$produs_id = (int)$_POST['produs_id'];

$stmt = $conn->prepare(
    "INSERT INTO cos (user_id, produs_id, cantitate)
     VALUES (?, ?, 1)
     ON DUPLICATE KEY UPDATE cantitate = cantitate + 1"
);
$stmt->bind_param("ii", $user_id, $produs_id);
$stmt->execute();

$res = $conn->query(
    "SELECT SUM(cantitate) AS total FROM cos WHERE user_id = $user_id"
);
$row = $res->fetch_assoc();
$cos_count = (int)($row['total'] ?? 0);

echo json_encode([
    "success" => true,
    "count" => $cos_count
]);
exit;
