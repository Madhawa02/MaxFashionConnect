<?php

    session_start();
    include 'db.php';

    if (!isset($_SESSION['customer_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: customerProfilePage.php");
        exit();
    }

    $customerId = $_SESSION['customer_id'];
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $contact = trim($_POST['contact']);

    // Validate inputs
    if (empty($firstName) || empty($lastName) || empty($contact)) {
        $_SESSION['profile_error'] = 'All fields are required.';
        header("Location: customerProfilePage.php");
        exit();
    }

    // Update profile (email is not updated)
    $updateQuery = "UPDATE customers SET first_name = ?, last_name = ?, contact = ? WHERE id = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param("sssi", $firstName, $lastName, $contact, $customerId);

    if ($updateStmt->execute()) {
        $_SESSION['profile_success'] = 'Profile updated successfully!';
    } else {
        $_SESSION['profile_error'] = 'Failed to update profile. Please try again.';
    }

    header("Location: customerProfilePage.php");
    exit();
?>