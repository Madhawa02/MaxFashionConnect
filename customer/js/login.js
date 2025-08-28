// Login and Signup Form Functions
    
// Login Popup for Logout Users
    const profileIconLogout = document.getElementById('profileIconLogout');
    const loginPopupOverlay = document.getElementById('loginPopupOverlay');
    const loginPopupClose = document.getElementById('loginPopupClose');

    const loginIconNavigation = document.getElementById('loginIcon');
    const notificationIconNavigation = document.getElementById('notificationIcon');
    const cartIconNavigation = document.getElementById('cartIconLogout');


    // Show login popup when logout user clicks profile icon
    if (profileIconLogout) {
      profileIconLogout.addEventListener('click', function() {
        loginPopupOverlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
      });
    }

    // Show login popup when logout user clicks login icon
    if (loginIconNavigation){
      loginIconNavigation.addEventListener('click', function() {
        loginPopupOverlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
      });
    }

    // Show login popup when logout user clicks notification icon
    if (notificationIconNavigation){
        notificationIconNavigation.addEventListener('click', function() {
        loginPopupOverlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
      });
    }

    // Show login popup when logout user clicks cart icon
    if (cartIconNavigation){
        cartIconNavigation.addEventListener('click', function() {
        loginPopupOverlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
      });
    }


    function showLoginForm() {
      loginPopupOverlay.style.display = 'none';
      document.getElementById('loginFormOverlay').style.display = 'flex';
      document.body.style.overflow = 'hidden';
    }

    function showSignupForm() {
      loginPopupOverlay.style.display = 'none';
      document.getElementById('signupFormOverlay').style.display = 'flex';
      document.body.style.overflow = 'hidden';
    }

    function switchToSignup() {
      document.getElementById('loginFormOverlay').style.display = 'none';
      document.getElementById('signupFormOverlay').style.display = 'flex';
    }

    function switchToLogin() {
      document.getElementById('signupFormOverlay').style.display = 'none';
      document.getElementById('loginFormOverlay').style.display = 'flex';
    }

    // Close login form
    const loginFormClose = document.getElementById('loginFormClose');
    const loginFormOverlay = document.getElementById('loginFormOverlay');

    if (loginFormClose) {
      loginFormClose.addEventListener('click', function() {
        loginFormOverlay.style.display = 'none';
        document.body.style.overflow = 'auto';
      });
    }

    // Close signup form
    const signupFormClose = document.getElementById('signupFormClose');
    const signupFormOverlay = document.getElementById('signupFormOverlay');

    if (signupFormClose) {
      signupFormClose.addEventListener('click', function() {
        signupFormOverlay.style.display = 'none';
        document.body.style.overflow = 'auto';
      });
    }

    // Close forms when clicking overlay
    if (loginFormOverlay) {
      loginFormOverlay.addEventListener('click', function(e) {
        if (e.target === loginFormOverlay) {
          loginFormOverlay.style.display = 'none';
          document.body.style.overflow = 'auto';
        }
      });
    }

    if (signupFormOverlay) {
      signupFormOverlay.addEventListener('click', function(e) {
        if (e.target === signupFormOverlay) {
          signupFormOverlay.style.display = 'none';
          document.body.style.overflow = 'auto';
        }
      });
    }


    // Close login popup
    if (loginPopupClose) {
      loginPopupClose.addEventListener('click', function() {
        loginPopupOverlay.style.display = 'none';
        document.body.style.overflow = 'auto';
      });
    }

    // Close popup when clicking overlay (outside popup content)
    loginPopupOverlay.addEventListener('click', function(e) {
      if (e.target === loginPopupOverlay) {
        loginPopupOverlay.style.display = 'none';
        document.body.style.overflow = 'auto';
      }
    });

    // Close popup with Escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && loginPopupOverlay.style.display === 'flex') {
        loginPopupOverlay.style.display = 'none';
        document.body.style.overflow = 'auto';
      }
    });

    // Enhanced Escape key handling for all popups
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        if (loginPopupOverlay.style.display === 'flex') {
          loginPopupOverlay.style.display = 'none';
          document.body.style.overflow = 'auto';
        }
        if (loginFormOverlay.style.display === 'flex') {
          loginFormOverlay.style.display = 'none';
          document.body.style.overflow = 'auto';
        }
        if (signupFormOverlay.style.display === 'flex') {
          signupFormOverlay.style.display = 'none';
          document.body.style.overflow = 'auto';
        }
      }
    });


    // Login Alert System
    document.addEventListener('DOMContentLoaded', function() {
        const loginAlert = document.getElementById('loginAlert');
        
        if (loginAlert) {
            // Show the alert with animation
            setTimeout(() => {
                loginAlert.classList.add('show');
            }, 100);
            
            // Auto-hide after 3 seconds
            setTimeout(() => {
                hideAlert();
            }, 3000);
        }
    });

    function hideAlert() {
        const loginAlert = document.getElementById('loginAlert');
        if (loginAlert) {
            loginAlert.classList.remove('show');
            // Remove the element after animation completes
            setTimeout(() => {
                loginAlert.remove();
            }, 400);
        }
    }

    function closeAlert() {
        hideAlert();
    }




    document.getElementById('loginForm').addEventListener('submit', function(e) {
    const email = this.querySelector('input[name="email"]').value.trim();
    const password = this.querySelector('input[name="password"]').value.trim();
    
    if (!email || !password) {
        e.preventDefault();
        showInlineAlert('Please fill in all fields.', 'error');
        return;
    }
    
    if (!isValidEmail(email)) {
        e.preventDefault();
        showInlineAlert('Please enter a valid email address.', 'error');
        return;
    }
    });

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function showInlineAlert(message, type) {
        // Remove any existing alerts
        const existingAlert = document.querySelector('.login-alert');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        // Create new alert
        const alert = document.createElement('div');
        alert.className = `login-alert ${type}`;
        alert.innerHTML = `
            <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'}"></i>
            <div class="alert-content">${message}</div>
            <button class="close-alert" onclick="closeAlert()">
                <i class="bi bi-x"></i>
            </button>
        `;
        
        document.body.appendChild(alert);
        
        setTimeout(() => {
            alert.classList.add('show');
        }, 100);
        
        setTimeout(() => {
            hideAlert();
        }, 4000);
    }

  //================================= Profile Section functions ========================//
// ===================== Profile Section Toggle ===================== //
function toggleProfileSection() {
    const profile = document.getElementById("profile-section");
    const mainContent = document.getElementById("mainContent");

    if (!profile || !mainContent) return;

    if (profile.classList.contains("d-none")) {
        // Show profile, hide main content
        profile.classList.remove("d-none");
        mainContent.style.display = "none"; // hide main content
        window.scrollTo({ top: 0, behavior: "smooth" });
    } else {
        // Hide profile, show main content
        profile.classList.add("d-none");
        mainContent.style.display = "block"; // show main content
    }
}

// Close profile when clicking outside
document.addEventListener("click", function(event) {
    const profileSection = document.getElementById("profile-section");
    const mainContent = document.getElementById("mainContent");
    const profileIcon = event.target.closest("#profileIcon");
    const clickedInsideProfile = event.target.closest("#profile-section");

    if (!profileSection || !mainContent) return;

    // Only hide profile if visible and click is outside
    if (!profileSection.classList.contains("d-none")) {
        if (!profileIcon && !clickedInsideProfile) {
            profileSection.classList.add("d-none");
            mainContent.style.display = "block"; // restore main content
        }
    }
});



// ===================== Personal Info Edit Toggle ===================== //
function toggleEdit(section) {
    const form = document.getElementById(section + 'Form');
    const inputs = form.querySelectorAll('input');
    const controls = document.getElementById(section + 'Controls');

    if (inputs[0].disabled) {
        // Enable editing (except email)
        inputs.forEach(input => {
            if (input.name !== 'email') input.disabled = false;
        });
        controls.style.display = 'block';
    } else {
        // Disable editing
        inputs.forEach(input => input.disabled = true);
        controls.style.display = 'none';
    }
}

function cancelEdit(section) {
    const form = document.getElementById(section + 'Form');
    const inputs = form.querySelectorAll('input');
    const controls = document.getElementById(section + 'Controls');

    form.reset();
    inputs.forEach(input => input.disabled = true);
    controls.style.display = 'none';
}

// ===================== Password Section Toggle ===================== //
function togglePasswordSection() {
    const section = document.getElementById('passwordSection');
    section.classList.toggle('show');

    if (!section.classList.contains('show')) {
        document.getElementById('passwordForm').reset();
    }
}

// Password Form Validation
document.addEventListener('DOMContentLoaded', function () {
    const passwordForm = document.getElementById('passwordForm');
    if (passwordForm) {
        passwordForm.addEventListener('submit', function (e) {
            const newPassword = passwordForm.querySelector('input[name="new_password"]').value;
            const confirmPassword = passwordForm.querySelector('input[name="confirm_password"]').value;

            if (newPassword !== confirmPassword) {
                e.preventDefault();
                showCustomAlert('New passwords do not match!', 'error');
                return false;
            }

            if (newPassword.length < 6) {
                e.preventDefault();
                showCustomAlert('Password must be at least 6 characters long!', 'error');
                return false;
            }
        });
    }
});

// ===================== Address Section Toggle ===================== //
function toggleAddressForm() {
    const form = document.getElementById('addressForm');
    const toggleBtn = document.querySelector('[onclick="toggleAddressForm()"]');

    if (form.style.display !== 'none') {
        form.style.display = 'none';
        toggleBtn.innerHTML = '<i class="bi bi-plus-circle"></i> Add New';
    } else {
        form.style.display = 'block';
        toggleBtn.innerHTML = '<i class="bi bi-x-circle"></i> Cancel';
    }
}

// Delete Address
function deleteAddress(addressId) {
    if (confirm('Are you sure you want to delete this address?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'delete_address.php';

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'address_id';
        input.value = addressId;

        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}

// Delete Account
function deleteAccount() {
    const password = prompt('Enter your password to confirm account deletion:');

    if (password) {
        if (confirm('Are you absolutely sure? This action cannot be undone.')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'delete_account.php';

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'password';
            input.value = password;

            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    }
}

// ===================== Alerts ===================== //
// Auto-hide default alerts
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
        alert.style.opacity = '0';
        alert.style.transition = 'opacity 0.5s ease';
        setTimeout(() => alert.remove(), 500);
    });
}, 5000);

// Dismiss Alert manually
function dismissAlert(alertElement) {
    if (alertElement) {
        alertElement.style.transition = 'opacity 0.5s ease-out';
        alertElement.style.opacity = '0';
        setTimeout(() => alertElement.remove(), 500);
    }
}

// Show Custom Alert
function showCustomAlert(message, type = 'success', duration = 3000) {
    // Remove existing alert
    const existingAlert = document.getElementById('profile-alert');
    if (existingAlert) existingAlert.remove();

    const alertDiv = document.createElement('div');
    alertDiv.id = 'profile-alert';
    alertDiv.className = `alert ${type}`;
    const icon = type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill';

    alertDiv.innerHTML = `
        <i class="bi bi-${icon}"></i>
        ${message}
        <button class="alert-close-btn" onclick="dismissAlert(this.parentElement)">&times;</button>
    `;

    const profileContainer = document.querySelector('.profile-container');
    if (profileContainer) {
        profileContainer.insertBefore(alertDiv, profileContainer.firstChild);

        setTimeout(() => dismissAlert(alertDiv), duration);
    }
}

// Prevent form resubmission on page refresh
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
