<?php
    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
?>

<div class="testsuite-show-run-container">
    <div class="dashboard-header">
        <h1 class="page-title">Test Run - <?php echo htmlspecialchars($run['run_name']); ?></h1>
        <div class="header-actions">
            <a href="<?php echo $basePath; ?>/testsuite/runs/<?php echo $suite['id']; ?>" class="button secondary">
                <i class="fas fa-arrow-left"></i> Back to Runs
            </a>
            <?php if (!empty($runFiles)): ?>
                <a href="<?php echo $basePath; ?>/testsuite/run/compare/<?php echo $run['id']; ?>" class="button primary">
                    <i class="fas fa-code-branch"></i> Compare All Results
                </a>
            <?php endif; ?>
            <a href="<?php echo $basePath; ?>/testsuite/run/edit/<?php echo $run['id']; ?>" class="button info">
                <i class="fas fa-edit"></i> Edit Run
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

    <!-- Run Details -->
    <div class="run-details-section">
        <div class="details-card">
            <div class="card-header">
                <h3>Test Run Details</h3>
                <div class="run-status <?php echo $run['status']; ?>">
                    <span class="status-badge"><?php echo ucfirst($run['status']); ?></span>
                </div>
            </div>
            
            <div class="card-body">
                <div class="details-grid">
                    <div class="detail-item">
                        <strong>Run Name:</strong>
                        <span><?php echo htmlspecialchars($run['run_name']); ?></span>
                    </div>
                    <div class="detail-item">
                        <strong>Run ID:</strong>
                        <span><?php echo $run['id']; ?></span>
                    </div>
                    <div class="detail-item">
                        <strong>Status:</strong>
                        <span class="status-badge <?php echo $run['status']; ?>"><?php echo ucfirst($run['status']); ?></span>
                    </div>
                    <div class="detail-item">
                        <strong>Created:</strong>
                        <span><?php echo date('M j, Y \a\t g:i A', strtotime($run['created_at'])); ?></span>
                    </div>
                    <?php if ($run['started_at']): ?>
                        <div class="detail-item">
                            <strong>Started:</strong>
                            <span><?php echo date('M j, Y \a\t g:i A', strtotime($run['started_at'])); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($run['completed_at']): ?>
                        <div class="detail-item">
                            <strong>Completed:</strong>
                            <span><?php echo date('M j, Y \a\t g:i A', strtotime($run['completed_at'])); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($run['updated_at']): ?>
                        <div class="detail-item">
                            <strong>Last Updated:</strong>
                            <span><?php echo date('M j, Y \a\t g:i A', strtotime($run['updated_at'])); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Section -->
    <div class="results-section">
        <div class="section-header">
            <h2>File Results (<?php echo count($runFiles); ?> files)</h2>
        </div>
        
        <?php if (empty($runFiles)): ?>
            <div class="empty-state">
                <i class="fas fa-file-alt"></i>
                <h3>No Files Processed</h3>
                <p>This test run doesn't have any processed files yet.</p>
            </div>
        <?php else: ?>
            <div class="files-results">
                <?php foreach ($runFiles as $file): ?>
                    <div class="file-result-card">
                        <div class="file-header">
                            <h3><?php echo htmlspecialchars($file['original_name']); ?></h3>
                            <div class="file-status">
                                <?php if (isset($file['comparison_status'])): ?>
                                    <span class="status-badge <?php echo $file['comparison_status']; ?>">
                                        <?php 
                                        switch($file['comparison_status']) {
                                            case 'match':
                                                echo '<i class="fas fa-check-circle"></i> Match';
                                                break;
                                            case 'differ':
                                                echo '<i class="fas fa-times-circle"></i> Differ';
                                                break;
                                            case 'not_compared':
                                            default:
                                                echo '<i class="fas fa-question-circle"></i> Not Compared';
                                                break;
                                        }
                                        ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="file-results-grid">
                            <!-- Expected Result -->
                            <div class="result-item">
                                <h4>Expected Result</h4>
                                <?php if ($file['expected_result']): ?>
                                    <div class="json-display">
                                        <pre><code><?php echo htmlspecialchars($file['expected_result']); ?></code></pre>
                                    </div>
                                <?php else: ?>
                                    <div class="no-result">
                                        <i class="fas fa-info-circle"></i>
                                        <p>No expected result set</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Actual Result -->
                            <div class="result-item">
                                <h4>Actual Result</h4>
                                <?php if ($file['actual_result']): ?>
                                    <div class="json-display">
                                        <pre><code><?php echo htmlspecialchars($file['actual_result']); ?></code></pre>
                                    </div>
                                <?php else: ?>
                                    <div class="no-result">
                                        <i class="fas fa-info-circle"></i>
                                        <p>No actual result available</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <?php if ($file['expected_result'] && $file['actual_result']): ?>
                            <div class="file-actions">
                                <a href="<?php echo $basePath; ?>/testsuite/run/compare/<?php echo $run['id']; ?>?file=<?php echo $file['file_id']; ?>" 
                                   class="button primary small">
                                    <i class="fas fa-code-branch"></i> Compare This File
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div> 