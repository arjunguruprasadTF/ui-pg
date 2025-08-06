<?php 
    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
?>

<div class="testsuite-container">
    <div class="dashboard-header">
        <h1 class="page-title">Test Suites</h1>
        <a href="<?php echo $basePath; ?>/testsuite/create" class="button primary">
            <i class="fas fa-plus"></i> Create New Suite
        </a>
    </div>
    <?php echo $breadcrumbs ?? ''; ?>

    <!-- Search Form -->
    <div class="search-section">
        <form method="GET" action="<?php echo $basePath; ?>/testsuite" class="search-form">
            <div class="search-input-group">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search ?? ''); ?>" 
                       placeholder="Search test suites..." class="search-input">
                <button type="submit" class="search-button">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>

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

    <!-- Test Suites List -->
    <div class="testsuite-list">
        <?php if (empty($suites)): ?>
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <h3>No Test Suites Found</h3>
                <p><?php echo $search ? 'No test suites match your search criteria.' : 'You haven\'t created any test suites yet.'; ?></p>
                <?php if (!$search): ?>
                    <a href="<?php echo $basePath; ?>/testsuite/create" class="button primary">
                        <i class="fas fa-plus"></i> Create Your First Suite
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="testsuite-grid">
                <?php foreach ($suites as $suite): ?>
                    <div class="testsuite-card">
                        <div class="card-header">
                            <h3 class="suite-name"><?php echo htmlspecialchars($suite['name']); ?></h3>
                            <div class="suite-actions">

                                <a href="<?php echo $basePath; ?>/testsuite/show/<?php echo $suite['id']; ?>" 
                                   class="action-button view" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo $basePath; ?>/testsuite/edit/<?php echo $suite['id']; ?>" 
                                   class="action-button edit" title="Edit Suite">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="action-button delete" 
                                        onclick="confirmDelete(<?php echo $suite['id']; ?>, '<?php echo htmlspecialchars($suite['name']); ?>')"
                                        title="Delete Suite">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <?php if (!empty($suite['description'])): ?>
                                <p class="suite-description"><?php echo htmlspecialchars($suite['description']); ?></p>
                            <?php endif; ?>
                            
                            <div class="suite-stats">
                                <div class="stat-item">
                                    <i class="fas fa-file"></i>
                                    <span><?php echo $suite['file_count']; ?> files</span>
                                </div>
                                <div class="stat-item">
                                    <i class="fas fa-calendar"></i>
                                    <span><?php echo date('M j, Y', strtotime($suite['created_at'])); ?></span>
                                </div>
                                <div class="stat-item">
                                    <i class="fas fa-calendar"></i>
                                    <span><?php echo date('M j, Y', strtotime($suite['created_at'])); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <a href="<?php echo $basePath; ?>/testsuite/show/<?php echo $suite['id']; ?>" 
                               class="button secondary full-width">
                                <i class="fas fa-folder-open"></i> View Suite
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?php echo $basePath; ?>/testsuite?page=<?php echo ($currentPage - 1); ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                           class="page-link">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++): ?>
                        <a href="<?php echo $basePath; ?>/testsuite?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                           class="page-link <?php echo $i == $currentPage ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?php echo $basePath; ?>/testsuite?page=<?php echo ($currentPage + 1); ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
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
<div id="deleteModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Delete Test Suite</h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to delete the test suite "<span id="suiteNameToDelete"></span>"?</p>
            <p class="warning">This action cannot be undone. All files in this suite will also be deleted.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="button secondary" onclick="closeDeleteModal()">Cancel</button>
            <form method="POST" id="deleteForm" style="display: inline;">
                <button type="submit" class="button danger">Delete Suite</button>
            </form>
        </div>
    </div>
</div>

<script>
function confirmDelete(suiteId, suiteName) {
    document.getElementById('suiteNameToDelete').textContent = suiteName;
    document.getElementById('deleteForm').action = '<?php echo $basePath; ?>/testsuite/delete/' + suiteId;
    document.getElementById('deleteModal').style.display = 'block';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

// Close modal when clicking on X or outside the modal
document.querySelector('.close').onclick = closeDeleteModal;
window.onclick = function(event) {
    const modal = document.getElementById('deleteModal');
    if (event.target == modal) {
        closeDeleteModal();
    }
}
</script> 