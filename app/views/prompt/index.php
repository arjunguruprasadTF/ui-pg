<?php 
    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
?>

<div class="prompt-container">
    <div class="dashboard-header">
        <h1 class="page-title">Prompts</h1>
        <a href="<?php echo $basePath; ?>/prompt/add" class="add-button">
            <i class="fas fa-plus"></i> Add New Prompt
        </a>
    </div>
    <?php echo $breadcrumbs; ?>

    <!-- Statistics Section -->
    <div class="statistics-container">
        <div class="stat-card total-prompts">
            <div class="stat-icon">
                <i class="fas fa-comment-alt"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value"><?php echo number_format($statistics['total']); ?></div>
                <div class="stat-label">Total Prompts</div>
            </div>
        </div>
        
        <!-- Client Statistics -->
        <div class="stat-card client-stats">
            <h3>Top Clients</h3>
            <div class="stat-chart">
                <?php 
                $maxClientCount = !empty($statistics['by_client']) ? max($statistics['by_client']) : 0;
                foreach ($statistics['by_client'] as $client => $count): 
                ?>
                <div class="stat-bar-item">
                    <div class="stat-bar-label"><?php echo htmlspecialchars($client); ?></div>
                    <div class="stat-bar-container">
                        <div class="stat-bar" style="width: <?php echo min(100, ($count / $maxClientCount) * 100); ?>%"></div>
                    </div>
                    <div class="stat-bar-value"><?php echo number_format($count); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="stat-card recent-activity">
            <h3>Recent Activity</h3>
            <div class="activity-list">
                <?php if (empty($statistics['recent_activity'])): ?>
                <div class="no-activity">No recent activity</div>
                <?php else: ?>
                <?php foreach ($statistics['recent_activity'] as $activity): ?>
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div class="activity-details">
                        <div class="activity-title"><?php echo htmlspecialchars($activity['name']); ?></div>
                        <div class="activity-meta">
                            <span class="activity-client"><?php echo htmlspecialchars($activity['client_name']); ?></span>
                            <span class="activity-user">by <?php echo htmlspecialchars($activity['username']); ?></span>
                            <span class="activity-time"><?php echo date('M j, Y', strtotime($activity['created_at'])); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-container">
        <form id="filterForm" method="get" action="<?php echo $basePath; ?>/prompt">
            <div class="filter-group">
                <label for="client_id">Client:</label>
                <select id="client_id" name="client_id">
                    <option value="">All Clients</option>
                    <?php foreach ($clients as $client): ?>
                    <option value="<?php echo $client['id']; ?>" <?php echo ($filters['client_id'] === $client['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($client['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="search">Search:</label>
                <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>" placeholder="Search by name or instructions">
            </div>
            
            <button type="submit" class="filter-button">Apply Filters</button>
            <a href="<?php echo $basePath; ?>/prompt" class="reset-button">Reset</a>
        </form>
    </div>

    <!-- Prompts Table -->
    <div class="table-container">
        <table class="prompt-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Client</th>
                    <th>Created By</th>
                    <th>Created On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($prompts)): ?>
                <tr>
                    <td colspan="6" class="no-records">No prompts found</td>
                </tr>
                <?php else: ?>
                <?php foreach ($prompts as $prompt): ?>
                <tr>
                    <td><?php echo $prompt['id']; ?></td>
                    <td><?php echo htmlspecialchars($prompt['name']); ?></td>
                    <td><?php echo htmlspecialchars($prompt['client_name'] ?? 'Unknown'); ?></td>
                    <td><?php echo htmlspecialchars($prompt['created_by'] ?? 'Unknown'); ?></td>
                    <td><?php echo date('M j, Y', strtotime($prompt['created_at'])); ?></td>
                    <td class="actions-cell">
                        <a href="<?php echo $basePath; ?>/prompt/edit/<?php echo $prompt['id']; ?>" class="action-button edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="action-button delete" title="Delete" data-id="<?php echo $prompt['id']; ?>" data-name="<?php echo htmlspecialchars($prompt['name']); ?>">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php if ($currentPage > 1): ?>
        <a href="<?php echo $basePath; ?>/prompt?page=1<?php echo (!empty($filters['client_id'])) ? '&client_id=' . urlencode($filters['client_id']) : ''; ?><?php echo (!empty($filters['search'])) ? '&search=' . urlencode($filters['search']) : ''; ?>" class="pagination-link first">
            <i class="fas fa-angle-double-left"></i>
        </a>
        <a href="<?php echo $basePath; ?>/prompt?page=<?php echo $currentPage - 1; ?><?php echo (!empty($filters['client_id'])) ? '&client_id=' . urlencode($filters['client_id']) : ''; ?><?php echo (!empty($filters['search'])) ? '&search=' . urlencode($filters['search']) : ''; ?>" class="pagination-link prev">
            <i class="fas fa-angle-left"></i>
        </a>
        <?php endif; ?>
        
        <div class="pagination-info">
            Page <?php echo $currentPage; ?> of <?php echo $totalPages; ?>
        </div>
        
        <?php if ($currentPage < $totalPages): ?>
        <a href="<?php echo $basePath; ?>/prompt?page=<?php echo $currentPage + 1; ?><?php echo (!empty($filters['client_id'])) ? '&client_id=' . urlencode($filters['client_id']) : ''; ?><?php echo (!empty($filters['search'])) ? '&search=' . urlencode($filters['search']) : ''; ?>" class="pagination-link next">
            <i class="fas fa-angle-right"></i>
        </a>
        <a href="<?php echo $basePath; ?>/prompt?page=<?php echo $totalPages; ?><?php echo (!empty($filters['client_id'])) ? '&client_id=' . urlencode($filters['client_id']) : ''; ?><?php echo (!empty($filters['search'])) ? '&search=' . urlencode($filters['search']) : ''; ?>" class="pagination-link last">
            <i class="fas fa-angle-double-right"></i>
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Confirm Delete</h2>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to delete the prompt "<span id="promptName"></span>"?</p>
            <p>This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
            <button id="cancelDelete" class="button secondary">Cancel</button>
            <button id="confirmDelete" class="button danger">Delete</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.action-button.delete');
    const deleteModal = document.getElementById('deleteModal');
    const promptNameSpan = document.getElementById('promptName');
    const closeButton = document.querySelector('.close');
    const cancelButton = document.getElementById('cancelDelete');
    const confirmButton = document.getElementById('confirmDelete');
    let promptIdToDelete = null;
    
    // Show delete confirmation modal
    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            promptIdToDelete = this.dataset.id;
            promptNameSpan.textContent = this.dataset.name;
            deleteModal.style.display = 'block';
        });
    });
    
    // Close modal when clicking the X
    closeButton.addEventListener('click', function() {
        deleteModal.style.display = 'none';
    });
    
    // Close modal when clicking Cancel
    cancelButton.addEventListener('click', function() {
        deleteModal.style.display = 'none';
    });
    
    // Close modal when clicking outside of it
    window.addEventListener('click', function(event) {
        if (event.target === deleteModal) {
            deleteModal.style.display = 'none';
        }
    });
    
    // Handle delete confirmation
    confirmButton.addEventListener('click', function() {
        if (promptIdToDelete) {
            // Send delete request
            const formData = new FormData();
            formData.append('id', promptIdToDelete);
            
            fetch('<?php echo $basePath; ?>/prompt/delete', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload the page to show updated list
                    window.location.reload();
                } else {
                    alert('Error: ' + data.message);
                    deleteModal.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while trying to delete the prompt.');
                deleteModal.style.display = 'none';
            });
        }
    });
});
</script>
