function showError(elementId, message) {
    const element = document.getElementById(elementId);
    if (element) {
        element.textContent = message;
        element.style.display = 'block';
    }
}

function clearErrors() {
    document.querySelectorAll('.field-error').forEach(function(error) {
        error.textContent = '';
        error.style.display = 'none';
    });
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}



const registerForm = document.getElementById('registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', function(e) {
        clearErrors();
        let valid = true;

        const fullName = document.getElementById('full_name').value.trim();
        const email    = document.getElementById('email').value.trim();
        const phone    = document.getElementById('phone').value.trim();
        const province = document.getElementById('province').value;
        const password = document.getElementById('password').value;
        const confirm  = document.getElementById('confirm_password').value;

        if (fullName === '') {
            showError('nameError', 'Full name is required');
            valid = false;
        }
        if (email === '') {
            showError('emailError', 'Email is required');
            valid = false;
        } else if (!isValidEmail(email)) {
            showError('emailError', 'Please enter a valid email address');
            valid = false;
        }
        if (phone === '') {
            showError('phoneError', 'Phone number is required');
            valid = false;
        } else if (phone.length < 10) {
            showError('phoneError', 'Please enter a valid phone number');
            valid = false;
        }
        if (province === '') {
            showError('provinceError', 'Please select your province');
            valid = false;
        }
        if (password === '') {
            showError('passwordError', 'Password is required');
            valid = false;
        } else if (password.length < 6) {
            showError('passwordError', 'Password must be at least 6 characters');
            valid = false;
        }
        if (confirm === '') {
            showError('confirmError', 'Please confirm your password');
            valid = false;
        } else if (password !== confirm) {
            showError('confirmError', 'Passwords do not match');
            valid = false;
        }

        if (!valid) e.preventDefault();
    });
}



const loginForm = document.getElementById('loginForm');
if (loginForm) {
    loginForm.addEventListener('submit', function(e) {
        clearErrors();
        let valid = true;

        const email    = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;

        if (email === '') {
            showError('emailError', 'Email is required');
            valid = false;
        } else if (!isValidEmail(email)) {
            showError('emailError', 'Please enter a valid email address');
            valid = false;
        }
        if (password === '') {
            showError('passwordError', 'Password is required');
            valid = false;
        }

        if (!valid) e.preventDefault();
    });
}



const togglePassword = document.getElementById('togglePassword');
if (togglePassword) {
    togglePassword.addEventListener('click', function() {
        const input = document.getElementById('password');
        if (input.type === 'password') {
            input.type = 'text';
            this.textContent = 'Hide';
        } else {
            input.type = 'password';
            this.textContent = 'Show';
        }
    });
}

const toggleConfirm = document.getElementById('toggleConfirm');
if (toggleConfirm) {
    toggleConfirm.addEventListener('click', function() {
        const input = document.getElementById('confirm_password');
        if (input.type === 'password') {
            input.type = 'text';
            this.textContent = 'Hide';
        } else {
            input.type = 'password';
            this.textContent = 'Show';
        }
    });
}



const searchInput = document.querySelector('.search-form input');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        this.style.borderColor = this.value.length > 0 ? '#2563EB' : '#E2E8F0';
    });
}



const buyBtn = document.querySelector('.btn-buy-now');
if (buyBtn && buyBtn.href && buyBtn.href.includes('checkout.php')) {
    buyBtn.addEventListener('click', function(e) {
        const confirmed = confirm('Are you sure you want to proceed to checkout?');
        if (!confirmed) e.preventDefault();
    });
}

const checkoutForm = document.getElementById('checkoutForm');
if (checkoutForm) {

    
    document.querySelectorAll('.payment-option').forEach(function(option) {
        option.addEventListener('click', function() {

            
            document.querySelectorAll('.payment-option').forEach(function(opt) {
                opt.classList.remove('selected');
            });

           
            this.classList.add('selected');

            // Step 3 — Check the radio button
            const radio = this.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;

            // Step 4 — Hide all payment detail boxes
            const bankingDetails  = document.getElementById('bankingDetails');
            const snapscanDetails = document.getElementById('snapscanDetails');
            const cardDetails     = document.getElementById('cardDetails');
            const codDetails      = document.getElementById('codDetails');

            if (bankingDetails)  bankingDetails.style.display  = 'none';
            if (snapscanDetails) snapscanDetails.style.display = 'none';
            if (cardDetails)     cardDetails.style.display     = 'none';
            if (codDetails)      codDetails.style.display      = 'none';

            
            const value = this.getAttribute('data-value');

            if (value === 'Manual EFT') {
                if (bankingDetails) bankingDetails.style.display = 'block';
            } else if (value === 'SnapScan') {
                if (snapscanDetails) snapscanDetails.style.display = 'block';
            } else if (value === 'PayFast' || value === 'Ozow') {
                if (cardDetails) cardDetails.style.display = 'block';
            } else if (value === 'Cash on Delivery') {
                if (codDetails) codDetails.style.display = 'block';
            }

        });
    });

  
    checkoutForm.addEventListener('submit', function(e) {
        clearErrors();
        let valid = true;

        const address = document.getElementById('delivery_address').value.trim();
        const payment = document.querySelector('input[name="payment_method"]:checked');

        // Validate address
        if (address === '') {
            showError('addressError', 'Please enter your delivery address');
            valid = false;
        } else if (address.length < 10) {
            showError('addressError', 'Please enter a complete delivery address');
            valid = false;
        }

      
        if (!payment) {
            showError('paymentError', 'Please select a payment method');
            valid = false;
        }

        
        if (payment && (payment.value === 'PayFast' || payment.value === 'Ozow')) {
            const cardNumber = document.getElementById('card_number');
            const cardExpiry = document.getElementById('card_expiry');
            const cardCvv    = document.getElementById('card_cvv');
            const cardType   = document.getElementById('card_type');

            if (cardNumber && cardNumber.value.replace(/\s/g, '').length < 16) {
                showError('cardNumberError', 'Please enter a valid 16-digit card number');
                valid = false;
            }
            if (cardExpiry && cardExpiry.value === '') {
                showError('cardExpiryError', 'Please enter card expiry date');
                valid = false;
            }
            if (cardCvv && cardCvv.value.length < 3) {
                showError('cardCvvError', 'Please enter a valid CVV');
                valid = false;
            }
            if (cardType && cardType.value === '') {
                showError('cardTypeError', 'Please select card type');
                valid = false;
            }
        }

        // If valid show confirmation
        if (valid) {
            const confirmed = confirm(
                'Are you sure you want to place this order?\n\n' +
                'Payment Method: ' + (payment ? payment.value : '') + '\n' +
                'This action cannot be undone.'
            );
            if (!confirmed) e.preventDefault();
        } else {
            e.preventDefault();
        }
    });

    // Card number auto-format — adds space every 4 digits
    const cardNumberInput = document.getElementById('card_number');
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
            this.value = value.substring(0, 19);
        });
    }

    // CVV — numbers only max 4 digits
    const cvvInput = document.getElementById('card_cvv');
    if (cvvInput) {
        cvvInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').substring(0, 4);
        });
    }
}


const progressSteps = document.querySelectorAll('.progress-step');
if (progressSteps.length > 0) {

    progressSteps.forEach(function(step, index) {
        setTimeout(function() {
            step.classList.add('visible');
        }, index * 300);
    });

    document.querySelectorAll('.progress-line').forEach(function(line, index) {
        setTimeout(function() {
            if (line.classList.contains('completed')) {
                line.classList.add('animated');
            }
        }, (index + 1) * 300);
    });

    // Auto refresh every 60 seconds
    setTimeout(function() {
        location.reload();
    }, 60000);
}


const chatMessages = document.getElementById('chatMessages');
if (chatMessages) {
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

