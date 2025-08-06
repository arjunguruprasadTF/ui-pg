// public/assets/js/user.js
document.addEventListener('DOMContentLoaded', function() {
    console.log('User page scripts loaded');
    
    // Remove any existing event listeners from delete links
    const deleteLinks = document.querySelectorAll('a[href*="/user/delete"]');
    
    deleteLinks.forEach(link => {
        // Remove existing click listeners
        const newLink = link.cloneNode(true);
        link.parentNode.replaceChild(newLink, link);
        
        // Add single, direct click handler
        newLink.onclick = function() {
            if (confirm('Are you sure you want to delete this user?')) {
                return true; // Allow the link to proceed
            } else {
                return false; // Stop the link from proceeding
            }
        };
    });

    // Basic form validation
    const userForms = document.querySelectorAll('.user-form');
    userForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const nameInput = form.querySelector('input[name="name"]');
            if (!nameInput || !nameInput.value.trim()) {
                e.preventDefault();
                alert('Name cannot be empty');
            }
        });
    });
});