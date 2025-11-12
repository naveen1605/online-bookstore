// Cart Management Functions
function refreshCartCount() {
    const cartData = retrieveCartItems();
    const countElement = document.getElementById('cartCounter');
    if (countElement) {
        countElement.textContent = cartData.length;
    }
}

function retrieveCartItems() {
    const savedCart = localStorage.getItem('bookstore_cart');
    return savedCart ? JSON.parse(savedCart) : [];
}

function storeCartItems(items) {
    localStorage.setItem('bookstore_cart', JSON.stringify(items));
    refreshCartCount();
}

function insertItemToCart(bookId, bookName, bookCost, bookImg) {
    const cartData = retrieveCartItems();
    cartData.push({
        id: bookId,
        name: bookName,
        cost: parseFloat(bookCost),
        img: bookImg,
        qty: 1
    });
    storeCartItems(cartData);
    
    displayAlert('Item added to cart successfully', 'success');
}

function deleteItemFromCart(index) {
    const cartData = retrieveCartItems();
    cartData.splice(index, 1);
    storeCartItems(cartData);
    
    if (typeof renderCartPage === 'function') {
        renderCartPage();
    }
}

function modifyQuantity(index, newQuantity) {
    if (newQuantity < 1) return;
    
    const cartData = retrieveCartItems();
    if (cartData[index]) {
        cartData[index].qty = newQuantity;
        storeCartItems(cartData);
        
        if (typeof renderCartPage === 'function') {
            renderCartPage();
        }
    }
}

function emptyCart() {
    if (confirm('Remove all items from your cart?')) {
        localStorage.removeItem('bookstore_cart');
        refreshCartCount();
        
        if (typeof renderCartPage === 'function') {
            renderCartPage();
        }
    }
}

// Form Validation Functions
function isValidEmail(email) {
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return pattern.test(email);
}

function isValidUsername(username) {
    const pattern = /^[a-zA-Z0-9_]{3,20}$/;
    return pattern.test(username);
}

function isValidPassword(password) {
    return password.length >= 6;
}

function displayError(fieldId, errorMsg) {
    const errorElement = document.getElementById(fieldId + 'Err');
    if (errorElement) {
        errorElement.textContent = errorMsg;
        errorElement.classList.add('visible');
    }
}

function hideError(fieldId) {
    const errorElement = document.getElementById(fieldId + 'Err');
    if (errorElement) {
        errorElement.textContent = '';
        errorElement.classList.remove('visible');
    }
}

function hideAllErrors() {
    const errorElements = document.querySelectorAll('.validation-error');
    errorElements.forEach(el => {
        el.textContent = '';
        el.classList.remove('visible');
    });
}

// Login Form Validation
function checkLoginForm(event) {
    event.preventDefault();
    hideAllErrors();
    
    const username = document.getElementById('loginUser').value.trim();
    const password = document.getElementById('loginPass').value;
    
    let formValid = true;
    
    if (!username) {
        displayError('loginUser', 'Username is required');
        formValid = false;
    } else if (!isValidUsername(username)) {
        displayError('loginUser', 'Username must be 3-20 characters (letters, numbers, underscore)');
        formValid = false;
    }
    
    if (!password) {
        displayError('loginPass', 'Password is required');
        formValid = false;
    } else if (!isValidPassword(password)) {
        displayError('loginPass', 'Password must be at least 6 characters');
        formValid = false;
    }
    
    if (formValid) {
        document.getElementById('loginFormElement').submit();
    }
    
    return false;
}

// Registration Form Validation
function checkRegisterForm(event) {
    event.preventDefault();
    hideAllErrors();
    
    const fullname = document.getElementById('regName').value.trim();
    const username = document.getElementById('regUser').value.trim();
    const email = document.getElementById('regEmail').value.trim();
    const password = document.getElementById('regPass').value;
    const confirmPass = document.getElementById('regConfirm').value;
    
    let formValid = true;
    
    if (!fullname || fullname.length < 3) {
        displayError('regName', 'Full name must be at least 3 characters');
        formValid = false;
    }
    
    if (!username) {
        displayError('regUser', 'Username is required');
        formValid = false;
    } else if (!isValidUsername(username)) {
        displayError('regUser', 'Username must be 3-20 characters (letters, numbers, underscore)');
        formValid = false;
    }
    
    if (!email) {
        displayError('regEmail', 'Email is required');
        formValid = false;
    } else if (!isValidEmail(email)) {
        displayError('regEmail', 'Please enter a valid email address');
        formValid = false;
    }
    
    if (!password) {
        displayError('regPass', 'Password is required');
        formValid = false;
    } else if (!isValidPassword(password)) {
        displayError('regPass', 'Password must be at least 6 characters');
        formValid = false;
    }
    
    if (!confirmPass) {
        displayError('regConfirm', 'Please confirm your password');
        formValid = false;
    } else if (password !== confirmPass) {
        displayError('regConfirm', 'Passwords do not match');
        formValid = false;
    }
    
    if (formValid) {
        document.getElementById('registerFormElement').submit();
    }
    
    return false;
}

// Real-time Field Validation
document.addEventListener('DOMContentLoaded', function() {
    // Update cart counter on page load
    refreshCartCount();
    
    // Add real-time validation
    const inputFields = document.querySelectorAll('.input-field');
    inputFields.forEach(input => {
        input.addEventListener('blur', function() {
            checkField(this);
        });
        
        input.addEventListener('input', function() {
            hideError(this.id);
        });
    });
});

function checkField(field) {
    const fieldId = field.id;
    const value = field.value.trim();
    
    switch(fieldId) {
        case 'loginUser':
        case 'regUser':
            if (!value) {
                displayError(fieldId, 'Username is required');
            } else if (!isValidUsername(value)) {
                displayError(fieldId, 'Username must be 3-20 characters (letters, numbers, underscore)');
            }
            break;
            
        case 'regEmail':
            if (!value) {
                displayError(fieldId, 'Email is required');
            } else if (!isValidEmail(value)) {
                displayError(fieldId, 'Please enter a valid email address');
            }
            break;
            
        case 'loginPass':
        case 'regPass':
            if (!value) {
                displayError(fieldId, 'Password is required');
            } else if (!isValidPassword(value)) {
                displayError(fieldId, 'Password must be at least 6 characters');
            }
            break;
            
        case 'regName':
            if (!value || value.length < 3) {
                displayError(fieldId, 'Full name must be at least 3 characters');
            }
            break;
    }
}

// Alert Notification System
function displayAlert(message, type = 'info') {
    const alertBox = document.createElement('div');
    alertBox.className = 'alert-notification alert-' + type;
    alertBox.textContent = message;
    alertBox.style.cssText = `
        position: fixed;
        top: 24px;
        right: 24px;
        padding: 16px 24px;
        background: ${type === 'success' ? '#34a853' : type === 'error' ? '#ea4335' : '#1a73e8'};
        color: white;
        border-radius: 4px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        font-weight: 500;
        animation: slideInRight 0.3s ease;
    `;
    
    document.body.appendChild(alertBox);
    
    setTimeout(() => {
        alertBox.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => alertBox.remove(), 300);
    }, 3000);
}

// Add CSS animations for notifications
const styleTag = document.createElement('style');
styleTag.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(styleTag);