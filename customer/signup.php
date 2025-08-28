<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $fname = $_POST['first_name'];
  $lname = $_POST['last_name'];
  $contact = $_POST['phone'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $confirm = $_POST['confirm_password'];
  $withAddress = $_POST['with_address'] ?? '0';

  // Validation
  if ($password !== $confirm) {
    $_SESSION['login_error'] = "Passwords do not match.";
    header("Location: CustomerS.php");
    exit();
  }

  // Check if email already exists
  $check = $conn->prepare("SELECT id FROM customers WHERE email = ?");
  $check->bind_param("s", $email);
  $check->execute();
  $check->store_result();
  if ($check->num_rows > 0) {
    $_SESSION['login_error'] = "Email already registered.";
    header("Location: CustomerS.php");
    exit();
  }

  // Hash password
  $hash = password_hash($password, PASSWORD_DEFAULT);

  // Start transaction
  $conn->autocommit(FALSE);

  try {
    // Insert new customer
    $stmt = $conn->prepare("INSERT INTO customers (first_name, last_name, contact, email, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $fname, $lname, $contact, $email, $hash);
    
    if (!$stmt->execute()) {
      throw new Exception("Failed to create customer account.");
    }

    $customer_id = $conn->insert_id;


    //=================  If address is provided when registering =====================// 
    // If address is provided, insert it
    
    if ($withAddress == '1') {
      $street1 = $_POST['street1'];
      $street2 = $_POST['street2'] ?? '';
      $city = $_POST['city'];
      $postal_code = $_POST['postal_code'];

      $addressStmt = $conn->prepare("INSERT INTO customer_addresses (customer_id, street1, street2, city, postal_code, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
      $addressStmt->bind_param("issss", $customer_id, $street1, $street2, $city, $postal_code);
      
      if (!$addressStmt->execute()) {
        throw new Exception("Failed to save address information.");
      }
    }

    // Commit transaction
    $conn->commit();
    
    // Set success message
    $_SESSION['login_success'] = "Account created successfully! Please log in.";
    header("Location: CustomerS.php");
    exit();

  } catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    $_SESSION['login_error'] = $e->getMessage();
    header("Location: CustomerS.php");
    exit();
  }
}
?>