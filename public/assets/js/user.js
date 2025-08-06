// public/assets/js/user.js
document.addEventListener('DOMContentLoaded', function() {
    console.log('User page scripts loaded');
    
    // Example: Form validation
    const userForms = document.querySelectorAll('.user-form');
    userForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            // Basic validation example
            const nameInput = form.querySelector('input[name="name"]');
            if (!nameInput.value.trim()) {
                e.preventDefault();
                alert('Name cannot be empty');
            }
        });
    });
});