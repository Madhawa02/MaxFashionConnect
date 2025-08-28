<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // First check if it's an admin
    $adminStmt = $conn->prepare("SELECT id, email, password FROM admins WHERE email = ?");
    $adminStmt->bind_param("s", $email);
    $adminStmt->execute();
    $adminResult = $adminStmt->get_result();

    if ($admin = $adminResult->fetch_assoc()) {
        if ($password === $admin['password']) {  // Plain-text password for admin as per your insert
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['login_success'] = 'Admin login successful! Welcome back.';
            header("Location: ../admin/adminS.php");
            exit();
        } else {
            $_SESSION['login_error'] = 'Incorrect password. Please try again.';
            header("Location: CustomerS.php");
            exit();
        }
    }

    // Now check if it's a customer
    $stmt = $conn->prepare("SELECT id, first_name, email, contact, password FROM customers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['customer_logged_in'] = true;
            $_SESSION['customer_id'] = $user['id'];
            $_SESSION['customer_name'] = $user['first_name'];
            $_SESSION['customer_phone'] = $user['contact'];
            $_SESSION['login_success'] = 'Login successful! Welcome back, ' . $user['first_name'] . '.';
            header("Location: CustomerS.php");
            exit();
        } else {
            $_SESSION['login_error'] = 'Incorrect password. Please try again.';
            header("Location: CustomerS.php");
            exit();
        }
    } else {
        $_SESSION['login_error'] = 'No account found with this email address.';
        header("Location: CustomerS.php");
        exit();
    }
}
?>