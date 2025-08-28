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
    $currentPassword = trim($_POST['current_password']);
    $newPassword = trim($_POST['new_password']);
    $confirmPassword = trim($_POST['confirm_password']);
    
    // Validate inputs
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $_SESSION['profile_error'] = "All password fields are required.";
        header("Location: customerProfilePage.php");
        exit();
    }
    
    // Check if new passwords match
    if ($newPassword !== $confirmPassword) {
        $_SESSION['profile_error'] = "New passwords do not match.";
        header("Location: customerProfilePage.php");
        exit();
    }
    
    // Validate password strength
    if (strlen($newPassword) < 6) {
        $_SESSION['profile_error'] = "New password must be at least 6 characters long.";
        header("Location: customerProfilePage.php");
        exit();
    }
    
    try {
        // Get current password from database
        $query = "SELECT password FROM customers WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $customerId);
        $stmt->execute();
        $result = $stmt->get_result();
        $customer = $result->fetch_assoc();
        
        if (!$customer) {
            $_SESSION['profile_error'] = "Customer not found.";
            header("Location: customerProfilePage.php");
            exit();
        }
        
        // Verify current password
        if (!password_verify($currentPassword, $customer['password'])) {
            $_SESSION['profile_error'] = "Current password is incorrect.";
            header("Location: customerProfilePage.php");
            exit();
        }
        
        // Hash new password
        $hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Update password
        $updateQuery = "UPDATE customers SET password = ? WHERE id = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("si", $hashedNewPassword, $customerId);
        
        if ($updateStmt->execute()) {
            $_SESSION['profile_success'] = "Password changed successfully!";
        } else {
            $_SESSION['profile_error'] = "Failed to change password. Please try again.";
        }
        
        $updateStmt->close();
        $stmt->close();
        
    } catch (Exception $e) {
        $_SESSION['profile_error'] = "An error occurred while changing password.";
        error_log("Password change error: " . $e->getMessage());
    }
    
    header("Location: customerProfilePage.php");
    exit();
} else {
    // If not POST request, redirect to profile
    header("Location: customerProfilePage.php");
    exit();
}
?>