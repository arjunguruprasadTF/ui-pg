/**
 * Prompt management JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.action-button.delete');
    const confirmDeleteModal = document.getElementById('confirmDeleteModal');
    const confirmDeleteButton = document.getElementById('confirmDeleteButton');
    let promptIdToDelete = null;

    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Store the prompt ID and show the confirmation modal
            promptIdToDelete = this.dataset.id;
            confirmDeleteModal.style.display = 'block'; // Show the modal (adjust based on your modal implementation)
        });
    });

    confirmDeleteButton.addEventListener('click', function() {
        if (!promptIdToDelete) return;

        // Send the delete request after confirmation
        fetch(`/prompt/delete`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: promptIdToDelete })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Prompt deleted successfully.');
                location.reload();
            } else {
                alert('Failed to delete prompt.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the prompt.');
        })
        .finally(() => {
            // Hide the modal and reset the prompt ID
            confirmDeleteModal.style.display = 'none';
            promptIdToDelete = null;
        });
    });
    initializeFormValidation();
});

/**
 * Initialize form validation for add/edit forms
 */
function initializeFormValidation() {
    const promptForm = document.getElementById('promptForm');
    const saveButton = document.getElementById('saveButton');

    if (!promptForm) {
        console.error('Form with id "promptForm" not found.');
        return;
    }
    
    promptForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Disable the save button and show loading text
        saveButton.disabled = true;
        saveButton.textContent = 'Saving...';

        // Clear previous errors
        document.querySelectorAll('.form-error').forEach(el => {
            el.textContent = '';
        });
        
        // Get form data
        const formData = new FormData(promptForm);
        
        // Validate form
        let isValid = true;
        
        if (!formData.get('name') || !formData.get('name').trim()) {
            document.getElementById('nameError').textContent = 'Prompt name is required';
            isValid = false;
        }
        
        if (!formData.get('instructions') || !formData.get('instructions').trim()) {
            document.getElementById('instructionsError').textContent = 'Instructions are required';
            isValid = false;
        }
        
        if (!isValid) {
            console.error('Validation failed. Please fill in all required fields.');
            // Re-enable the save button and reset text
            saveButton.disabled = false;
            saveButton.textContent = 'Save Prompt';
            return;
        }
        
        // Submit form using the action attribute
        const actionUrl = promptForm.getAttribute('action');
        
        fetch(actionUrl, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success notification
                showNotification('success', data.message || 'Prompt saved successfully');
                
                // Redirect to prompts list
                setTimeout(() => {
                    const basePath = document.querySelector('meta[name="base-path"]').getAttribute('content') || '';
                    window.location.href = `${basePath}/prompt`;
                }, 2000); // Wait 2 seconds before redirecting
            } else {
                showNotification('error', data.message || 'An error occurred');
                saveButton.disabled = false;
                saveButton.textContent = 'Save Prompt'; // Revert button text
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'An error occurred while trying to save the prompt');
            saveButton.disabled = false;
            saveButton.textContent = 'Save Prompt'; // Revert button text
        })
        .finally(() => {
            // Only reset the button if the page is not redirecting
            if (!saveButton.disabled) {
                saveButton.disabled = false;
                saveButton.textContent = 'Save Prompt';
            }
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
