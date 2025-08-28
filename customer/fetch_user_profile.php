<?php
session_start();
include 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit();
}

$customerId = $_SESSION['customer_id'];

// Fetch user data
$userQuery = "SELECT * FROM customers WHERE id = ?";
$stmt = $conn->prepare($userQuery);
$stmt->bind_param("i", $customerId);
$stmt->execute();
$userResult = $stmt->get_result();
$userData = $userResult->fetch_assoc();

// Fetch addresses
$addressQuery = "SELECT * FROM customer_addresses WHERE customer_id = ? ORDER BY id DESC";
$addressStmt = $conn->prepare($addressQuery);
$addressStmt->bind_param("i", $customerId);
$addressStmt->execute();
$addressResult = $addressStmt->get_result();
$addresses = $addressResult->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    'success' => true,
    'user' => $userData,
    'addresses' => $addresses
]);
