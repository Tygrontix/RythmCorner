<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "not_logged"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$produs_id = (int)$_POST['produs_id'];


$stmt = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND produs_id = ?");
$stmt->bind_param("ii", $user_id, $produs_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // exista > stergem
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND produs_id = ?");
    $stmt->bind_param("ii", $user_id, $produs_id);
    $stmt->execute();
    echo json_encode(["status" => "removed"]);
} else {
    // nu exista > adaugam
    $stmt = $conn->prepare("INSERT INTO wishlist (user_id, produs_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $produs_id);
    $stmt->execute();
    echo json_encode(["status" => "added"]);
}