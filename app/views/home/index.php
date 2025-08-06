<?php 
    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
?>

<div class="home-container">
    <div class="dashboard-header">
        <h1 class="page-title">Clients Dashboard</h1>
        <button id="addClientBtn" class="add-client-btn">
            <i class="fas fa-plus"></i> Add New Client
        </button>
    </div>
    <?php echo $breadcrumbs; ?>

    <div class="table-container">
        <table class="batch-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Rate Limit</th>
                    <th>Client ID</th>
                    <th>Client Secret</th>
                    <th>Model</th>
                    <th>LLM Key</th>
                    <th>Temperature</th> 
                    <th>Max Tokens</th> 
                    <th>Created On</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                <tr>
                    <td><?php echo $client['auto_id']; ?></td>
                    <td><?php echo $client['name']; ?></td>
                    <td><?php echo $client['rate_limit']; ?></td>
                    <td><?php echo $client['id']; ?></td>
                    <td class="secret-cell">
                        <span class="secret-value hidden"><?php echo $client['secret']; ?></span>
                        <span class="secret-mask">••••••••••••</span>
                        <div class="secret-actions">
                            <i class="fas fa-eye secret-toggle" title="Show/Hide Secret"></i>
                            <i class="fas fa-copy secret-copy" title="Copy to Clipboard"></i>
                        </div>
                    </td>
                    <td><?php echo $client['model']; ?></td>
                    <td class="secret-cell">
                        <span class="secret-value hidden"><?php echo $client['llm_key']; ?></span>
                        <span class="secret-mask">••••••••••••</span>
                        <div class="secret-actions">
                            <i class="fas fa-eye secret-toggle" title="Show/Hide LLM Key"></i>
                            <i class="fas fa-copy secret-copy" title="Copy to Clipboard"></i>
                        </div>
                    </td>
                    <td><?php echo $client['temperature']; ?></td> 
                    <td><?php echo $client['max_tokens']; ?></td> 
                    <td><?php echo date('F j, Y H:i', strtotime($client['created_at']));  ?></td>
                    <td><?php echo ($client['active'] == 1) ? "Active" : "Inactive"; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Error Popup -->
    <div id="errorPopup" class="error-popup">
        <div class="error-content">
            <span id="errorMessage"></span>
        </div>
    </div>

<!-- Add Client Modal -->
<div id="addClientModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Client</h2>
            <span class="close-modal">&times;</span>
        </div>
        <div class="modal-body">
            <form id="addClientForm">
                <div class="form-group">
                    <label for="clientName">Client Name</label>
                    <input type="text" id="clientName" name="name" required>
                </div>
                <div class="form-group">
                    <label for="rateLimit">Rate Limit</label>
                    <input type="number" id="rateLimit" name="rate_limit" required min="1">
                </div>
                <div class="form-group">
                    <label for="clientModel">Model</label>
                    <select id="clientModel" name="model">
                        <?php foreach ($models as $model): ?>
                            <option value="<?php echo $model; ?>"><?php echo $model; ?></option>
                        <?php endforeach; ?>
                        <option value="other">Others</option>
                    </select>
                </div>
                <div class="form-group" id="customModelContainer">
                    <label for="customModel">Model Name</label>
                    <input type="text" id="customModel" name="custom_model" placeholder="Enter Model Name">
                </div>
                <div class="form-group">
                    <label for="llmKey">LLM Key</label>
                    <input type="text" id="llmKey" name="llm_key" required>
                </div>
                <div class="form-group">
                    <label for="temperature">Temperature</label>
                    <input type="number" id="temperature" name="temperature" step="0.01" min="0" max="1" required>
                </div>
                <div class="form-group">
                    <label for="maxTokens">Max Tokens</label>
                    <input type="number" id="maxTokens" name="max_tokens" required>
                </div>
                <div class="form-group">
                    <label for="clientStatus">Status</label>
                    <select id="clientStatus" name="active">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="button" id="cancelAddClient" class="btn-cancel">Cancel</button>
                    <button type="submit" class="btn-submit">Add Client</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initially hide the custom model container
    const customModelContainer = document.getElementById('customModelContainer');
    if (customModelContainer) {
        customModelContainer.style.display = 'none';
    }
    
    // Show/hide custom model input based on select value
    const modelSelect = document.getElementById('clientModel');
    
    if (modelSelect && customModelContainer) {
        // Check initial value
        if (modelSelect.value === 'other') {
            customModelContainer.style.display = 'block';
        }
        
        // Add change event listener
        modelSelect.addEventListener('change', function() {
            console.log('Model select changed to:', this.value);
            if (this.value === 'other') {
                customModelContainer.style.display = 'block';
                document.getElementById('customModel').required = true;
            } else {
                customModelContainer.style.display = 'none';
                document.getElementById('customModel').required = false;
            }
        });
    }
    
    // Form submission handling
    const addClientForm = document.getElementById('addClientForm');
    if (addClientForm) {
        let isSubmitting = false;

        addClientForm.addEventListener('submit', function(e) {
            e.preventDefault();

             // Prevent double submission
            if (isSubmitting) {
                return;
            }
            
            isSubmitting = true;
            const submitButton = this.querySelector('button[type="submit"]');
            submitButton.disabled = true;

            const formData = new FormData(this);
            formData.append('temperature', document.getElementById('temperature').value);
            formData.append('max_tokens', document.getElementById('maxTokens').value);
            const basePath = '<?php echo $basePath; ?>';
            
            fetch(`${basePath}/home/addClient`, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload page to show new client
                    window.location.reload();
                } else {
                    // Show error message
                    const errorPopup = document.getElementById('errorPopup');
                    const errorMessage = document.getElementById('errorMessage');
                    errorMessage.textContent = data.message;
                    errorPopup.classList.add('show');
                    
                    // Hide error after 3 seconds
                    setTimeout(() => {
                        errorPopup.classList.remove('show');
                    }, 3000);

                    // Re-enable the submit button
                    isSubmitting = false;
                    submitButton.disabled = false;

                }
            })
            .catch(error => {
                console.error('Error:', error);
                isSubmitting = false;
                submitButton.disabled = false;
            });
        });
    }
});
</script>