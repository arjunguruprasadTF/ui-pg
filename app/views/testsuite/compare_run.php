<?php
    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
?>

<div class="testsuite-compare-run-container">
    <div class="dashboard-header">
        <h1 class="page-title">Compare Results - <?php echo htmlspecialchars($run['run_name']); ?></h1>
        <div class="header-actions">
            <a href="<?php echo $basePath; ?>/testsuite/run/show/<?php echo $run['id']; ?>" class="button secondary">
                <i class="fas fa-arrow-left"></i> Back to Run
            </a>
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
                        <strong>Run Name:</strong>
                        <span><?php echo htmlspecialchars($run['run_name']); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Run ID:</strong>
                        <span><?php echo $run['id']; ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Status:</strong>
                        <span class="status-badge <?php echo $run['status']; ?>"><?php echo ucfirst($run['status']); ?></span>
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

    <!-- Comparison Results -->
    <div class="comparison-section">
        <?php if ($specificFile): ?>
            <!-- Single File Comparison -->
            <div class="comparison-header">
                <h3>File Comparison: <?php echo htmlspecialchars($fileName); ?></h3>
                <p>Side-by-side comparison of expected vs actual results for this specific file.</p>
            </div>

            <?php if ($expectedResult && $actualResult): ?>
                <!-- Debug Info -->
                <?php if (isset($comparisonResult)): ?>
                    <div style="background: #f8f9fa; padding: 10px; margin: 10px 0; border-radius: 4px; font-family: monospace; font-size: 12px;">
                        <strong>Debug - Comparison Result:</strong><br>
                        <pre><?php echo htmlspecialchars(json_encode($comparisonResult, JSON_PRETTY_PRINT)); ?></pre>
                    </div>
                <?php endif; ?>

                <div class="comparison-grid">
                    <!-- Expected Result -->
                    <div class="comparison-card">
                        <div class="card-header">
                            <h4>Expected Result</h4>
                            <span class="result-type">Expected</span>
                        </div>
                        <div class="card-body">
                            <div class="json-display">
                                <pre><code><?php echo htmlspecialchars($specificFile['expected_result']); ?></code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Actual Result -->
                    <div class="comparison-card">
                        <div class="card-header">
                            <h4>Actual Result</h4>
                            <span class="result-type">Actual</span>
                        </div>
                        <div class="card-body">
                            <div class="json-display">
                                <pre><code><?php echo htmlspecialchars($specificFile['actual_result']); ?></code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="no-comparison">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h4>No Results Available</h4>
                    <p>Both expected and actual results are required for comparison.</p>
                    <div class="missing-results">
                        <?php if (!$specificFile['expected_result']): ?>
                            <div class="missing-item">
                                <i class="fas fa-times-circle"></i>
                                <span>Expected result not set</span>
                            </div>
                        <?php endif; ?>
                        <?php if (!$specificFile['actual_result']): ?>
                            <div class="missing-item">
                                <i class="fas fa-times-circle"></i>
                                <span>Actual result not available</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <!-- All Files Comparison -->
            <div class="comparison-header">
                <h3>All Files Comparison</h3>
                <p>Overview of comparison results for all files in this test run.</p>
            </div>

            <?php if (isset($comparisonResult) && isset($comparisonResult['file_comparisons'])): ?>
                <div class="files-comparison-summary">
                    <div class="summary-stats">
                        <div class="stat-item">
                            <span class="stat-number"><?php echo $comparisonResult['total_files']; ?></span>
                            <span class="stat-label">Total Files</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number"><?php echo $comparisonResult['matching_files']; ?></span>
                            <span class="stat-label">Matching Files</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number"><?php echo $comparisonResult['total_files'] - $comparisonResult['matching_files']; ?></span>
                            <span class="stat-label">Differing Files</span>
                        </div>
                    </div>
                </div>

                <div class="files-comparison-list">
                    <?php foreach ($comparisonResult['file_comparisons'] as $fileComparison): ?>
                        <div class="file-comparison-item">
                            <div class="file-info">
                                <h4><?php echo htmlspecialchars($fileComparison['file_name']); ?></h4>
                                <span class="comparison-status <?php echo $fileComparison['matches'] ? 'match' : 'differ'; ?>">
                                    <?php echo $fileComparison['matches'] ? 'Match' : 'Differ'; ?>
                                </span>
                            </div>
                            <div class="file-actions">
                                <a href="<?php echo $basePath; ?>/testsuite/run/compare/<?php echo $run['id']; ?>?file=<?php echo $fileComparison['file_id']; ?>" 
                                   class="button primary small">
                                    <i class="fas fa-search"></i> View Details
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-comparison">
                    <i class="fas fa-info-circle"></i>
                    <h4>No Files to Compare</h4>
                    <p>No files with both expected and actual results are available for comparison.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>

            <!-- Comparison Analysis -->
            <?php if ($comparisonResult): ?>
                <div class="analysis-section">
                    <div class="analysis-card">
                        <div class="card-header">
                            <h4>Comparison Analysis</h4>
                            <div class="comparison-summary">
                                <?php if (isset($comparisonResult['identical']) && $comparisonResult['identical']): ?>
                                    <span class="summary-badge success">
                                        <i class="fas fa-check-circle"></i> Results Match
                                    </span>
                                <?php else: ?>
                                    <span class="summary-badge warning">
                                        <i class="fas fa-times-circle"></i> Results Differ
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (isset($comparisonResult['identical']) && $comparisonResult['identical']): ?>
                                <div class="analysis-result success">
                                    <i class="fas fa-check-circle"></i>
                                    <div class="result-content">
                                        <h5>Results Match</h5>
                                        <p>The expected and actual results are identical.</p>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="analysis-result warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <div class="result-content">
                                        <h5>Results Differ</h5>
                                        <p>The expected and actual results have differences.</p>
                                    </div>
                                </div>

                                <!-- Detailed Differences Analysis -->
                                <div class="detailed-analysis">
                                    <?php if (isset($comparisonResult['differences']) && !empty($comparisonResult['differences'])): ?>
                                        <div class="differences-section">
                                            <h5><i class="fas fa-exclamation-triangle"></i> Key Differences (<?php echo count($comparisonResult['differences']); ?>)</h5>
                                            <div class="differences-grid">
                                                <?php foreach ($comparisonResult['differences'] as $index => $difference): ?>
                                                    <div class="difference-card">
                                                        <div class="difference-header">
                                                            <span class="difference-number">#<?php echo $index + 1; ?></span>
                                                            <span class="difference-path"><?php echo htmlspecialchars($difference['path']); ?></span>
                                                        </div>
                                                        <div class="difference-content">
                                                            <div class="difference-side">
                                                                <strong>Expected:</strong>
                                                                <div class="value-display expected">
                                                                    <pre><?php echo htmlspecialchars(json_encode($difference['expected'], JSON_PRETTY_PRINT)); ?></pre>
                                                                </div>
                                                            </div>
                                                            <div class="difference-side">
                                                                <strong>Actual:</strong>
                                                                <div class="value-display actual">
                                                                    <pre><?php echo htmlspecialchars(json_encode($difference['actual'], JSON_PRETTY_PRINT)); ?></pre>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (isset($comparisonResult['missing_keys']) && !empty($comparisonResult['missing_keys'])): ?>
                                        <div class="missing-keys-section">
                                            <h5><i class="fas fa-minus-circle"></i> Missing Keys in Actual Result (<?php echo count($comparisonResult['missing_keys']); ?>)</h5>
                                            <div class="keys-list missing">
                                                <?php foreach ($comparisonResult['missing_keys'] as $key): ?>
                                                    <span class="key-badge missing"><?php echo htmlspecialchars($key); ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (isset($comparisonResult['extra_keys']) && !empty($comparisonResult['extra_keys'])): ?>
                                        <div class="extra-keys-section">
                                            <h5><i class="fas fa-plus-circle"></i> Extra Keys in Actual Result (<?php echo count($comparisonResult['extra_keys']); ?>)</h5>
                                            <div class="keys-list extra">
                                                <?php foreach ($comparisonResult['extra_keys'] as $key): ?>
                                                    <span class="key-badge extra"><?php echo htmlspecialchars($key); ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Summary Statistics -->
                                    <div class="comparison-stats">
                                        <h5><i class="fas fa-chart-bar"></i> Comparison Summary</h5>
                                        <div class="stats-grid">
                                            <div class="stat-item">
                                                <span class="stat-label">Total Differences:</span>
                                                <span class="stat-value"><?php echo isset($comparisonResult['differences']) ? count($comparisonResult['differences']) : 0; ?></span>
                                            </div>
                                            <div class="stat-item">
                                                <span class="stat-label">Missing Keys:</span>
                                                <span class="stat-value"><?php echo isset($comparisonResult['missing_keys']) ? count($comparisonResult['missing_keys']) : 0; ?></span>
                                            </div>
                                            <div class="stat-item">
                                                <span class="stat-label">Extra Keys:</span>
                                                <span class="stat-value"><?php echo isset($comparisonResult['extra_keys']) ? count($comparisonResult['extra_keys']) : 0; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
    </div>
</div>

<style>
.comparison-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 30px;
}

.comparison-card {
    background: #fff;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    overflow: hidden;
}

.comparison-card .card-header {
    padding: 15px 20px;
    background: #f8f9fa;
    border-bottom: 1px solid #e1e5e9;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.analysis-card .card-header {
    padding: 15px 20px;
    background: #f8f9fa;
    border-bottom: 1px solid #e1e5e9;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.summary-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.summary-badge.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.summary-badge.warning {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.comparison-card .card-header h4 {
    margin: 0;
    color: #333;
}

.result-type {
    background: #007bff;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
}

.comparison-card .card-body {
    padding: 20px;
}

.json-display {
    background: #f8f9fa;
    border: 1px solid #e1e5e9;
    border-radius: 4px;
    padding: 15px;
    max-height: 400px;
    overflow-y: auto;
}

.json-display pre {
    margin: 0;
    font-family: 'Courier New', monospace;
    font-size: 13px;
    line-height: 1.4;
    color: #333;
}

.analysis-section {
    margin-top: 30px;
}

.analysis-card {
    background: #fff;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    overflow: hidden;
}

.analysis-card .card-header {
    padding: 15px 20px;
    background: #f8f9fa;
    border-bottom: 1px solid #e1e5e9;
}

.analysis-card .card-header h4 {
    margin: 0;
    color: #333;
}

.analysis-card .card-body {
    padding: 20px;
}

.analysis-result {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.analysis-result.success {
    background: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
}

.analysis-result.warning {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    color: #856404;
}

.analysis-result i {
    font-size: 20px;
    margin-top: 2px;
}

.result-content h5 {
    margin: 0 0 5px 0;
    font-size: 16px;
    font-weight: 600;
}

.result-content p {
    margin: 0;
    font-size: 14px;
}

.differences-section,
.missing-keys-section,
.extra-keys-section {
    margin-top: 20px;
}

.differences-section h5,
.missing-keys-section h5,
.extra-keys-section h5 {
    margin: 0 0 10px 0;
    color: #333;
    font-size: 14px;
    font-weight: 600;
}

.differences-list,
.missing-keys-list,
.extra-keys-list {
    margin: 0;
    padding-left: 20px;
}

.difference-item {
    margin-bottom: 10px;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 4px;
    border-left: 3px solid #dc3545;
}

.difference-item strong {
    color: #333;
}

.expected-value {
    color: #28a745;
    font-family: 'Courier New', monospace;
    font-size: 12px;
}

.actual-value {
    color: #dc3545;
    font-family: 'Courier New', monospace;
    font-size: 12px;
}

/* Detailed Analysis Styles */
.detailed-analysis {
    margin-top: 20px;
}

.differences-grid {
    display: grid;
    gap: 15px;
    margin-top: 15px;
}

.difference-card {
    background: #f8f9fa;
    border: 1px solid #e1e5e9;
    border-radius: 6px;
    overflow: hidden;
}

.difference-header {
    padding: 10px 15px;
    background: #e9ecef;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    align-items: center;
    gap: 10px;
}

.difference-number {
    background: #dc3545;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
}

.difference-path {
    font-family: 'Courier New', monospace;
    font-size: 13px;
    color: #495057;
    font-weight: 500;
}

.difference-content {
    padding: 15px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.difference-side {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.difference-side strong {
    font-size: 12px;
    color: #495057;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.value-display {
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    padding: 10px;
    max-height: 200px;
    overflow-y: auto;
}

.value-display.expected {
    border-left: 3px solid #28a745;
}

.value-display.actual {
    border-left: 3px solid #dc3545;
}

.value-display pre {
    margin: 0;
    font-size: 11px;
    line-height: 1.3;
}

.keys-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 10px;
}

.key-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 500;
    font-family: 'Courier New', monospace;
}

.key-badge.missing {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.key-badge.extra {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

.comparison-stats {
    margin-top: 25px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 6px;
    border: 1px solid #e1e5e9;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
    margin-top: 10px;
}

.stat-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 12px;
    background: white;
    border-radius: 4px;
    border: 1px solid #dee2e6;
}

.stat-label {
    font-size: 12px;
    color: #6c757d;
    font-weight: 500;
}

.stat-value {
    font-size: 14px;
    font-weight: 600;
    color: #495057;
}

@media (max-width: 768px) {
    .difference-content {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
}

.no-comparison-card {
    background: #fff;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    overflow: hidden;
}

.no-comparison-card .card-header {
    padding: 15px 20px;
    background: #f8f9fa;
    border-bottom: 1px solid #e1e5e9;
}

.no-comparison-card .card-header h4 {
    margin: 0;
    color: #333;
}

.no-comparison-card .card-body {
    padding: 40px 20px;
}

.no-comparison-content {
    text-align: center;
}

.no-comparison-content i {
    font-size: 48px;
    color: #6c757d;
    margin-bottom: 15px;
}

.no-comparison-content p {
    margin: 0 0 20px 0;
    color: #6c757d;
    font-size: 16px;
}

.no-comparison-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
}

@media (max-width: 768px) {
    .comparison-grid {
        grid-template-columns: 1fr;
    }
    
    .no-comparison-actions {
        flex-direction: column;
        align-items: center;
    }
}
</style> 