/**
 * Test Suite JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeTestSuite();
});

function initializeTestSuite() {
    // Initialize file upload preview
    initializeFileUpload();
    
    // Initialize form validation
    initializeFormValidation();
    
    // Initialize search functionality
    initializeSearch();
    
    // Initialize modals
    initializeModals();
}

/**
 * Initialize file upload preview functionality
 */
function initializeFileUpload() {
    const fileInput = document.getElementById('files');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const fileList = document.getElementById('file-list');
            if (!fileList) return;
            
            fileList.innerHTML = '';
            
            if (e.target.files.length > 0) {
                const header = document.createElement('div');
                header.className = 'file-list-header';
                header.innerHTML = '<strong>Selected Files:</strong>';
                fileList.appendChild(header);
                
                for (let i = 0; i < e.target.files.length; i++) {
                    const file = e.target.files[i];
                    const fileItem = document.createElement('div');
                    fileItem.className = 'file-item';
                    
                    // Get file icon based on type
                    const iconClass = getFileIconClass(file.name);
                    
                    fileItem.innerHTML = `
                        <i class="${iconClass}"></i>
                        <span>${file.name}</span>
                        <span class="file-size">(${formatFileSize(file.size)})</span>
                    `;
                    fileList.appendChild(fileItem);
                }
            }
        });
    }
}

/**
 * Get appropriate icon class for file type
 */
function getFileIconClass(fileName) {
    const extension = fileName.toLowerCase().split('.').pop();
    
    switch (extension) {
        case 'pdf':
            return 'fas fa-file-pdf';
        case 'docx':
        case 'doc':
            return 'fas fa-file-word';
        case 'txt':
            return 'fas fa-file-alt';
        case 'jpg':
        case 'jpeg':
        case 'png':
            return 'fas fa-file-image';
        default:
            return 'fas fa-file';
    }
}

/**
 * Format file size for display
 */
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

/**
 * Initialize form validation
 */
function initializeFormValidation() {
    const forms = document.querySelectorAll('.testsuite-form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const nameInput = form.querySelector('#name');
            if (nameInput) {
                const name = nameInput.value.trim();
                
                if (!name) {
                    e.preventDefault();
                    showNotification('error', 'Please enter a suite name');
                    nameInput.focus();
                    return;
                }
                
                if (name.length < 3) {
                    e.preventDefault();
                    showNotification('error', 'Suite name must be at least 3 characters long');
                    nameInput.focus();
                    return;
                }
                
                if (name.length > 100) {
                    e.preventDefault();
                    showNotification('error', 'Suite name must be less than 100 characters');
                    nameInput.focus();
                    return;
                }
                
                // Validate JSON fields
                const expectedResult = form.querySelector('#expected_result');
                const actualResult = form.querySelector('#actual_result');
                
                if (expectedResult && expectedResult.value.trim()) {
                    try {
                        JSON.parse(expectedResult.value.trim());
                    } catch (error) {
                        e.preventDefault();
                        showNotification('error', 'Expected Result must be valid JSON');
                        expectedResult.focus();
                        return;
                    }
                }
                
                if (actualResult && actualResult.value.trim()) {
                    try {
                        JSON.parse(actualResult.value.trim());
                    } catch (error) {
                        e.preventDefault();
                        showNotification('error', 'Actual Result must be valid JSON');
                        actualResult.focus();
                        return;
                    }
                }
            }
        });
    });
}

/**
 * Initialize search functionality
 */
function initializeSearch() {
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        let searchTimeout;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                // Auto-submit search after 500ms of no typing
                if (this.value.length > 2 || this.value.length === 0) {
                    this.closest('form').submit();
                }
            }, 500);
        });
    }
}

/**
 * Initialize modal functionality
 */
function initializeModals() {
    // Close modals when clicking outside
    window.addEventListener('click', function(event) {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
    });
    
    // Close modals when clicking X
    const closeButtons = document.querySelectorAll('.close');
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) {
                modal.style.display = 'none';
            }
        });
    });
}

/**
 * Confirm delete test suite
 */
function confirmDelete(suiteId, suiteName) {
    const modal = document.getElementById('deleteModal');
    const suiteNameSpan = document.getElementById('suiteNameToDelete');
    const deleteForm = document.getElementById('deleteForm');
    
    if (modal && suiteNameSpan && deleteForm) {
        suiteNameSpan.textContent = suiteName;
        deleteForm.action = `${getBasePath()}/testsuite/delete/${suiteId}`;
        modal.style.display = 'block';
    }
}

/**
 * Close delete modal
 */
function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

/**
 * Confirm delete file
 */
function confirmDeleteFile(suiteId, fileId, fileName) {
    const modal = document.getElementById('deleteFileModal');
    const fileNameSpan = document.getElementById('fileNameToDelete');
    const deleteForm = document.getElementById('deleteFileForm');
    
    if (modal && fileNameSpan && deleteForm) {
        fileNameSpan.textContent = fileName;
        deleteForm.action = `${getBasePath()}/testsuite/deleteFile/${suiteId}/${fileId}`;
        modal.style.display = 'block';
    }
}

/**
 * Close delete file modal
 */
function closeDeleteFileModal() {
    const modal = document.getElementById('deleteFileModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

/**
 * Show notification message
 */
function showNotification(type, message) {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    // Create notification container if it doesn't exist
    let container = document.querySelector('.notification-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'notification-container';
        document.body.appendChild(container);
    }
    
    // Create notification
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-message">${message}</span>
            <button class="notification-close">&times;</button>
        </div>
    `;
    
    container.appendChild(notification);
    
    // Add close functionality
    const closeButton = notification.querySelector('.notification-close');
    closeButton.addEventListener('click', function() {
        notification.remove();
    });
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}

/**
 * Get base path from meta tag or default
 */
function getBasePath() {
    const metaTag = document.querySelector('meta[name="base-path"]');
    return metaTag ? metaTag.getAttribute('content') : '';
}

/**
 * Validate file upload
 */
function validateFileUpload(files) {
    const allowedTypes = ['pdf', 'docx', 'doc', 'txt', 'jpg', 'jpeg', 'png'];
    const maxSize = 10 * 1024 * 1024; // 10MB
    const errors = [];
    
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        const extension = file.name.toLowerCase().split('.').pop();
        
        // Check file type
        if (!allowedTypes.includes(extension)) {
            errors.push(`File "${file.name}" has an unsupported type. Allowed types: ${allowedTypes.join(', ')}`);
        }
        
        // Check file size
        if (file.size > maxSize) {
            errors.push(`File "${file.name}" is too large. Maximum size is 10MB.`);
        }
    }
    
    return errors;
}

/**
 * Handle file upload form submission
 */
function handleFileUpload(form) {
    const fileInput = form.querySelector('input[type="file"]');
    if (!fileInput || !fileInput.files.length) {
        showNotification('error', 'Please select at least one file to upload');
        return false;
    }
    
    const errors = validateFileUpload(fileInput.files);
    if (errors.length > 0) {
        showNotification('error', errors.join('; '));
        return false;
    }
    
    return true;
}

/**
 * Initialize file upload form validation
 */
function initializeFileUploadValidation() {
    const uploadForm = document.querySelector('.upload-form');
    if (uploadForm) {
        uploadForm.addEventListener('submit', function(e) {
            if (!handleFileUpload(this)) {
                e.preventDefault();
            }
        });
    }
}

// Initialize file upload validation when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeFileUploadValidation();
});

/**
 * Add loading state to buttons
 */
function setButtonLoading(button, isLoading) {
    if (isLoading) {
        button.disabled = true;
        button.dataset.originalText = button.textContent;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
    } else {
        button.disabled = false;
        if (button.dataset.originalText) {
            button.textContent = button.dataset.originalText;
            delete button.dataset.originalText;
        }
    }
}

/**
 * Add loading state to form submission
 */
function initializeFormLoading() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                setButtonLoading(submitButton, true);
            }
        });
    });
}

// Initialize form loading states
document.addEventListener('DOMContentLoaded', function() {
    initializeFormLoading();
}); 