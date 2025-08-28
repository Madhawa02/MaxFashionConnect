    //==================================  Address =======================================//

// Store user data temporarily
let tempUserData = {};

// Modified signup form handler
document.getElementById('signupForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevent default form submission
    
    // Get form data
    const formData = new FormData(this);
    tempUserData = {
        first_name: formData.get('first_name'),
        last_name: formData.get('last_name'),
        email: formData.get('email'),
        phone: formData.get('phone'),
        password: formData.get('password'),
        confirm_password: formData.get('confirm_password')
    };
    
    // Basic validation
    if (tempUserData.password !== tempUserData.confirm_password) {
        alert('Passwords do not match!');
        return;
    }
    
    // Hide signup form and show address selection popup
    document.getElementById('signupFormOverlay').style.display = 'none';
    document.getElementById('addressSelectionOverlay').style.display = 'flex';
});

// Show address form
function showAddressForm() {
    // Populate hidden fields with user data
    document.getElementById('hiddenFirstName').value = tempUserData.first_name;
    document.getElementById('hiddenLastName').value = tempUserData.last_name;
    document.getElementById('hiddenEmail').value = tempUserData.email;
    document.getElementById('hiddenPhone').value = tempUserData.phone;
    document.getElementById('hiddenPassword').value = tempUserData.password;
    document.getElementById('hiddenConfirmPassword').value = tempUserData.confirm_password;
    
    // Hide address selection and show address form
    document.getElementById('addressSelectionOverlay').style.display = 'none';
    document.getElementById('addressFormOverlay').style.display = 'flex';
}

// Register without address
function registerWithoutAddress() {
    // Create a form and submit without address
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'signup.php';
    
    // Add all user data as hidden inputs
    Object.keys(tempUserData).forEach(key => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = tempUserData[key];
        form.appendChild(input);
    });
    
    // Add flag to indicate no address
    const noAddressInput = document.createElement('input');
    noAddressInput.type = 'hidden';
    noAddressInput.name = 'with_address';
    noAddressInput.value = '0';
    form.appendChild(noAddressInput);
    
    document.body.appendChild(form);
    form.submit();
}

// Go back to address selection
function goBackToAddressSelection() {
    document.getElementById('addressFormOverlay').style.display = 'none';
    document.getElementById('addressSelectionOverlay').style.display = 'flex';
}

// Close popup handlers
document.getElementById('addressSelectionClose').addEventListener('click', function() {
    document.getElementById('addressSelectionOverlay').style.display = 'none';
    // Show signup form again
    document.getElementById('signupFormOverlay').style.display = 'flex';
});

document.getElementById('addressFormClose').addEventListener('click', function() {
    document.getElementById('addressFormOverlay').style.display = 'none';
    // Show signup form again
    document.getElementById('signupFormOverlay').style.display = 'flex';
});

// Close popups when clicking outside
document.getElementById('addressSelectionOverlay').addEventListener('click', function(e) {
    if (e.target === this) {
        this.style.display = 'none';
        document.getElementById('signupFormOverlay').style.display = 'flex';
    }
});

document.getElementById('addressFormOverlay').addEventListener('click', function(e) {
    if (e.target === this) {
        this.style.display = 'none';
        document.getElementById('signupFormOverlay').style.display = 'flex';
    }
});
