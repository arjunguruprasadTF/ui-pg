<?php 
    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
?>

<div class="testsuite-form-container">
    <div class="dashboard-header">
        <h1 class="page-title">Edit Test Suite</h1>
        <a href="<?php echo $basePath; ?>/testsuite" class="back-button">
            <i class="fas fa-arrow-left"></i> Back to Test Suites
        </a>
    </div>
    <?php echo $breadcrumbs ?? ''; ?>

    <div class="form-container">
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger">
                <?php echo $_SESSION['error_message']; ?>
                <?php unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="<?php echo $basePath; ?>/testsuite/update/<?php echo $suite['id']; ?>" class="testsuite-form">
            <div class="form-group">
                <label for="name">Suite Name <span class="required">*</span></label>
                <input type="text" id="name" name="name" required 
                       placeholder="Enter test suite name" 
                       value="<?php echo htmlspecialchars($suite['name']); ?>">
                <small class="form-help">Choose a descriptive name for your test suite</small>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" 
                          placeholder="Describe what this test suite is for..."><?php echo htmlspecialchars($suite['description']); ?></textarea>
                <small class="form-help">Optional description to help you remember what this suite is for</small>
            </div>
            

            
            <div class="suite-info">
                <div class="info-item">
                    <strong>Created:</strong> <?php echo date('M j, Y \a\t g:i A', strtotime($suite['created_at'])); ?>
                </div>
                <?php if ($suite['updated_at']): ?>
                    <div class="info-item">
                        <strong>Last Updated:</strong> <?php echo date('M j, Y \a\t g:i A', strtotime($suite['updated_at'])); ?>
                    </div>
                <?php endif; ?>
                <div class="info-item">
                    <strong>Suite ID:</strong> <?php echo $suite['id']; ?>
                </div>
            </div>
            
            <div class="form-actions">
                <a href="<?php echo $basePath; ?>/testsuite" class="button secondary">Cancel</a>
                <button type="submit" class="button primary">Update Test Suite</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.testsuite-form');
    const nameInput = document.getElementById('name');
    
    form.addEventListener('submit', function(e) {
        const name = nameInput.value.trim();
        
        if (!name) {
            e.preventDefault();
            alert('Please enter a suite name');
            nameInput.focus();
            return;
        }
        
        if (name.length < 3) {
            e.preventDefault();
            alert('Suite name must be at least 3 characters long');
            nameInput.focus();
            return;
        }
        
        if (name.length > 100) {
            e.preventDefault();
            alert('Suite name must be less than 100 characters');
            nameInput.focus();
            return;
        }
    });
});
</script> 