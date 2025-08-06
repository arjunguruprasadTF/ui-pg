<?php 
    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
?>

<div class="prompt-form-container">
    <div class="dashboard-header">
        <h1 class="page-title">Edit Prompt</h1>
        <a href="<?php echo $basePath; ?>/prompt" class="back-button">
            <i class="fas fa-arrow-left"></i> Back to Prompts
        </a>
    </div>
    <?php echo $breadcrumbs ?? ''; ?>

    <div class="form-container">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form id="promptForm" class="prompt-form" method="post" action="<?php echo $basePath; ?>/prompt/save">
            <input type="hidden" id="id" name="id" value="<?php echo $prompt['id']; ?>">
            
            <div class="form-row">
                <div class="form-group inline">
                    <label for="name">Prompt Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($prompt['name']); ?>" required>
                    <div class="form-error" id="nameError"></div>
                </div>
            </div>
            
            <div class="form-group full-width">
                <label for="instructions">Instructions <span class="required">*</span></label>
                <textarea id="instructions" name="instructions" rows="15" required><?php echo htmlspecialchars($prompt['instructions']); ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="button" id="cancelButton" class="button secondary" onclick="window.location.href='<?php echo $basePath; ?>/prompt'">Cancel</button>
                <button type="submit" id="saveButton" class="button primary">Update Prompt</button>
            </div>
        </form>
    </div>
</div>