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
    <?php echo $breadcrumbs; ?>

    <div class="form-container">
        <form id="promptForm" class="prompt-form">
            <input type="hidden" id="id" name="id" value="<?php echo $prompt['id']; ?>">
            
            <div class="form-row">
                <div class="form-group inline">
                    <label for="name">Prompt Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($prompt['name']); ?>" required>
                    <div class="form-error" id="nameError"></div>
                </div>
                
                <div class="form-group inline">
                    <label for="client_id">Client <span class="required">*</span></label>
                    <select id="client_id" name="client_id" required>
                        <option value="">Select Client</option>
                        <?php foreach ($clients as $client): ?>
                        <option value="<?php echo $client['id']; ?>" <?php echo ($prompt['client_id'] === $client['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($client['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-error" id="clientError"></div>
                </div>
            </div>
            
            <div class="form-group full-width">
                <label for="instructions">Instructions <span class="required">*</span></label>
                <textarea id="instructions" name="instructions" rows="15" required><?php echo htmlspecialchars($prompt['instructions']); ?></textarea>
                <div class="form-error" id="instructionsError"></div>
                <div class="form-help">
                    Enter the prompt instructions that will be used for this client.
                </div>
            </div>
            
            <div class="form-actions">
                <button type="button" id="cancelButton" class="button secondary">Cancel</button>
                <button type="submit" id="saveButton" class="button primary">Update Prompt</button>
            </div>
        </form>
    </div>
</div>
