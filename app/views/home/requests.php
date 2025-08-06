<?php 
    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
?>

<div class="home-container">
    <div class="dashboard-header">
        <h1 class="page-title">Request Logs</h1>
    </div>
    <?php echo $breadcrumbs; ?>

    <!-- Statistics Section -->
    <div class="statistics-container">
        <div class="stat-card total-requests">
            <div class="stat-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value"><?php echo number_format($statistics['total']); ?></div>
                <div class="stat-label">Total Requests</div>
            </div>
        </div>
        
        <div class="stat-card cost-stats">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value"><?php echo number_format($statistics['cost']['total'] ?? 0, 4); ?></div>
                <div class="stat-label">Total Cost</div>
                <div class="cost-details">
                    <div class="cost-detail-item">
                        <span class="cost-label">Avg:</span>
                        <span class="cost-value"><?php echo number_format($statistics['cost']['average'] ?? 0, 4); ?></span>
                    </div>
                    <div class="cost-detail-item">
                        <span class="cost-label">Min:</span>
                        <span class="cost-value"><?php echo number_format($statistics['cost']['min'] ?? 0, 4); ?></span>
                    </div>
                    <div class="cost-detail-item">
                        <span class="cost-label">Max:</span>
                        <span class="cost-value"><?php echo number_format($statistics['cost']['max'] ?? 0, 4); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Status Statistics -->
        <div class="stat-card status-stats">
            <h3>By Status</h3>
            <div class="stat-chart">
                <?php foreach ($statistics['by_status'] as $status => $count): ?>
                <div class="stat-bar-item">
                    <div class="stat-bar-label"><?php echo htmlspecialchars($status); ?></div>
                    <div class="stat-bar-container">
                        <div class="stat-bar" style="width: <?php echo min(100, ($count / $statistics['total']) * 100); ?>%"></div>
                    </div>
                    <div class="stat-bar-value"><?php echo number_format($count); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Type Statistics -->
        <div class="stat-card type-stats">
            <h3>By Type</h3>
            <div class="stat-chart">
                <?php foreach ($statistics['by_type'] as $type => $count): ?>
                <div class="stat-bar-item">
                    <div class="stat-bar-label"><?php echo htmlspecialchars($type); ?></div>
                    <div class="stat-bar-container">
                        <div class="stat-bar" style="width: <?php echo min(100, ($count / $statistics['total']) * 100); ?>%"></div>
                    </div>
                    <div class="stat-bar-value"><?php echo number_format($count); ?></div>
                </div>
                <?php endforeach; ?>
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
    </div>

    <!-- Filter Section -->
    <div class="filter-container">
        <form id="filterForm" method="get" action="<?php echo $basePath; ?>/home/requests">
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
                <label for="status">Status:</label>
                <select id="status" name="status">
                    <option value="">All Statuses</option>
                    <?php foreach ($statuses as $statusValue => $statusLabel): ?>
                    <option value="<?php echo htmlspecialchars($statusValue); ?>" <?php echo ($filters['status'] === $statusValue) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($statusLabel); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
                        
            <div class="filter-group">
                <label for="type">Type:</label>
                <select id="type" name="type">
                    <option value="">All Types</option>
                    <?php foreach ($types as $typeOption): ?>
                    <option value="<?php echo $typeOption; ?>" <?php echo ($filters['type'] === $typeOption) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($typeOption); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="filter-button">Apply Filters</button>
            <a href="<?php echo $basePath; ?>/home/requests" class="reset-button">Reset</a>
        </form>
    </div>

    <!-- Request Logs Table -->
    <div class="table-container">
        <table class="batch-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Created On</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Cost</th>
                    <th>Comments</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($requestLogs)): ?>
                <tr>
                    <td colspan="7" class="no-records">No request logs found</td>
                </tr>
                <?php else: ?>
                <?php foreach ($requestLogs as $log): ?>
                <tr>
                    <td><?php echo $log['auto_id']; ?></td>
                    <td><?php echo htmlspecialchars($log['client_name'] ?? 'Unknown'); ?></td>
                    <td><?php echo $log['created_at']; ?></td>
                    <td><?php echo htmlspecialchars($log['type'] ?? 'N/A'); ?></td>
                    <td>
                        <span class="status-badge <?php echo strtolower($log['status']); ?>">
                            <?php echo htmlspecialchars($log['status']); ?>
                        </span>
                    </td>
                    <td><?php echo number_format($log['cost'] ?? 0, 4); ?></td>
                    <td>
                        <?php if (!empty($log['comments'])): ?>
                        <div class="comments-preview">
                            <?php echo htmlspecialchars(substr($log['comments'], 0, 50)) . (strlen($log['comments']) > 50 ? '...' : ''); ?>
                            <span class="comments-tooltip"><?php echo htmlspecialchars($log['comments']); ?></span>
                        </div>
                        <?php else: ?>
                        <span class="text-muted">No comments</span>
                        <?php endif; ?>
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
        <a href="<?php echo $basePath; ?>/home/requests?page=1<?php echo (!empty($filters['client_id'])) ? '&client_id=' . urlencode($filters['client_id']) : ''; ?><?php echo (!empty($filters['status'])) ? '&status=' . urlencode($filters['status']) : ''; ?><?php echo (!empty($filters['type'])) ? '&type=' . urlencode($filters['type']) : ''; ?>" class="pagination-link first">
            <i class="fas fa-angle-double-left"></i>
        </a>
        <a href="<?php echo $basePath; ?>/home/requests?page=<?php echo $currentPage - 1; ?><?php echo (!empty($filters['client_id'])) ? '&client_id=' . urlencode($filters['client_id']) : ''; ?><?php echo (!empty($filters['status'])) ? '&status=' . urlencode($filters['status']) : ''; ?><?php echo (!empty($filters['type'])) ? '&type=' . urlencode($filters['type']) : ''; ?>" class="pagination-link prev">
            <i class="fas fa-angle-left"></i>
        </a>
        <?php endif; ?>
        
        <div class="pagination-info">
            Page <?php echo $currentPage; ?> of <?php echo $totalPages; ?>
        </div>
        
        <?php if ($currentPage < $totalPages): ?>
        <a href="<?php echo $basePath; ?>/home/requests?page=<?php echo $currentPage + 1; ?><?php echo (!empty($filters['client_id'])) ? '&client_id=' . urlencode($filters['client_id']) : ''; ?><?php echo (!empty($filters['status'])) ? '&status=' . urlencode($filters['status']) : ''; ?><?php echo (!empty($filters['type'])) ? '&type=' . urlencode($filters['type']) : ''; ?>" class="pagination-link next">
            <i class="fas fa-angle-right"></i>
        </a>
        <a href="<?php echo $basePath; ?>/home/requests?page=<?php echo $totalPages; ?><?php echo (!empty($filters['client_id'])) ? '&client_id=' . urlencode($filters['client_id']) : ''; ?><?php echo (!empty($filters['status'])) ? '&status=' . urlencode($filters['status']) : ''; ?><?php echo (!empty($filters['type'])) ? '&type=' . urlencode($filters['type']) : ''; ?>" class="pagination-link last">
            <i class="fas fa-angle-double-right"></i>
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
