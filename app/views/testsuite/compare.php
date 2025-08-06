<?php 
    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
?>

<div class="testsuite-compare-container">
    <div class="dashboard-header">
        <h1 class="page-title">Compare Results - <?php echo htmlspecialchars($suite['name']); ?></h1>
        <div class="header-actions">
            <a href="<?php echo $basePath; ?>/testsuite/show/<?php echo $suite['id']; ?>" class="button secondary">
                <i class="fas fa-arrow-left"></i> Back to Suite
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
                        <strong>Suite ID:</strong>
                        <span><?php echo $suite['id']; ?></span>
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
        <?php if ($expectedResult && $actualResult): ?>
            <!-- Summary -->
            <div class="comparison-summary">
                <div class="summary-card">
                    <h3>Comparison Summary</h3>
                    <div class="summary-stats">
                        <div class="stat-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Expected Result: Available</span>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Actual Result: Available</span>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>Differences: <?php echo count($comparisonResult); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Side-by-Side Comparison -->
            <div class="comparison-layout">
                <div class="comparison-panel">
                    <div class="panel-header">
                        <h3>Expected Result</h3>
                    </div>
                    <div class="json-display">
                        <pre id="expected-json"><?php echo json_encode($expectedResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?></pre>
                    </div>
                </div>
                
                <div class="comparison-panel">
                    <div class="panel-header">
                        <h3>Actual Result</h3>
                    </div>
                    <div class="json-display">
                        <pre id="actual-json"><?php echo json_encode($actualResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?></pre>
                    </div>
                </div>
            </div>

            <!-- Differences List -->
            <?php if (!empty($comparisonResult)): ?>
                <div class="differences-section">
                    <div class="differences-header">
                        <h3>Differences Found (<?php echo count($comparisonResult); ?>)</h3>
                    </div>
                    <div class="differences-list">
                        <?php foreach ($comparisonResult as $index => $difference): ?>
                            <div class="difference-item" data-path="<?php echo htmlspecialchars($difference['path']); ?>">
                                <div class="difference-header">
                                    <span class="difference-path"><?php echo htmlspecialchars($difference['path']); ?></span>
                                    <span class="difference-type <?php echo $difference['type']; ?>">
                                        <?php
                                        switch ($difference['type']) {
                                            case 'type_mismatch':
                                                echo 'Type Mismatch';
                                                break;
                                            case 'missing_in_expected':
                                                echo 'Missing in Expected';
                                                break;
                                            case 'missing_in_actual':
                                                echo 'Missing in Actual';
                                                break;
                                            case 'value_mismatch':
                                                echo 'Value Mismatch';
                                                break;
                                            default:
                                                echo ucfirst(str_replace('_', ' ', $difference['type']));
                                        }
                                        ?>
                                    </span>
                                </div>
                                <div class="difference-content">
                                    <div class="difference-expected">
                                        <strong>Expected:</strong>
                                        <code><?php echo htmlspecialchars($difference['expected']); ?></code>
                                    </div>
                                    <div class="difference-actual">
                                        <strong>Actual:</strong>
                                        <code><?php echo htmlspecialchars($difference['actual']); ?></code>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="no-differences">
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <h3>No Differences Found!</h3>
                        <p>The expected and actual results match perfectly.</p>
                    </div>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="no-results">
                <div class="warning-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h3>No Results to Compare</h3>
                    <p>Both expected and actual results are required for comparison.</p>
                    <a href="<?php echo $basePath; ?>/testsuite/edit/<?php echo $suite['id']; ?>" class="button primary">
                        <i class="fas fa-edit"></i> Add Results
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Highlight differences in JSON
    highlightDifferences();
    
    // Add click handlers for difference items
    addDifferenceHandlers();
});

function highlightDifferences() {
    const differences = <?php echo json_encode($comparisonResult ?? []); ?>;
    const expectedJson = document.getElementById('expected-json');
    const actualJson = document.getElementById('actual-json');
    
    if (!differences.length) return;
    
    // Create highlighted versions
    let expectedHighlighted = expectedJson.textContent;
    let actualHighlighted = actualJson.textContent;
    
    differences.forEach(difference => {
        const path = difference.path;
        const expectedValue = difference.expected;
        const actualValue = difference.actual;
        
        // Simple highlighting - in a real implementation, you'd want more sophisticated JSON parsing
        if (difference.type === 'value_mismatch') {
            // Highlight the different values
            expectedHighlighted = expectedHighlighted.replace(
                new RegExp(escapeRegExp(expectedValue), 'g'),
                `<span class="highlight-expected">${expectedValue}</span>`
            );
            actualHighlighted = actualHighlighted.replace(
                new RegExp(escapeRegExp(actualValue), 'g'),
                `<span class="highlight-actual">${actualValue}</span>`
            );
        }
    });
    
    expectedJson.innerHTML = expectedHighlighted;
    actualJson.innerHTML = actualHighlighted;
}

function addDifferenceHandlers() {
    const differenceItems = document.querySelectorAll('.difference-item');
    
    differenceItems.forEach(item => {
        item.addEventListener('click', function() {
            // Remove active class from all items
            differenceItems.forEach(i => i.classList.remove('active'));
            
            // Add active class to clicked item
            this.classList.add('active');
            
            // Scroll to the difference
            this.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });
}

function escapeRegExp(string) {
    return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

// Copy JSON to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        showNotification('success', 'Copied to clipboard!');
    }).catch(function(err) {
        showNotification('error', 'Failed to copy to clipboard');
    });
}

// Add copy buttons
document.addEventListener('DOMContentLoaded', function() {
    const jsonDisplays = document.querySelectorAll('.json-display');
    
    jsonDisplays.forEach(display => {
        const copyButton = document.createElement('button');
        copyButton.className = 'copy-button';
        copyButton.innerHTML = '<i class="fas fa-copy"></i>';
        copyButton.title = 'Copy to clipboard';
        copyButton.onclick = function() {
            const pre = display.querySelector('pre');
            copyToClipboard(pre.textContent);
        };
        
        display.appendChild(copyButton);
    });
});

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
</script> 