<?php 
    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
?>

<div class="testsuite-details-container">
    <div class="dashboard-header">
        <h1 class="page-title"><?php echo htmlspecialchars($suite['name']); ?></h1>
        <div class="header-actions">

            <a href="<?php echo $basePath; ?>/testsuite/runs/<?php echo $suite['id']; ?>" class="button primary">
                <i class="fas fa-play"></i> View Runs
            </a>
            <a href="<?php echo $basePath; ?>/testsuite/edit/<?php echo $suite['id']; ?>" class="button secondary">
                <i class="fas fa-edit"></i> Edit Suite
            </a>
            <a href="<?php echo $basePath; ?>/testsuite" class="back-button">
                <i class="fas fa-arrow-left"></i> Back to Test Suites
            </a>
        </div>
    </div>
    <?php echo $breadcrumbs ?? ''; ?>

    <!-- Success/Error Messages -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success_message']; ?>
            <?php unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger">
            <?php echo $_SESSION['error_message']; ?>
            <?php unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>

    <!-- Suite Information -->
    <div class="suite-info-section">
        <div class="info-card">
            <div class="info-header">
                <h3>Suite Information</h3>
            </div>
            <div class="info-content">
                <?php if (!empty($suite['description'])): ?>
                    <div class="info-item">
                        <strong>Description:</strong>
                        <p><?php echo nl2br(htmlspecialchars($suite['description'])); ?></p>
                    </div>
                <?php endif; ?>
                
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Created:</strong>
                        <span><?php echo date('M j, Y \a\t g:i A', strtotime($suite['created_at'])); ?></span>
                    </div>
                    
                    <?php if ($suite['updated_at']): ?>
                        <div class="info-item">
                            <strong>Last Updated:</strong>
                            <span><?php echo date('M j, Y \a\t g:i A', strtotime($suite['updated_at'])); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="info-item">
                        <strong>Suite ID:</strong>
                        <span><?php echo $suite['id']; ?></span>
                    </div>
                    
                    <div class="info-item">
                        <strong>Total Files:</strong>
                        <span><?php echo count($files); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- File Upload Section -->
    <div class="file-upload-section">
        <div class="upload-card">
            <div class="upload-header">
                <h3>Upload Files</h3>
                <p>Upload multiple files to this test suite. Supported formats: PDF, DOCX, DOC, TXT, JPG, JPEG, PNG (Max 10MB each)</p>
            </div>
            
            <form method="POST" action="<?php echo $basePath; ?>/testsuite/uploadFiles/<?php echo $suite['id']; ?>" 
                  enctype="multipart/form-data" class="upload-form">
                <div class="file-input-group">
                    <input type="file" name="files[]" id="files" multiple accept=".pdf,.docx,.doc,.txt,.jpg,.jpeg,.png" 
                           class="file-input" required>
                    <label for="files" class="file-label">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span>Choose Files</span>
                    </label>
                </div>
                
                <div id="file-list" class="file-list"></div>
                
                <div class="upload-actions">
                    <button type="submit" class="button primary">
                        <i class="fas fa-upload"></i> Upload Files
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Files List -->
    <div class="files-section">
        <div class="files-header">
            <h3>Suite Files (<?php echo count($files); ?>)</h3>
        </div>
        
        <?php if (empty($files)): ?>
            <div class="empty-state">
                <i class="fas fa-file-upload"></i>
                <h4>No Files Uploaded</h4>
                <p>Upload files to this test suite to get started.</p>
            </div>
        <?php else: ?>
            <div class="files-grid">
                <?php foreach ($files as $file): ?>
                    <div class="file-card">
                        <div class="file-icon">
                            <?php
                            $extension = strtolower(pathinfo($file['original_name'], PATHINFO_EXTENSION));
                            $iconClass = 'fas fa-file';
                            
                            switch ($extension) {
                                case 'pdf':
                                    $iconClass = 'fas fa-file-pdf';
                                    break;
                                case 'docx':
                                case 'doc':
                                    $iconClass = 'fas fa-file-word';
                                    break;
                                case 'txt':
                                    $iconClass = 'fas fa-file-alt';
                                    break;
                                case 'jpg':
                                case 'jpeg':
                                case 'png':
                                    $iconClass = 'fas fa-file-image';
                                    break;
                            }
                            ?>
                            <i class="<?php echo $iconClass; ?>"></i>
                        </div>
                        
                        <div class="file-info">
                            <h4 class="file-name"><?php echo htmlspecialchars($file['original_name']); ?></h4>
                            <div class="file-details">
                                <span class="file-size"><?php echo formatFileSize($file['file_size']); ?></span>
                                <span class="file-type"><?php echo strtoupper($extension); ?></span>
                                <span class="file-date"><?php echo date('M j, Y', strtotime($file['uploaded_at'])); ?></span>
                                <?php if (isset($file['expected_result']) && $file['expected_result']): ?>
                                    <span class="expected-status has-expected">
                                        <i class="fas fa-check-circle"></i> Expected Set
                                    </span>
                                <?php else: ?>
                                    <span class="expected-status no-expected">
                                        <i class="fas fa-exclamation-circle"></i> No Expected
                                    </span>
                                <?php endif; ?>
                                
                                <?php if (isset($file['actual_result']) && $file['actual_result']): ?>
                                    <?php if (isset($file['results_match'])): ?>
                                        <?php if ($file['results_match'] == 1): ?>
                                            <span class="comparison-status match">
                                                <i class="fas fa-check-circle"></i> Results Match
                                            </span>
                                        <?php else: ?>
                                            <span class="comparison-status differ">
                                                <i class="fas fa-times-circle"></i> Results Differ
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="comparison-status not_compared">
                                            <i class="fas fa-question-circle"></i> Not Compared
                                        </span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="file-actions">
                            <button class="action-button edit" 
                                    onclick="openExpectedResultModal(<?php echo $file['id']; ?>, '<?php echo htmlspecialchars($file['original_name']); ?>', <?php echo htmlspecialchars(json_encode($file['expected_result'] ?? '')); ?>)"
                                    title="Set Expected Result">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-button delete" 
                                    onclick="confirmDeleteFile(<?php echo $suite['id']; ?>, <?php echo $file['id']; ?>, '<?php echo htmlspecialchars($file['original_name']); ?>')"
                                    title="Delete File">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete File Confirmation Modal -->
<div id="deleteFileModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Delete File</h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to delete the file "<span id="fileNameToDelete"></span>"?</p>
            <p class="warning">This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="button secondary" onclick="closeDeleteFileModal()">Cancel</button>
            <form method="POST" id="deleteFileForm" style="display: inline;">
                <button type="submit" class="button danger">Delete File</button>
            </form>
        </div>
    </div>
</div>

<!-- Expected Result Modal -->
<div id="expectedResultModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Set Expected Result</h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <p>Set the expected JSON result for file: <strong id="expectedFileName"></strong></p>
            <div class="form-group">
                <label for="expected_result_json">Expected Result (JSON)</label>
                <textarea id="expected_result_json" rows="8" 
                          placeholder='{"status": "success", "data": {"id": 123, "name": "test"}}'></textarea>
                <small class="form-help">Enter the expected JSON result that should be returned when this file is processed</small>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="button secondary" onclick="closeExpectedResultModal()">Cancel</button>
            <button type="button" class="button primary" onclick="saveExpectedResult()">Save Expected Result</button>
        </div>
    </div>
</div>

<script>
let currentFileId = null;

// File upload preview
document.getElementById('files').addEventListener('change', function(e) {
    const fileList = document.getElementById('file-list');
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
            fileItem.innerHTML = `
                <i class="fas fa-file"></i>
                <span>${file.name}</span>
                <span class="file-size">(${formatFileSize(file.size)})</span>
            `;
            fileList.appendChild(fileItem);
        }
    }
});

// Expected Result Modal Functions
function openExpectedResultModal(fileId, fileName, currentExpected) {
    currentFileId = fileId;
    document.getElementById('expectedFileName').textContent = fileName;
    document.getElementById('expected_result_json').value = currentExpected || '';
    document.getElementById('expectedResultModal').style.display = 'block';
}

function closeExpectedResultModal() {
    document.getElementById('expectedResultModal').style.display = 'none';
    currentFileId = null;
}

function saveExpectedResult() {
    const expectedResult = document.getElementById('expected_result_json').value.trim();
    
    if (!expectedResult) {
        alert('Please enter an expected result');
        return;
    }
    
    // Validate JSON
    try {
        JSON.parse(expectedResult);
    } catch (e) {
        alert('Please enter valid JSON format');
        return;
    }
    
    // Send AJAX request to save expected result
    const url = '<?php echo $basePath; ?>/testsuite/updateFileExpectedResult';
    console.log('Calling URL:', url);
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `file_id=${currentFileId}&expected_result=${encodeURIComponent(expectedResult)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeExpectedResultModal();
            // Reload the page to show updated status
            window.location.reload();
        } else {
            alert('Error saving expected result: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error saving expected result');
    });
}

// Delete file confirmation
function confirmDeleteFile(suiteId, fileId, fileName) {
    document.getElementById('fileNameToDelete').textContent = fileName;
    document.getElementById('deleteFileForm').action = '<?php echo $basePath; ?>/testsuite/deleteFile/' + suiteId + '/' + fileId;
    document.getElementById('deleteFileModal').style.display = 'block';
}

function closeDeleteFileModal() {
    document.getElementById('deleteFileModal').style.display = 'none';
}

// Close modal when clicking on X or outside the modal
document.querySelectorAll('.close').forEach(function(closeBtn) {
    closeBtn.onclick = function() {
        document.getElementById('deleteFileModal').style.display = 'none';
    }
});

window.onclick = function(event) {
    const modal = document.getElementById('deleteFileModal');
    if (event.target == modal) {
        closeDeleteFileModal();
    }
}

// File size formatter
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}
</script>

<?php
// Helper function for file size formatting
function formatFileSize($bytes) {
    if ($bytes === 0) return '0 Bytes';
    $k = 1024;
    $sizes = ['Bytes', 'KB', 'MB', 'GB'];
    $i = floor(log($bytes) / log($k));
    return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}
?> 