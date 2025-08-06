/**
 * Prompt management JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize any components that need JavaScript functionality
    initializeDeleteConfirmation();
    initializeFormValidation();
});

/**
 * Initialize delete confirmation modal functionality
 */
function initializeDeleteConfirmation() {
    const deleteButtons = document.querySelectorAll('.action-button.delete');
    const deleteModal = document.getElementById('deleteModal');
    
    if (!deleteButtons.length || !deleteModal) return;
    
    const promptNameSpan = document.getElementById('promptName');
    const closeButton = document.querySelector('.close');
    const cancelButton = document.getElementById('cancelDelete');
    const confirmButton = document.getElementById('confirmDelete');
    let promptIdToDelete = null;
    
    // Show delete confirmation modal
    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            promptIdToDelete = this.dataset.id;
            promptNameSpan.textContent = this.dataset.name;
            deleteModal.style.display = 'block';
        });
    });
    
    // Close modal when clicking the X
    if (closeButton) {
        closeButton.addEventListener('click', function() {
            deleteModal.style.display = 'none';
        });
    }
    
    // Close modal when clicking Cancel
    if (cancelButton) {
        cancelButton.addEventListener('click', function() {
            deleteModal.style.display = 'none';
        });
    }
    
    // Close modal when clicking outside of it
    window.addEventListener('click', function(event) {
        if (event.target === deleteModal) {
            deleteModal.style.display = 'none';
        }
    });
    
    // Handle delete confirmation
    if (confirmButton) {
        confirmButton.addEventListener('click', function() {
            if (promptIdToDelete) {
                // Send delete request
                const formData = new FormData();
                formData.append('id', promptIdToDelete);
                
                const basePath = document.querySelector('meta[name="base-path"]').getAttribute('content') || '';
                
                fetch(`${basePath}/prompt/delete`, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Reload the page to show updated list
                        window.location.reload();
                    } else {
                        showNotification('error', data.message || 'An error occurred');
                        deleteModal.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('error', 'An error occurred while trying to delete the prompt');
                    deleteModal.style.display = 'none';
                });
            }
        });
    }
}

/**
 * Initialize form validation for add/edit forms
 */
function initializeFormValidation() {
    const promptForm = document.getElementById('promptForm');
    
    if (!promptForm) return;
    
    promptForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Clear previous errors
        document.querySelectorAll('.form-error').forEach(el => {
            el.textContent = '';
        });
        
        // Get form data
        const formData = new FormData(promptForm);
        
        // Validate form
        let isValid = true;
        
        if (!formData.get('name').trim()) {
            document.getElementById('nameError').textContent = 'Prompt name is required';
            isValid = false;
        }
        
        if (!formData.get('client_id')) {
            document.getElementById('clientError').textContent = 'Client is required';
            isValid = false;
        }
        
        if (!formData.get('instructions').trim()) {
            document.getElementById('instructionsError').textContent = 'Instructions are required';
            isValid = false;
        }
        
        if (!isValid) {
            return;
        }
        
        // Submit form
        const basePath = document.querySelector('meta[name="base-path"]').getAttribute('content') || '';
        
        fetch(`${basePath}/prompt/save`, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Redirect to prompts list
                window.location.href = `${basePath}/prompt`;
            } else {
                showNotification('error', data.message || 'An error occurred');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'An error occurred while trying to save the prompt');
        });
    });
    
    // Handle cancel button
    const cancelButton = document.getElementById('cancelButton');
    if (cancelButton) {
        cancelButton.addEventListener('click', function() {
            const basePath = document.querySelector('meta[name="base-path"]').getAttribute('content') || '';
            window.location.href = `${basePath}/prompt`;
        });
    }
}

/**
 * Show a notification message
 * @param {string} type - The type of notification (success, error, info)
 * @param {string} message - The message to display
 */
function showNotification(type, message) {
    // Check if notification container exists, if not create it
    let notificationContainer = document.querySelector('.notification-container');
    
    if (!notificationContainer) {
        notificationContainer = document.createElement('div');
        notificationContainer.className = 'notification-container';
        document.body.appendChild(notificationContainer);
    }
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-message">${message}</span>
            <button class="notification-close">&times;</button>
        </div>
    `;
    
    // Add to container
    notificationContainer.appendChild(notification);
    
    // Add close button functionality
    const closeButton = notification.querySelector('.notification-close');
    closeButton.addEventListener('click', function() {
        notification.remove();
    });
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.remove();
    }, 5000);
}
