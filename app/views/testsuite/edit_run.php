<?php
    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
    
    function formatFileSize($bytes) {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
?>

<div class="testsuite-edit-run-container">
    <div class="dashboard-header">
        <h1 class="page-title">Edit Test Run - <?php echo htmlspecialchars($run['run_name']); ?></h1>
        <div class="header-actions">
            <a href="<?php echo $basePath; ?>/testsuite/runs/<?php echo $suite['id']; ?>" class="button secondary">
                <i class="fas fa-arrow-left"></i> Back to Runs
            </a>
            <a href="<?php echo $basePath; ?>/testsuite/run/show/<?php echo $run['id']; ?>" class="button info">
                <i class="fas fa-eye"></i> View Run
            </a>
        </div>
    </div>
    <?php echo $breadcrumbs ?? ''; ?>

    <!-- Suite Information -->
    <div class="suite-info-section">
        <div class="info-card">
            <div class="info-header">
                <h3>Test Suite Information</h3>
            </div>
            <div class="info-content">
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Suite Name:</strong>
                        <span><?php echo htmlspecialchars($suite['name']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Suite ID:</strong>
                        <span><?php echo $suite['id']; ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Created:</strong>
                        <span><?php echo date('M j, Y \a\t g:i A', strtotime($suite['created_at'])); ?></span>
                    </div>
                </div>
                <?php if (!empty($suite['description'])): ?>
                    <div class="info-item">
                        <strong>Description:</strong>
                        <p><?php echo nl2br(htmlspecialchars($suite['description'])); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Current Run Information -->
    <div class="run-info-section">
        <div class="info-card">
            <div class="info-header">
                <h3>Current Run Information</h3>
            </div>
            <div class="info-content">
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Run ID:</strong>
                        <span><?php echo $run['id']; ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Status:</strong>
                        <span class="status-badge <?php echo $run['status']; ?>"><?php echo ucfirst($run['status']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Type:</strong>
                        <span><?php echo ucfirst($run['type'] ?? 'automatic'); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Created:</strong>
                        <span><?php echo date('M j, Y \a\t g:i A', strtotime($run['created_at'])); ?></span>
                    </div>
                    <?php if ($run['started_at']): ?>
                        <div class="info-item">
                            <strong>Started:</strong>
                            <span><?php echo date('M j, Y \a\t g:i A', strtotime($run['started_at'])); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($run['completed_at']): ?>
                        <div class="info-item">
                            <strong>Completed:</strong>
                            <span><?php echo date('M j, Y \a\t g:i A', strtotime($run['completed_at'])); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Run Form -->
    <div class="form-section">
        <div class="form-card">
            <div class="form-header">
                <h3>Edit Test Run</h3>
                <p>Update the test run details, select files, and modify results.</p>
            </div>

            <!-- Files with Expected Results -->
            <div class="files-section">
                <h4>Select Files to Process</h4>
                <?php if (empty($files)): ?>
                    <div class="empty-state">
                        <i class="fas fa-file-upload"></i>
                        <h4>No Files Available</h4>
                        <p>Upload files to this test suite first, then set their expected results.</p>
                        <a href="<?php echo $basePath; ?>/testsuite/show/<?php echo $suite['id']; ?>" class="button primary">
                            <i class="fas fa-upload"></i> Upload Files
                        </a>
                    </div>
                <?php else: ?>
                    <div class="file-selection-controls">
                        <button type="button" id="select-all-btn" class="button secondary">
                            <i class="fas fa-check-square"></i> Select All
                        </button>
                        <button type="button" id="deselect-all-btn" class="button secondary">
                            <i class="fas fa-square"></i> Deselect All
                        </button>
                        <button type="button" id="select-expected-btn" class="button secondary">
                            <i class="fas fa-filter"></i> Select Files with Expected Results
                        </button>
                    </div>
                    
                    <div class="files-list">
                        <?php 
                        $filesWithExpected = 0;
                        $totalFiles = count($files);
                        $currentRunFiles = [];
                        if (isset($runFiles)) {
                            foreach ($runFiles as $runFile) {
                                $currentRunFiles[] = $runFile['file_id'];
                            }
                        }
                        ?>
                        <?php foreach ($files as $file): ?>
                            <?php if (isset($file['expected_result']) && $file['expected_result']): ?>
                                <?php $filesWithExpected++; ?>
                            <?php endif; ?>
                            <div class="file-item <?php echo (!isset($file['expected_result']) || !$file['expected_result']) ? 'disabled-file' : ''; ?>">
                                <div class="file-checkbox">
                                    <input type="checkbox" 
                                           id="file_<?php echo $file['id']; ?>" 
                                           name="selected_files[]" 
                                           value="<?php echo $file['id']; ?>"
                                           class="file-checkbox-input"
                                           <?php echo (in_array($file['id'], $currentRunFiles)) ? 'checked' : ''; ?>
                                           <?php echo (!isset($file['expected_result']) || !$file['expected_result']) ? 'disabled' : ''; ?>>
                                    <label for="file_<?php echo $file['id']; ?>" class="file-checkbox-label <?php echo (!isset($file['expected_result']) || !$file['expected_result']) ? 'disabled' : ''; ?>"></label>
                                </div>
                                <div class="file-info">
                                    <div class="file-name">
                                        <i class="fas fa-file"></i>
                                        <?php echo htmlspecialchars($file['original_name']); ?>
                                    </div>
                                    <div class="file-details">
                                        <span class="file-size"><?php echo formatFileSize($file['file_size']); ?></span>
                                        <span class="file-type"><?php echo strtoupper(pathinfo($file['original_name'], PATHINFO_EXTENSION)); ?></span>
                                    </div>
                                </div>
                                <div class="file-status">
                                    <?php if (isset($file['expected_result']) && $file['expected_result']): ?>
                                        <span class="status-badge success">
                                            <i class="fas fa-check-circle"></i> Expected Set
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge warning">
                                            <i class="fas fa-exclamation-circle"></i> No Expected
                                        </span>
                                    <?php endif; ?>
                                    <?php if (in_array($file['id'], $currentRunFiles)): ?>
                                        <span class="status-badge info">
                                            <i class="fas fa-play"></i> In Run
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="files-summary">
                        <div class="summary-item">
                            <strong>Total Files:</strong> <?php echo $totalFiles; ?>
                        </div>
                        <div class="summary-item">
                            <strong>With Expected Results:</strong> <?php echo $filesWithExpected; ?>
                        </div>
                        <div class="summary-item">
                            <strong>Selected Files:</strong> 
                            <span id="selected-count" class="text-info">0</span>
                        </div>
                        <div class="summary-item">
                            <strong>Ready for Processing:</strong> 
                            <span id="ready-status" class="text-warning">No</span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <form method="POST" class="testsuite-form">
                <!-- Hidden inputs for selected files -->
                <div id="selected-files-inputs">
                    <!-- Selected file IDs will be added here dynamically -->
                </div>
                
                <div class="form-group">
                    <label for="run_name">Run Name *</label>
                    <input type="text" id="run_name" name="run_name" required
                           value="<?php echo htmlspecialchars($_POST['run_name'] ?? $run['run_name']); ?>"
                           placeholder="e.g., Automated Test Run 1, Document Processing Test, etc.">
                    <small class="form-help">Give this test run a descriptive name</small>
                </div>

                <div class="form-group">
                    <label for="processing_mode">Processing Mode</label>
                    <select id="processing_mode" name="processing_mode">
                        <option value="automatic" <?php echo ($_POST['processing_mode'] ?? $run['type'] ?? 'automatic') === 'automatic' ? 'selected' : ''; ?>>Automatic - Process files in background and update actual results</option>
                        <option value="manual" <?php echo ($_POST['processing_mode'] ?? $run['type'] ?? '') === 'manual' ? 'selected' : ''; ?>>Manual - Enter actual results for each file</option>
                    </select>
                    <small class="form-help">Choose how to process the test files</small>
                </div>

                <!-- Manual Mode Fields -->
                <div id="manual-fields" class="form-group" style="display: none;">
                    <div class="manual-files-section">
                        <h4>Enter Actual Results for Selected Files</h4>
                        <p class="form-help">Enter the actual JSON result for each selected file that has an expected result set.</p>
                        
                        <div id="manual-files-container">
                            <!-- Files will be dynamically populated based on selection -->
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="<?php echo $basePath; ?>/testsuite/runs/<?php echo $suite['id']; ?>" class="button secondary">Cancel</a>
                    <button type="submit" id="submit-btn" class="button primary">
                        <i class="fas fa-save"></i> Update Test Run
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const processingMode = document.getElementById('processing_mode');
    const manualFields = document.getElementById('manual-fields');
    const submitBtn = document.getElementById('submit-btn');
    const fileCheckboxes = document.querySelectorAll('.file-checkbox-input');
    const selectedCountSpan = document.getElementById('selected-count');
    const readyStatusSpan = document.getElementById('ready-status');
    
    // File selection controls
    const selectAllBtn = document.getElementById('select-all-btn');
    const deselectAllBtn = document.getElementById('deselect-all-btn');
    const selectExpectedBtn = document.getElementById('select-expected-btn');
    
    // Initialize file selection
    updateFileSelection();
    
    // Select All button
    selectAllBtn.addEventListener('click', function() {
        fileCheckboxes.forEach(checkbox => {
            if (!checkbox.disabled) {
                checkbox.checked = true;
            }
        });
        updateFileSelection();
    });
    
    // Deselect All button
    deselectAllBtn.addEventListener('click', function() {
        fileCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        updateFileSelection();
    });
    
    // Select Files with Expected Results button
    selectExpectedBtn.addEventListener('click', function() {
        fileCheckboxes.forEach(checkbox => {
            const fileItem = checkbox.closest('.file-item');
            const hasExpected = fileItem.querySelector('.status-badge.success') !== null;
            checkbox.checked = hasExpected && !checkbox.disabled;
        });
        updateFileSelection();
    });
    
    // Handle individual checkbox changes
    fileCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateFileSelection);
    });
    
    function updateFileSelection() {
        const selectedFiles = document.querySelectorAll('.file-checkbox-input:checked:not(:disabled)');
        const selectedCount = selectedFiles.length;
        
        selectedCountSpan.textContent = selectedCount;
        
        // Update ready status
        const hasSelectedFiles = selectedCount > 0;
        readyStatusSpan.textContent = hasSelectedFiles ? 'Yes' : 'No';
        readyStatusSpan.className = hasSelectedFiles ? 'text-success' : 'text-warning';
        
        // Update submit button state
        submitBtn.disabled = !hasSelectedFiles;
    }
    
    // Handle processing mode change
    processingMode.addEventListener('change', function() {
        const textareas = document.querySelectorAll('#manual-fields textarea[data-required="true"]');
        
        if (this.value === 'manual') {
            manualFields.style.display = 'block';
            updateManualFields();
            // Add required attribute to textareas
            textareas.forEach(textarea => {
                textarea.setAttribute('required', 'required');
            });
        } else {
            manualFields.style.display = 'none';
            // Remove required attribute from textareas
            textareas.forEach(textarea => {
                textarea.removeAttribute('required');
            });
        }
    });
    
    function updateManualFields() {
        const container = document.getElementById('manual-files-container');
        const selectedFiles = document.querySelectorAll('.file-checkbox-input:checked:not(:disabled)');
        
        container.innerHTML = '';
        
        selectedFiles.forEach(checkbox => {
            const fileItem = checkbox.closest('.file-item');
            const fileName = fileItem.querySelector('.file-name').textContent.trim();
            const fileSize = fileItem.querySelector('.file-size').textContent;
            const fileId = checkbox.value;
            const hasExpected = fileItem.querySelector('.status-badge.success') !== null;
            
            if (hasExpected) {
                const fileInput = document.createElement('div');
                fileInput.className = 'file-result-input';
                fileInput.innerHTML = `
                    <div class="file-info">
                        <strong>${fileName}</strong>
                        <small>(${fileSize})</small>
                    </div>
                    <div class="result-input">
                        <label for="actual_result_${fileId}">Actual Result (JSON)</label>
                        <textarea id="actual_result_${fileId}" 
                                  name="actual_results[${fileId}]" 
                                  rows="6"
                                  placeholder='{"status": "success", "data": {"id": 123, "name": "test"}}'
                                  data-required="true"></textarea>
                        <small class="form-help">Enter the actual JSON result for this file</small>
                    </div>
                `;
                container.appendChild(fileInput);
            }
        });
    }
    
    // Form validation
    const form = document.querySelector('.testsuite-form');
    form.addEventListener('submit', function(e) {
        const runName = document.getElementById('run_name').value.trim();
        const mode = processingMode.value;
        const enabledSelectedFiles = document.querySelectorAll('.file-checkbox-input:checked:not(:disabled)');
        
        if (!runName) {
            e.preventDefault();
            alert('Please enter a run name');
            return;
        }
        
        if (enabledSelectedFiles.length === 0) {
            e.preventDefault();
            alert('Please select at least one file with expected results to process');
            return;
        }
        
        // Add hidden inputs for selected files
        const selectedFilesInputs = document.getElementById('selected-files-inputs');
        selectedFilesInputs.innerHTML = ''; // Clear existing inputs
        
        enabledSelectedFiles.forEach(checkbox => {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'selected_files[]';
            hiddenInput.value = checkbox.value;
            selectedFilesInputs.appendChild(hiddenInput);
        });
        
        if (mode === 'manual') {
            // Validate that all required actual results are provided
            const actualResultInputs = document.querySelectorAll('#manual-fields textarea[data-required="true"]');
            let missingResults = false;
            let invalidJson = false;
            
            actualResultInputs.forEach(input => {
                const value = input.value.trim();
                if (!value) {
                    missingResults = true;
                    return;
                }
                
                // Validate JSON
                try {
                    JSON.parse(value);
                } catch (e) {
                    invalidJson = true;
                    return;
                }
            });
            
            if (missingResults) {
                e.preventDefault();
                alert('Please enter actual results for all selected files with expected results');
                return;
            }
            
            if (invalidJson) {
                e.preventDefault();
                alert('Please enter valid JSON format for all actual results');
                return;
            }
        }
    });
    
    // Update submit button text based on mode
    processingMode.addEventListener('change', function() {
        if (this.value === 'automatic') {
            submitBtn.innerHTML = '<i class="fas fa-play"></i> Update & Process Test Run';
        } else {
            submitBtn.innerHTML = '<i class="fas fa-save"></i> Update Test Run';
        }
    });
    
    // Set initial button text
    if (processingMode.value === 'automatic') {
        submitBtn.innerHTML = '<i class="fas fa-play"></i> Update & Process Test Run';
    } else {
        submitBtn.innerHTML = '<i class="fas fa-save"></i> Update Test Run';
    }
    
    // Initialize required attributes based on current mode
    const textareas = document.querySelectorAll('#manual-fields textarea[data-required="true"]');
    if (processingMode.value === 'manual') {
        textareas.forEach(textarea => {
            textarea.setAttribute('required', 'required');
        });
    } else {
        textareas.forEach(textarea => {
            textarea.removeAttribute('required');
        });
    }
});
</script> 