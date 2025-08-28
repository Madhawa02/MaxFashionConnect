<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: customerProfilePage.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['address_id'])) {
    $customerId = $_SESSION['customer_id'];
    $addressId = intval($_POST['address_id']);
    
    // Validate address ID
    if ($addressId <= 0) {
        $_SESSION['profile_error'] = "Invalid address ID.";
        header("Location: customerProfilePage.php");
        exit();
    }
    
    try {
        // Verify that the address belongs to the logged-in customer
        $verifyQuery = "SELECT id FROM customer_addresses WHERE id = ? AND customer_id = ?";
        $verifyStmt = $conn->prepare($verifyQuery);
        $verifyStmt->bind_param("ii", $addressId, $customerId);
        $verifyStmt->execute();
        $verifyResult = $verifyStmt->get_result();
        
        if ($verifyResult->num_rows === 0) {
            $_SESSION['profile_error'] = "Address not found or does not belong to you.";
            header("Location: customerProfilePage.php");
            exit();
        }
        
        // Delete the address
        $deleteQuery = "DELETE FROM customer_addresses WHERE id = ? AND customer_id = ?";
        $deleteStmt = $conn->prepare($deleteQuery);
        $deleteStmt->bind_param("ii", $addressId, $customerId);
        
        if ($deleteStmt->execute()) {
            if ($deleteStmt->affected_rows > 0) {
                $_SESSION['profile_success'] = "Address deleted successfully!";
            } else {
                $_SESSION['profile_error'] = "Address not found.";
            }
        } else {
            $_SESSION['profile_error'] = "Failed to delete address. Please try again.";
        }
        
        $deleteStmt->close();
        $verifyStmt->close();
        
    } catch (Exception $e) {
        $_SESSION['profile_error'] = "An error occurred while deleting address.";
        error_log("Delete address error: " . $e->getMessage());
    }
    
    header("Location: customerProfilePage.php");
    exit();
} else {
    // If not POST request or missing address_id, redirect to profile
    header("Location: customerProfilePage.php");
    exit();
}
?>