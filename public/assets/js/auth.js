document.addEventListener('DOMContentLoaded', function() {
    // Initialize password visibility toggle if it exists
    const passwordToggle = document.querySelector('.password-toggle');
    if (passwordToggle) {
        passwordToggle.addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle icon
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }
    
    // Form validation
    const authForm = document.querySelector('.auth-form');
    if (authForm) {
        authForm.addEventListener('submit', function(event) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            let isValid = true;
            
            // Simple email validation
            if (emailInput && !isValidEmail(emailInput.value)) {
                showInputError(emailInput, 'Please enter a valid email address');
                isValid = false;
            } else if (emailInput) {
                clearInputError(emailInput);
            }
            
            // Password validation (at least 6 characters)
            if (passwordInput && passwordInput.value.length < 6) {
                showInputError(passwordInput, 'Password must be at least 6 characters');
                isValid = false;
            } else if (passwordInput) {
                clearInputError(passwordInput);
            }
            
            if (!isValid) {
                event.preventDefault();
            }
        });
    }
});

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function showInputError(inputElement, message) {
    // Clear any existing error
    clearInputError(inputElement);
    
    // Create error message element
    const errorElement = document.createElement('div');
    errorElement.className = 'input-error';
    errorElement.textContent = message;
    
    // Insert error after input's parent (the input-with-icon div)
    const parentElement = inputElement.closest('.form-group');
    parentElement.appendChild(errorElement);
    
    // Add error class to input
    inputElement.classList.add('input-error-border');
}

function clearInputError(inputElement) {
    const parentElement = inputElement.closest('.form-group');
    const errorElement = parentElement.querySelector('.input-error');
    
    if (errorElement) {
        parentElement.removeChild(errorElement);
    }
    
    inputElement.classList.remove('input-error-border');
}
