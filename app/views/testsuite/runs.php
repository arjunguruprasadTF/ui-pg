<?php
    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
?>

<div class="testsuite-runs-container">
    <div class="dashboard-header">
        <h1 class="page-title">Test Suite Runs - <?php echo htmlspecialchars($suite['name']); ?></h1>
        <div class="header-actions">
            <a href="<?php echo $basePath; ?>/testsuite/show/<?php echo $suite['id']; ?>" class="button secondary">
                <i class="fas fa-arrow-left"></i> Back to Suite
            </a>
            <a href="<?php echo $basePath; ?>/testsuite/run/create/<?php echo $suite['id']; ?>" class="button primary">
                <i class="fas fa-play"></i> New Run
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
                        <strong>Total Runs:</strong>
                        <span><?php echo $totalRuns; ?></span>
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

    <!-- Runs List -->
    <div class="runs-section">
        <div class="section-header">
            <h2>Test Runs (<?php echo $totalRuns; ?>)</h2>
            <div class="header-actions">
                <a href="<?php echo $basePath; ?>/testsuite/run/create/<?php echo $suite['id']; ?>" class="button primary">
                    <i class="fas fa-plus"></i> New Run
                </a>
            </div>
        </div>

        <?php if (empty($runs)): ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-play-circle"></i>
                </div>
                <h3>No Test Runs Yet</h3>
                <p>Start by creating your first test run to see results and comparisons.</p>
                <a href="<?php echo $basePath; ?>/testsuite/run/create/<?php echo $suite['id']; ?>" class="button primary">
                    <i class="fas fa-play"></i> Create First Run
                </a>
            </div>
        <?php else: ?>
            <div class="runs-grid">
                <?php foreach ($runs as $run): ?>
                    <div class="run-card">
                        <div class="card-header">
                            <h3 class="run-name"><?php echo htmlspecialchars($run['run_name']); ?></h3>
                            <div class="run-status <?php echo $run['status']; ?>">
                                <span class="status-badge"><?php echo ucfirst($run['status']); ?></span>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="run-stats">
                                <div class="stat-item">
                                    <i class="fas fa-calendar"></i>
                                    <span>Created: <?php echo date('M j, Y g:i A', strtotime($run['created_at'])); ?></span>
                                </div>
                                <?php if ($run['started_at']): ?>
                                    <div class="stat-item">
                                        <i class="fas fa-clock"></i>
                                        <span>Started: <?php echo date('M j, Y g:i A', strtotime($run['started_at'])); ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if ($run['completed_at']): ?>
                                    <div class="stat-item">
                                        <i class="fas fa-check-circle"></i>
                                        <span>Completed: <?php echo date('M j, Y g:i A', strtotime($run['completed_at'])); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (isset($run['total_files']) && $run['total_files'] > 0): ?>
                                <div class="run-results">
                                    <div class="result-item">
                                        <strong>Files Processed:</strong>
                                        <span><?php echo $run['total_files']; ?></span>
                                    </div>
                                    <div class="result-item">
                                        <strong>With Expected Results:</strong>
                                        <span><?php echo $run['files_with_expected']; ?></span>
                                    </div>
                                    <div class="result-item">
                                        <strong>With Actual Results:</strong>
                                        <span><?php echo $run['files_with_actual']; ?></span>
                                    </div>
                                    
                                    <!-- Comparison Status -->
                                    <?php if (isset($run['files_matched']) && isset($run['files_differed'])): ?>
                                        <div class="result-item">
                                            <strong>Comparison:</strong>
                                            <span class="comparison-status">
                                                <?php if ($run['files_matched'] > 0 && $run['files_differed'] == 0): ?>
                                                    <i class="fas fa-check-circle"></i> All Results Match (<?php echo $run['files_matched']; ?>)
                                                <?php elseif ($run['files_differed'] > 0): ?>
                                                    <i class="fas fa-times-circle"></i> Some Results Differ (<?php echo $run['files_matched']; ?> match, <?php echo $run['files_differed']; ?> differ)
                                                <?php else: ?>
                                                    <i class="fas fa-question-circle"></i> Not Compared
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-footer">
                            <div class="run-actions">
                                <?php if (isset($run['files_with_actual']) && $run['files_with_actual'] > 0): ?>
                                    <a href="<?php echo $basePath; ?>/testsuite/run/compare/<?php echo $run['id']; ?>" 
                                       class="action-button compare" title="Compare Results">
                                        <i class="fas fa-code-branch"></i>
                                    </a>
                                <?php endif; ?>
                                <a href="<?php echo $basePath; ?>/testsuite/run/show/<?php echo $run['id']; ?>" 
                                   class="action-button view" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo $basePath; ?>/testsuite/run/edit/<?php echo $run['id']; ?>" 
                                   class="action-button edit" title="Edit Run">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="action-button delete" 
                                        onclick="confirmDeleteRun(<?php echo $run['id']; ?>, '<?php echo htmlspecialchars($run['run_name']); ?>')"
                                        title="Delete Run">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?php echo $basePath; ?>/testsuite/runs/<?php echo $suite['id']; ?>?page=<?php echo ($currentPage - 1); ?>" 
                           class="page-link">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++): ?>
                        <a href="<?php echo $basePath; ?>/testsuite/runs/<?php echo $suite['id']; ?>?page=<?php echo $i; ?>" 
                           class="page-link <?php echo $i == $currentPage ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?php echo $basePath; ?>/testsuite/runs/<?php echo $suite['id']; ?>?page=<?php echo ($currentPage + 1); ?>" 
                           class="page-link">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteRunModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Delete Test Run</h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to delete the test run "<span id="runNameToDelete"></span>"?</p>
            <p class="warning">This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="button secondary" onclick="closeDeleteRunModal()">Cancel</button>
            <button type="button" class="button danger" onclick="deleteRun()">Delete Run</button>
        </div>
    </div>
</div>

<script>
let runIdToDelete = null;

function confirmDeleteRun(runId, runName) {
    runIdToDelete = runId;
    document.getElementById('runNameToDelete').textContent = runName;
    document.getElementById('deleteRunModal').style.display = 'block';
}

function closeDeleteRunModal() {
    document.getElementById('deleteRunModal').style.display = 'none';
    runIdToDelete = null;
}

function deleteRun() {
    if (runIdToDelete) {
        window.location.href = '<?php echo $basePath; ?>/testsuite/run/delete/' + runIdToDelete;
    }
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('deleteRunModal');
    if (event.target == modal) {
        closeDeleteRunModal();
    }
}

// Close modal when clicking X
document.querySelectorAll('.close').forEach(function(closeBtn) {
    closeBtn.onclick = function() {
        closeDeleteRunModal();
    }
});
</script>

<style>
/* Run Cards Layout */
.runs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.run-card {
    background: #fff;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: box-shadow 0.2s ease;
}

.run-card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.run-card .card-header {
    padding: 15px 20px;
    background: #f8f9fa;
    border-bottom: 1px solid #e1e5e9;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.run-card .card-header h3 {
    margin: 0;
    color: #333;
    font-size: 16px;
    font-weight: 600;
}

.run-status {
    display: flex;
    align-items: center;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-badge.completed {
    background: #d4edda;
    color: #155724;
}

.status-badge.running {
    background: #d1ecf1;
    color: #0c5460;
}

.status-badge.failed {
    background: #f8d7da;
    color: #721c24;
}

.status-badge.pending {
    background: #fff3cd;
    color: #856404;
}

.run-card .card-body {
    padding: 20px;
}

/* Run Stats - Fix vertical icons */
.run-stats {
    margin-bottom: 15px;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
    font-size: 13px;
    color: #6c757d;
}

.stat-item i {
    width: 16px;
    text-align: center;
    color: #495057;
}

.stat-item span {
    flex: 1;
}

/* Run Results */
.run-results {
    border-top: 1px solid #e9ecef;
    padding-top: 15px;
}

.result-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    font-size: 13px;
}

.result-item strong {
    color: #495057;
    font-weight: 500;
}

.result-item .has-result {
    color: #28a745;
    font-weight: 500;
}

.result-item .no-result {
    color: #6c757d;
    font-style: italic;
}

/* Comparison Status Styles */
.comparison-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    font-weight: 500;
    padding: 2px 6px;
    border-radius: 10px;
}

.comparison-status.match {
    color: #155724;
    background: #d4edda;
    border: 1px solid #c3e6cb;
}

.comparison-status.differ {
    color: #721c24;
    background: #f8d7da;
    border: 1px solid #f5c6cb;
}

.comparison-status.not_compared {
    color: #856404;
    background: #fff3cd;
    border: 1px solid #ffeaa7;
}

.comparison-status i {
    font-size: 10px;
}

/* Card Footer and Action Buttons */
.run-card .card-footer {
    padding: 15px 20px;
    background: #f8f9fa;
    border-top: 1px solid #e1e5e9;
}

.run-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border: 2px dashed #e1e5e9;
    border-radius: 8px;
    margin-top: 20px;
}

.empty-icon {
    font-size: 48px;
    color: #6c757d;
    margin-bottom: 20px;
}

.empty-state h3 {
    margin: 0 0 10px 0;
    color: #495057;
    font-size: 18px;
}

.empty-state p {
    margin: 0 0 20px 0;
    color: #6c757d;
    font-size: 14px;
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    margin-top: 30px;
}

.page-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 8px 12px;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    text-decoration: none;
    color: #007bff;
    font-size: 14px;
    transition: all 0.2s ease;
}

.page-link:hover {
    background: #e9ecef;
    border-color: #adb5bd;
}

.page-link.active {
    background: #007bff;
    color: white;
    border-color: #007bff;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background-color: #fff;
    margin: 15% auto;
    padding: 0;
    border-radius: 8px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.modal-header {
    padding: 20px;
    border-bottom: 1px solid #e1e5e9;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    color: #333;
}

.close {
    color: #aaa;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: #000;
}

.modal-body {
    padding: 20px;
}

.modal-body p {
    margin: 0 0 10px 0;
    color: #495057;
}

.modal-body .warning {
    color: #721c24;
    background: #f8d7da;
    padding: 10px;
    border-radius: 4px;
    border: 1px solid #f5c6cb;
}

.modal-footer {
    padding: 20px;
    border-top: 1px solid #e1e5e9;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

/* Responsive Design */
@media (max-width: 768px) {
    .runs-grid {
        grid-template-columns: 1fr;
    }
    
    .run-actions {
        justify-content: center;
    }
    
    .action-button {
        min-width: 44px;
        height: 44px;
    }
}
</style> 