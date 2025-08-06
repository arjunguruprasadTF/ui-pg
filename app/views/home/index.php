<?php 
    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
?>

<div class="home-container">
    <div class="dashboard-header">
        <h1 class="page-title">Dashboard</h1>
    </div>

    <div class="statistics">
        <div class="stat-item">
            <h3>Total Prompts</h3>
            <p><?= $statistics['total'] ?></p>
        </div>
        <div class="stat-item">
            <h3>Recent Activity</h3>
            <ul>
                <?php foreach ($statistics['recent_activity'] as $activity): ?>
                    <li>
                        <strong><?= htmlspecialchars($activity['name']) ?></strong> 
                        by <?= htmlspecialchars($activity['created_by']) ?> 
                        on <?= date('Y-m-d H:i:s', strtotime($activity['created_at'])) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="table-container">
        <table class="batch-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Created On</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data)): ?>
                    <?php foreach ($data as $item): ?>
                        <tr>
                            <td><?php echo $item['id']; ?></td>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo date('F j, Y H:i', strtotime($item['created_at'])); ?></td>
                            <td><?php echo ($item['active'] == 1) ? "Active" : "Inactive"; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>