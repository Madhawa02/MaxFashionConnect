<?php 
    session_start(); 
    include 'db.php';

    // Check if user is logged in
    if (!isset($_SESSION['customer_id'])) {
        header("Location: CustomerS.php");
        exit();
    }

    // Handle success/error messages
    $message = '';
    $messageType = '';

    if (isset($_SESSION['profile_success'])) {
        $message = $_SESSION['profile_success'];
        $messageType = 'success';
        unset($_SESSION['profile_success']);
    } elseif (isset($_SESSION['profile_error'])) {
        $message = $_SESSION['profile_error'];
        $messageType = 'error';
        unset($_SESSION['profile_error']);
    }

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

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Max Fashion - Ladies' Style Hub</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/customer.css">
  <link rel="stylesheet" href="css/responsive.css">

  <!--For Login and profile css-->
  <link rel="stylesheet" href="css/login-popup.css">
  <link rel="stylesheet" href="css/customer-profile.css"> 

  <style>
    @keyframes fadeSlider {
      0%    { background-image: url('assets/back1.jpg'); }
      25%   { background-image: url('assets/back3.webp'); }
      50%   { background-image: url('assets/back4.jpg'); }
      75%   { background-image: url('assets/back5.avif'); }
      100%  { background-image: url('assets/back1.jpg'); }
    }
  </style>

</head>

<body>
  <div class="page-wrapper">

    <header>
      <div class="logo-container">
        <img src="assets/logooo.jpeg" alt="Max Fashion Logo" class="logo">
      </div>
  
      
      <!-- Menu Toggle Button for Small Screens -->
      <button class="menu-toggle" id="menuToggle">
        <i class="bi bi-list"></i>
      </button>

      <!-- Left Side Navigation -->
      <nav class="main-nav" id="mainNav">
        <a href="CustomerS.php" class="nav-link">Home</a>
        <a href="CustomerS.php #new" class="nav-link">New Arrivals</a>
        <a href="CustomerS.php #discounted" class="nav-link">Discounts</a>
        <a href="#all" class="nav-link">All Products</a>
        <a href="#contact" class="nav-link">Contact Us</a>

        <div class="icon-group" aria-label="User actions">
          <?php if (!isset($_SESSION['customer_id'])): ?>
            <i class="bi bi-bell" id="notificationIcon" role="button" tabindex="0"></i>
            <i class ="bi bi-cart" id ="cartIconLogout" role="button" tabindex="0"></i>
            <i class="bi bi-person-circle" id="profileIconLogout" role="button" tabindex="0"></i>
            <i class = "bi bi-box-arrow-in-right" id="loginIcon" role="button" tabindex="0"></i>
            <!--<a href="auth.php"><i class="bi bi-box-arrow-in-right"></i></a>-->
          <?php else: ?>
            <i class="bi bi-bell" id="notifIcon" role="button" tabindex="0"></i>
            <i class="bi bi-cart" id="cartIcon" role="button" tabindex="0" onclick="toggleCartSection()"></i>
            <a href ="#"><i class="bi bi-person-circle" id="profileIcon" role="button" tabindex="0"></i></a>
            <a href="logout.php"><i class="bi bi-box-arrow-right"></i></a>
          <?php endif; ?>
        </div>
      </nav>
    </header>



     <button class="back-btn" onclick="window.location.href='CustomerS.php'">
        <i class="bi bi-arrow-left"></i>
    </button>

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

   

    <!-- Notification Panel -->
    <div class="notification-panel" id="notificationPanel">
      <div class="notification-header">
        <div class="tabs">
          <span class="tab active" onclick="showTab('orders')">Order Updates</span>
          <span class="tab" onclick="showTab('replies')">Replies</span>
          <span class="tab" onclick="showTab('offers')">New Offers</span>
        </div>
        <span class="clear-all" onclick="clearAllNotifications()">Clear All</span>
      </div>

      <div class="notification-content">
        <div class="tab-content" id="orders">
          <div class="notification-item">📦 Your order #12345 has been delivered.
            <button class="clear-btn" onclick="this.parentElement.remove()">✖</button>
          </div>
        </div>

        <div class="tab-content" id="replies" style="display:none;">
          <div class="notification-item">📩 We've replied to your message.
            <button class="clear-btn" onclick="this.parentElement.remove()">✖</button>
          </div>
        </div>

        <div class="tab-content" id="offers" style="display:none;">
          <div class="notification-item">🎉 10% OFF on Skirts
            <button class="clear-btn" onclick="this.parentElement.remove()">✖</button>
          </div>
        </div>
      </div>
    </div>

    

    <!-- ✅ CART / ORDER SECTION -->
    <section id="cartSection" class="main-section d-none px-5 py-4">
      <div class="d-flex gap-4 border-bottom pb-2 mb-3">
        <div id="tabCart" class="fw-bold cart-tab active" onclick="activateCartTab()">My Cart</div>
        <div id="tabOrders" class="fw-bold cart-tab" onclick="activateOrdersTab()">Order History</div>
      </div>

      <!-- Cart List -->
      <div id="cartList">
        <div class="cart-item d-flex gap-3 mb-4">
          <img src="assets/dress1.webp" class="rounded" style="width: 100px; height: 120px; object-fit: cover;">
          <div class="cart-details flex-grow-1">
            <p class="mb-1"><strong>Item Name</strong></p>
            <p class="mb-1">Size: M</p>
            <p class="mb-1">Price: Rs <span class="item-price">5000</span></p>
            <label>Quantity:</label>
            <input type="number" class="form-control quantity-input w-25" value="1" min="1" onchange="updateCartTotals(this)">
          </div>
          <div class="d-flex flex-column justify-content-between text-end">
            <div class="subtotal">Subtotal: Rs <span class="item-subtotal">5000</span></div>
            <a href="javascript:void(0);" onclick="removeItem(this)" style="color: #dc3545; text-decoration: underline; font-size: 0.9rem;">Remove</a>
          </div>
        </div>

        <div class="text-end mt-4">
          <h4>Total: Rs <span id="cart-total">5000</span></h4>
          <div class="mt-3">
            <button class="btn btn-dark" onclick="openCheckoutModal()">Checkout</button>
          </div>
        </div>
      </div>

      <!-- Order History -->
      <div id="orderList" class="d-none">
        <div class="order-item d-flex gap-3 mb-4">
          <img src="assets/dress3.webp" class="rounded" style="width: 100px; height: 120px; object-fit: cover;">
          <div class="order-details flex-grow-1">
            <p class="mb-1"><strong>Past Item</strong></p>
            <p class="mb-1">Size: L | Qty: 2</p>
            <p class="mb-1">Status: <span class="badge bg-success">Delivered</span></p>
          </div>
          <div class="text-end">
            <p>Total: Rs 10000</p>
            <button class="btn btn-outline-danger btn-sm" disabled>Cancel</button>
          </div>
        </div>

        <div class="order-item d-flex gap-3 mb-4">
          <img src="assets/dress4.webp" class="rounded" style="width: 100px; height: 120px; object-fit: cover;">
          <div class="order-details flex-grow-1">
            <p class="mb-1"><strong>Past Item</strong></p>
            <p class="mb-1">Size: XL | Qty: 1</p>
            <p class="mb-1">Status: <span class="badge bg-warning text-dark">Pending</span></p>
          </div>
          <div class="text-end">
            <p>Total: Rs 5000</p>
            <button class="btn btn-danger btn-sm">Cancel Order</button>
          </div>
        </div>
      </div>
    </section>

    <!-- Updated Checkout Modal -->
    <div id="checkoutModal" class="modal-overlay2 d-none" aria-modal="true" role="dialog" aria-labelledby="checkoutTitle">
      <form id="orderForm" enctype="multipart/form-data" method="POST" action="submit_order.php" class="modal-content2 p-4">
        <h3 id="checkoutTitle" class="mb-3">Confirm Your Order</h3>

        <div class="mb-2">
          <label class="form-label fw-semibold">Full Name</label>
          <input type="text" name="customer_name" class="form-control" required>
        </div>

        <div class="mb-2">
          <label class="form-label fw-semibold">Email</label>
          <input type="email" name="customer_email" class="form-control" required>
        </div>

        <div id="checkoutDetails" class="mb-3">
          <p><strong>Total Items:</strong> <span id="totalItemsCount">0</span></p>
          <p><strong>Total Price:</strong> Rs <span id="totalPriceAmount">0</span></p>
        </div>

        <input type="hidden" name="total_items" id="hiddenTotalItems">
        <input type="hidden" name="total_price" id="hiddenTotalPrice">
        <input type="hidden" name="cart_data" id="hiddenCartData">

        <label for="bankSlipUpload" class="form-label fw-semibold">Upload Bank Slip</label>
        <input type="file" name="bank_slip" id="bankSlipUpload" accept="image/*" class="form-control mb-2" required onchange="previewBankSlip(event)" />

        <div id="bankSlipPreview" class="mb-3"></div>

        <div class="alert alert-info" style="font-size: 0.9rem;">
          <strong>Instructions:</strong><br>
          • Only JPG/PNG up to 5MB.<br>
          • Must clearly show transaction details.
        </div>

        <div class="d-flex justify-content-end gap-3 mt-3">
          <button type="button" class="btn btn-secondary" onclick="closeCheckoutModal()">Cancel</button>
          <button type="submit" class="btn btn-primary">Confirm Order</button>
        </div>
      </form>
    </div>

    <footer>
      <p>&copy; 2025 Max Fashion. All rights reserved.</p>
      <p>
        <a href="#">Instagram</a> |
        <a href="#">Facebook</a> |
        <a href="#">Twitter</a>
      </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
  </div>


  <!--Login Js  -->
  <script src = "js/login.js"></script>

  <script>
    
    // Notification panel scripts
    const bellIcon = document.querySelector('.bi-bell');
    const panel = document.getElementById('notificationPanel');

    if (bellIcon && panel) {
      bellIcon.addEventListener('click', function (event) {
        event.stopPropagation();
        panel.style.display = panel.style.display === 'block' ? 'none' : 'block';
      });

      document.addEventListener('click', function () {
        panel.style.display = 'none';
      });

      panel.addEventListener('click', function (event) {
        event.stopPropagation();
      });
    }

    function showTab(tabId) {
      const contents = document.querySelectorAll('.tab-content');
      contents.forEach(el => el.style.display = 'none');

      document.getElementById(tabId).style.display = 'block';

      document.querySelectorAll('.tab').forEach(el => el.classList.remove('active'));
      document.querySelector(`.tab[onclick*="${tabId}"]`).classList.add('active');
    }

    function clearAllNotifications() {
      document.querySelectorAll('.tab-content').forEach(tab => tab.innerHTML = '');
    }

    // Menu toggle scripts
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');

    if (menuToggle && mainNav) {
      menuToggle.addEventListener('click', () => {
        mainNav.classList.toggle('active');
      });

      document.addEventListener('click', (event) => {
        const isClickInside = mainNav.contains(event.target) || menuToggle.contains(event.target);

        if (!isClickInside) {
          mainNav.classList.remove('active');
        }

        if (event.target.closest('.nav-link') || event.target.closest('.icon-group i')) {
          mainNav.classList.remove('active');
        }
      });
    }


    // Image hover slide animation
    document.querySelectorAll('.image-stack').forEach(stack => {
      let images = stack.querySelectorAll('img');
      let index = 0;
      let interval;

      stack.addEventListener('mouseenter', () => {
        interval = setInterval(() => {
          images.forEach(img => img.classList.remove('active'));
          index = (index + 1) % images.length;
          images[index].classList.add('active');
        }, 1500);
      });

      stack.addEventListener('mouseleave', () => {
        clearInterval(interval);
        images.forEach(img => img.classList.remove('active'));
        images[0].classList.add('active');
        index = 0;
      });
    });

    // Product Modal Trigger
    document.querySelectorAll('.product-trigger').forEach(trigger => {
      trigger.addEventListener('click', () => {
        const modal = new bootstrap.Modal(document.getElementById('productModal'));

        // Set content dynamically
        document.getElementById('productModalLabel').innerText = trigger.dataset.name;
        document.getElementById('productPrice').innerText = trigger.dataset.price;
        document.getElementById('productCode').innerText = trigger.dataset.code;
        document.getElementById('productDesc').innerText = trigger.dataset.desc;

        const carouselInner = document.getElementById('modalCarouselInner');
        carouselInner.innerHTML = '';

        // Use same images as in image-stack
        trigger.querySelectorAll('img').forEach((img, i) => {
          const item = document.createElement('div');
          item.className = 'carousel-item' + (i === 0 ? ' active' : '');
          item.innerHTML = `<img src="${img.src}" class="d-block w-100" style="height: 400px; object-fit: cover; border-radius: 10px;">`;
          carouselInner.appendChild(item);
        });

        modal.show();
      });
    });

    // Cart functionality
    function toggleCartSection() {
      const cart = document.getElementById("cartSection");
      const main = document.getElementById("mainContent");
      if (cart.classList.contains("d-none")) {
        cart.classList.remove("d-none");
        main.classList.add("d-none");
        window.scrollTo({ top: 0, behavior: "smooth" });
      } else {
        cart.classList.add("d-none");
        main.classList.remove("d-none");
      }
    }

    function showSection(sectionId) {
      document.querySelectorAll(".main-section").forEach(sec =>
        sec.classList.add("d-none")
      );
      document.getElementById(sectionId).classList.remove("d-none");
    }

    function activateCartTab() {
      document.getElementById("tabCart").classList.add("active");
      document.getElementById("tabOrders").classList.remove("active");
      document.getElementById("cartList").classList.remove("d-none");
      document.getElementById("orderList").classList.add("d-none");
    }

    function activateOrdersTab() {
      document.getElementById("tabOrders").classList.add("active");
      document.getElementById("tabCart").classList.remove("active");
      document.getElementById("orderList").classList.remove("d-none");
      document.getElementById("cartList").classList.add("d-none");
    }

    function removeItem(btn) {
      const item = btn.closest(".cart-item");
      item.remove();
      updateCartTotals();
    }

    function updateCartTotals() {
      let total = 0;
      document.querySelectorAll(".cart-item").forEach(item => {
        const price = parseFloat(item.querySelector(".item-price").innerText);
        const qty = parseInt(item.querySelector(".quantity-input").value);
        const subtotal = price * qty;
        item.querySelector(".item-subtotal").innerText = subtotal;
        total += subtotal;
      });
      document.getElementById("cart-total").innerText = total;
    }

    function openCheckoutModal() {
      const cartItems = document.querySelectorAll(".cart-item");
      if (cartItems.length === 0) {
        alert("Cart is empty.");
        return;
      }

      let totalItems = 0, totalPrice = 0;
      let cartData = [];

      cartItems.forEach(item => {
        const name = item.querySelector("strong").innerText;
        const size = item.querySelector("p:nth-child(2)").innerText.split(":")[1].trim();
        const qty = parseInt(item.querySelector(".quantity-input").value);
        const price = parseFloat(item.querySelector(".item-price").innerText);
        totalItems += qty;
        totalPrice += price * qty;

        cartData.push({ name, size, quantity: qty, price });
      });

      document.getElementById("totalItemsCount").innerText = totalItems;
      document.getElementById("totalPriceAmount").innerText = totalPrice.toFixed(2);

      document.getElementById("hiddenTotalItems").value = totalItems;
      document.getElementById("hiddenTotalPrice").value = totalPrice.toFixed(2);
      document.getElementById("hiddenCartData").value = JSON.stringify(cartData);

      document.getElementById("bankSlipPreview").innerHTML = "";
      document.getElementById("bankSlipUpload").value = "";
      document.getElementById("checkoutModal").classList.remove("d-none");
      document.body.style.overflow = "hidden";
    }

    function closeCheckoutModal() {
      document.getElementById("checkoutModal").classList.add("d-none");
      document.body.style.overflow = "auto";
    }

    function previewBankSlip(event) {
      const file = event.target.files[0];
      const preview = document.getElementById("bankSlipPreview");
      preview.innerHTML = "";

      if (!file.type.startsWith("image/") || file.size > 5 * 1024 * 1024) {
        alert("Invalid file. Use JPG/PNG under 5MB.");
        event.target.value = "";
        return;
      }

      const reader = new FileReader();
      reader.onload = function(e) {
        preview.innerHTML = `<img src="${e.target.result}" style="max-width: 100%; border-radius: 8px;">`;
      };
      reader.readAsDataURL(file);
    }

    // Click outside handling
    document.addEventListener("click", function (event) {
      const cartSection = document.getElementById("cartSection");
      const mainContent = document.getElementById("mainContent");
      const cartIcon = event.target.closest(".bi-cart");
      const bellIcon = event.target.closest(".bi-bell");
      const notificationPanel = event.target.closest('#notificationPanel');

      // Only hide notification panel if click is outside bell and panel
      if (!bellIcon && !notificationPanel && panel) {
        panel.style.display = 'none';
      }

      // Cart restore logic
      if (
        !cartIcon &&
        !bellIcon &&
        !event.target.closest("#cartSection") &&
        !event.target.closest(".cart-btn") && 
        !notificationPanel
      ) {
        if (!mainContent.classList.contains("d-none")) return;
        cartSection.classList.add("d-none");
        mainContent.classList.remove("d-none");
      }
    });
  </script>

</body>
</html>