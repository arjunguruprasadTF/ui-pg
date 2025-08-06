document.addEventListener('DOMContentLoaded', function() {
    initializeSecretHandlers();
    initializeAddClientModal();
    initializeRequestLogs();
});

function initializeRequestLogs() {
    // Initialize tooltips for comments
    const commentsPreview = document.querySelectorAll('.comments-preview');
    if (commentsPreview) {
        commentsPreview.forEach(preview => {
            preview.addEventListener('mouseenter', function() {
                const tooltip = this.querySelector('.comments-tooltip');
                
                // Position the tooltip to ensure it's visible within the viewport
                const rect = tooltip.getBoundingClientRect();
                if (rect.left < 0) {
                    tooltip.style.left = '0';
                    tooltip.style.transform = 'translateY(-100%)';
                }
                
                if (rect.right > window.innerWidth) {
                    tooltip.style.left = 'auto';
                    tooltip.style.right = '0';
                    tooltip.style.transform = 'translateY(-100%)';
                }
            });
        });
    }
    
    // Auto-submit filter form when select values change
    const filterSelects = document.querySelectorAll('#filterForm select');
    if (filterSelects) {
        filterSelects.forEach(select => {
            select.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        });
    }
}

function initializeAddClientModal() {
    const addClientBtn = document.getElementById('addClientBtn');
    const addClientModal = document.getElementById('addClientModal');
    const closeModal = document.querySelector('.close-modal');
    const cancelBtn = document.getElementById('cancelAddClient');
    const addClientForm = document.getElementById('addClientForm');
    
    // Open modal
    addClientBtn.addEventListener('click', function() {
        addClientModal.style.display = 'block';
    });
    
    // Close modal with X button
    closeModal.addEventListener('click', function() {
        addClientModal.style.display = 'none';
    });
    
    // Close modal with Cancel button
    cancelBtn.addEventListener('click', function() {
        addClientModal.style.display = 'none';
    });
    
    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target === addClientModal) {
            addClientModal.style.display = 'none';
        }
    });
    
    // Handle form submission
    addClientForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(addClientForm);
        
        fetch(BASE_PATH + '/home/addClient', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess(data.message || 'Client added successfully!');
                addClientModal.style.display = 'none';
                addClientForm.reset();
                
                // Reload the page to show the new client
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showError(data.message || 'Failed to add client.');
            }
        })
        .catch(error => {
            showError('An error occurred: ' + error.message);
        });
    });
}
function showError(message) {
    const errorPopup = document.getElementById('errorPopup');
    const errorMessage = document.getElementById('errorMessage');

    if (!errorPopup || !errorMessage) {
        alert(message); // Fallback to alert if popup elements don't exist
        return;
    }

    errorMessage.textContent = message;
    errorPopup.style.display = 'block';
    setTimeout(() => errorPopup.classList.add('show'), 10);
    
    setTimeout(() => {
        errorPopup.classList.remove('show');
        setTimeout(() => {
            errorPopup.style.display = 'none';
        }, 300);
    }, 3000);
}

function showSuccess(message) {
    // Check if success popup exists, if not create it
    let successPopup = document.getElementById('successPopup');
    
    if (!successPopup) {
        successPopup = document.createElement('div');
        successPopup.id = 'successPopup';
        successPopup.className = 'success-popup';
        
        const successContent = document.createElement('div');
        successContent.className = 'success-content';
        
        const successIcon = document.createElement('i');
        successIcon.className = 'fas fa-check-circle';
        
        const successMessage = document.createElement('span');
        successMessage.id = 'successMessage';
        
        successContent.appendChild(successIcon);
        successContent.appendChild(successMessage);
        successPopup.appendChild(successContent);
        
        document.body.appendChild(successPopup);
    }
    
    const successMessage = document.getElementById('successMessage');
    successMessage.textContent = message;
    
    successPopup.style.display = 'block';
    setTimeout(() => successPopup.classList.add('show'), 10);
    
    setTimeout(() => {
        successPopup.classList.remove('show');
        setTimeout(() => {
            successPopup.style.display = 'none';
        }, 300);
    }, 3000);
}

function initializeSecretHandlers() {
    // Toggle secret visibility
    document.querySelectorAll('.secret-toggle').forEach(toggle => {
        toggle.addEventListener('click', function() {
            const cell = this.closest('.secret-cell');
            const secretValue = cell.querySelector('.secret-value');
            const secretMask = cell.querySelector('.secret-mask');
            
            secretValue.classList.toggle('hidden');
            secretMask.classList.toggle('hidden');
            
            // Toggle icon between eye and eye-slash
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    });
    
    // Copy secret to clipboard
    document.querySelectorAll('.secret-copy').forEach(copyBtn => {
        copyBtn.addEventListener('click', function() {
            const cell = this.closest('.secret-cell');
            const secretValue = cell.querySelector('.secret-value').textContent;
            
            // Use the Clipboard API to copy text
            navigator.clipboard.writeText(secretValue)
                .then(() => {
                    showSuccess('Secret copied to clipboard!');
                })
                .catch(err => {
                    showError('Failed to copy: ' + err);
                });
        });
    });
}
