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
    
    try {
        // Get customer data first
        $customerQuery = "SELECT first_name, last_name, email, contact FROM customers WHERE id = ?";
        $customerStmt = $conn->prepare($customerQuery);
        $customerStmt->bind_param("i", $customerId);
        $customerStmt->execute();
        $customerResult = $customerStmt->get_result();
        $customer = $customerResult->fetch_assoc();
        
        if (!$customer) {
            throw new Exception("Customer not found.");
        }
        
        // Insert into deleted_users table FIRST (before starting transaction)
        $insertDeletedQuery = "INSERT INTO deleted_users (customer_id, first_name, last_name, email, contact, deleted_at) VALUES (?, ?, ?, ?, ?, NOW())";
        $insertDeletedStmt = $conn->prepare($insertDeletedQuery);
        $insertDeletedStmt->bind_param("issss", $customerId, $customer['first_name'], $customer['last_name'], $customer['email'], $customer['contact']);
        
        if (!$insertDeletedStmt->execute()) {
            throw new Exception("Failed to record deletion: " . $insertDeletedStmt->error);
        }
        
        // Now start transaction for deletions
        $conn->begin_transaction();
        
        // Delete addresses
        $deleteAddressesQuery = "DELETE FROM customer_addresses WHERE customer_id = ?";
        $deleteAddressesStmt = $conn->prepare($deleteAddressesQuery);
        $deleteAddressesStmt->bind_param("i", $customerId);
        $deleteAddressesStmt->execute();
        
        // Delete customer
        $deleteCustomerQuery = "DELETE FROM customers WHERE id = ?";
        $deleteCustomerStmt = $conn->prepare($deleteCustomerQuery);
        $deleteCustomerStmt->bind_param("i", $customerId);
        
        if (!$deleteCustomerStmt->execute()) {
            throw new Exception("Failed to delete customer account.");
        }
        
        // Commit transaction
        $conn->commit();
        
        // Clean up
        $customerStmt->close();
        $insertDeletedStmt->close();
        $deleteAddressesStmt->close();
        $deleteCustomerStmt->close();
        
        // Destroy session and redirect
        session_destroy();
        header("Location: CustomerS.php?deleted=1");
        exit();
        
    } catch (Exception $e) {
        if ($conn->inTransaction) {
            $conn->rollback();
        }
        
        $_SESSION['profile_error'] = "Failed to delete account: " . $e->getMessage();
        error_log("Delete profile error: " . $e->getMessage());
        
        header("Location: customerProfilePage.php");
        exit();
    }
} else {
    header("Location: customerProfilePage.php");
    exit();
}
?>