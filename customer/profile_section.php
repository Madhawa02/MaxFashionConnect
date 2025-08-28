
<?php 
    session_start(); 
    include 'db.php';

    
    // Fetch user data
    $customerId = $_SESSION['customer_id'];
    $query = "SELECT * FROM customers WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $customerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $customer = $result->fetch_assoc();

    // Fetch addresses
    $addressQuery = "SELECT * FROM customer_addresses WHERE customer_id = ? ORDER BY id DESC";
    $addressStmt = $conn->prepare($addressQuery);
    $addressStmt->bind_param("i", $customerId);
    $addressStmt->execute();
    $addressResult = $addressStmt->get_result();
    $addresses = $addressResult->fetch_all(MYSQLI_ASSOC);
?>

<!-- ================== Profile Section ================== -->
<section id="profile-section" class="main-section d-none px-5 py-4">
    <div class="container mt-5">
        <div class="profile-container">
            <!-- Success/Error Messages with Auto-Dismiss -->
            <?php if ($message): ?>
                <div id="profile-alert" class="alert <?php echo $messageType; ?>">
                    <i class="bi bi-<?php echo $messageType === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'; ?>"></i>
                    <?php echo htmlspecialchars($message); ?>
                    <button class="alert-close-btn" onclick="this.parentElement.remove()">&times;</button>
                </div>
            <?php endif; ?>

            <!-- Profile Header -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($customer['first_name'], 0, 1)) . strtoupper(substr($customer['last_name'], 0, 1)); ?>
                </div>
                <h2><?php echo htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']); ?></h2>
                <p class="text-muted">Customer since <?php echo date('M Y', strtotime($customer['created_at'])); ?></p>
            </div>

            <!-- Personal Information Section -->
            <div class="profile-section">
                <h3 class="section-title">
                    <i class="bi bi-person-fill"></i>
                    Personal Information
                    <button class="btn-edit ms-auto" onclick="toggleEdit('personal')">
                        <i class="bi bi-pencil-square"></i> Edit
                    </button>
                </h3>
                
                <form id="personalForm" method="POST" action="update_profile.php">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="login-form-labels">First Name</label>
                                <input type="text" name="first_name" class="form-control" 
                                       value="<?php echo htmlspecialchars($customer['first_name']); ?>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" name="last_name" class="form-control" 
                                       value="<?php echo htmlspecialchars($customer['last_name']); ?>" disabled>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" 
                               value="<?php echo htmlspecialchars($customer['email']); ?>" readonly disabled>
                    </div>
                    
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="contact" class="form-control" 
                               value="<?php echo htmlspecialchars($customer['contact']); ?>" disabled>
                    </div>
                    
                    <div id="personalControls" class="mt-3" style="display: none;">
                        <button type="submit" class="btn btn-primary me-2">Update Information</button>
                        <button type="button" class="btn btn-secondary" onclick="cancelEdit('personal')">Cancel</button>
                    </div>
                </form>
            </div>

            <!-- Password Section -->
            <div class="profile-section">
                <h3 class="section-title">
                    <i class="bi bi-shield-lock-fill"></i>
                    Security
                </h3>
                
                <button class="link-button" onclick="togglePasswordSection()">
                    Change Password
                </button>
                
                <div class="password-section" id="passwordSection">
                    <form id="passwordForm" method="POST" action="change_password.php" class="mt-3">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary me-2">Change Password</button>
                            <button type="button" class="btn btn-secondary" onclick="togglePasswordSection()">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Delivery Addresses Section -->
            <div class="profile-section">
                <h3 class="section-title">
                    <i class="bi bi-house-door-fill"></i>
                    Delivery Addresses
                    <button class="btn-edit ms-auto" onclick="toggleAddressForm()">
                        <i class="bi bi-plus-circle"></i> Add New
                    </button>
                </h3>
                
                <!-- Existing Addresses -->
                <div id="addressesList">
                    <?php if (!empty($addresses)): ?>
                        <?php foreach ($addresses as $address): ?>
                            <div class="address-card">
                                <div class="address-actions">
                                    <button class="btn-danger-outline" onclick="deleteAddress(<?php echo $address['id']; ?>)">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </div>
                                <p><strong><?php echo htmlspecialchars($address['street1']); ?></strong></p>
                                <?php if ($address['street2']): ?>
                                    <p><?php echo htmlspecialchars($address['street2']); ?></p>
                                <?php endif; ?>
                                <p><?php echo htmlspecialchars($address['city']) . ', ' . htmlspecialchars($address['postal_code']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No delivery addresses added yet.</p>
                    <?php endif; ?>
                </div>
                
                <!-- Add New Address Form -->
                <div id="addressForm" style="display: none;" class="mt-3">
                    <form method="POST" action="profile_add_address.php">
                        <div class="form-group">
                            <label>Street Address 1</label>
                            <input type="text" name="street1" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Street Address 2 (Optional)</label>
                            <input type="text" name="street2" class="form-control">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>City</label>
                                    <input type="text" name="city" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Postal Code</label>
                                    <input type="text" name="postal_code" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary me-2">Save Address</button>
                            <button type="button" class="btn btn-secondary" onclick="toggleAddressForm()">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Account Actions -->
            <div class="profile-section">
                <h3 class="section-title">
                    <i class="bi bi-gear-fill"></i>
                    Account Settings
                </h3>
                
                <div class="account-actions">
                    <button class="btn-delete" onclick="deleteAccount()">
                        <i class="bi bi-person-x"></i> Delete Account
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ================== End Profile Section ================== -->
