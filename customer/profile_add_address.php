<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: customerProfilePage.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerId = $_SESSION['customer_id'];
    $street1 = trim($_POST['street1']);
    $street2 = trim($_POST['street2']);
    $city = trim($_POST['city']);
    $postalCode = trim($_POST['postal_code']);
    
    // Validate required fields
    if (empty($street1) || empty($city) || empty($postalCode)) {
        $_SESSION['profile_error'] = "Street Address 1, City, and Postal Code are required.";
        header("Location: customerProfilePage.php");
        exit();
    }
    
    // Validate postal code format (basic validation)
    if (!preg_match('/^[0-9]{5}$/', $postalCode)) {
        $_SESSION['profile_error'] = "Please enter a valid 5-digit postal code.";
        header("Location: customerProfilePage.php");
        exit();
    }
    
    try {
        // Check if customer exists
        $checkQuery = "SELECT id FROM customers WHERE id = ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->bind_param("i", $customerId);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows === 0) {
            $_SESSION['profile_error'] = "Customer not found.";
            header("Location: customerProfilePage.php");
            exit();
        }
        
        // Insert new address
        $insertQuery = "INSERT INTO customer_addresses (customer_id, street1, street2, city, postal_code, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
        $insertStmt = $conn->prepare($insertQuery);
        
        // Handle empty street2
        $street2Value = empty($street2) ? null : $street2;
        
        $insertStmt->bind_param("issss", $customerId, $street1, $street2Value, $city, $postalCode);
        
        if ($insertStmt->execute()) {
            $_SESSION['profile_success'] = "Address added successfully!";
        } else {
            $_SESSION['profile_error'] = "Failed to add address. Please try again.";
        }
        
        $insertStmt->close();
        $checkStmt->close();
        
    } catch (Exception $e) {
        $_SESSION['profile_error'] = "An error occurred while adding address.";
        error_log("Add address error: " . $e->getMessage());
    }
    
    header("Location: customerProfilePage.php");
    exit();
} else {
    // If not POST request, redirect to profile
    header("Location: customerProfilePage.php");
    exit();
}
?>