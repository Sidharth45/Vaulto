<?php
// Get selected category and type filters
$selected_category = $_GET['category'] ?? 'all';
$selected_type = $_GET['type'] ?? 'all';

// Fetch all categories for dropdown and tabs
$stmt = $pdo->prepare('SELECT * FROM categories ORDER BY name ASC');
$stmt->execute();
$categories = $stmt->fetchAll();

// Build query based on filters
$query = 'SELECT s.*, c.name as category_name FROM storage s LEFT JOIN categories c ON s.category_id = c.id WHERE s.user_id = ?';
$params = [$_SESSION['user_id']];

if ($selected_category !== 'all') {
    $query .= ' AND s.category_id = ?';
    $params[] = $selected_category;
}

if ($selected_type !== 'all') {
    $query .= ' AND s.content_type = ?';
    $params[] = $selected_type;
}

$query .= ' ORDER BY s.created_at DESC';

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$storage_items = $stmt->fetchAll();
?>

<!-- Category Filter Tabs -->
<?php if (!empty($categories)): ?>
<div class="category-tabs">
    <a href="?page=storage&category=all&type=<?php echo $selected_type; ?>" class="category-tab <?php echo $selected_category === 'all' ? 'active' : ''; ?>">
        <span class="tab-icon">📋</span>
        <span class="tab-label">All</span>
    </a>
    <?php foreach ($categories as $category): ?>
        <a href="?page=storage&category=<?php echo $category['id']; ?>&type=<?php echo $selected_type; ?>" class="category-tab <?php echo $selected_category == $category['id'] ? 'active' : ''; ?>">
            <span class="tab-icon">📁</span>
            <span class="tab-label"><?php echo htmlspecialchars($category['name']); ?></span>
        </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header-with-filters">
        <h2><?php 
            if ($selected_category === 'all') {
                echo 'All Items';
            } else {
                $cat = array_filter($categories, fn($c) => $c['id'] == $selected_category);
                echo !empty($cat) ? htmlspecialchars(reset($cat)['name']) : 'Your Files';
            }
        ?></h2>
        
        <!-- Type Filter Toggles (Only show when a specific category is selected) -->
        <?php if ($selected_category !== 'all'): ?>
        <div class="type-filters-inline">
            <a href="?page=storage&category=<?php echo $selected_category; ?>&type=all" class="type-filter-btn-small <?php echo $selected_type === 'all' ? 'active' : ''; ?>">
                <span>📋</span> All
            </a>
            <a href="?page=storage&category=<?php echo $selected_category; ?>&type=link" class="type-filter-btn-small <?php echo $selected_type === 'link' ? 'active' : ''; ?>">
                <span>🔗</span> Links
            </a>
            <a href="?page=storage&category=<?php echo $selected_category; ?>&type=attachment" class="type-filter-btn-small <?php echo $selected_type === 'attachment' ? 'active' : ''; ?>">
                <span>📄</span> Attachments
            </a>
            <a href="?page=storage&category=<?php echo $selected_category; ?>&type=text" class="type-filter-btn-small <?php echo $selected_type === 'text' ? 'active' : ''; ?>">
                <span>📝</span> Text
            </a>
        </div>
        <?php endif; ?>
    </div>
    
    <?php if (empty($storage_items)): ?>
        <p style="color: #999;">No files uploaded yet.</p>
    <?php else: ?>
        <div class="storage-cards-grid">
            <?php foreach ($storage_items as $item): ?>
                <div class="storage-card">
                    <div class="storage-card-header">
                        <div class="storage-card-icon">
                            <?php 
                            echo match($item['content_type']) {
                                'link' => '🔗',
                                'text' => '📝',
                                default => '📄'
                            };
                            ?>
                        </div>
                        <span class="storage-type-badge <?php echo $item['content_type']; ?>">
                            <?php echo ucfirst($item['content_type']); ?>
                        </span>
                    </div>
                    <div class="storage-card-content">
                        <h3 class="storage-card-title"><?php echo htmlspecialchars($item['title']); ?></h3>
                        <p class="storage-card-description">
                            <?php 
                            if ($item['content_type'] === 'link') {
                                echo htmlspecialchars($item['link_url']);
                            } elseif ($item['content_type'] === 'attachment') {
                                $file_names = json_decode($item['file_name'], true);
                                if (is_array($file_names)) {
                                    echo count($file_names) . ' file' . (count($file_names) > 1 ? 's' : '');
                                } else {
                                    echo htmlspecialchars($item['file_name']);
                                }
                            } else {
                                $preview = substr($item['text_content'], 0, 100);
                                echo htmlspecialchars($preview) . (strlen($item['text_content']) > 100 ? '...' : '');
                            }
                            ?>
                        </p>
                        <p class="storage-card-date">
                            <span class="category-label">📁</span> 
                            <?php echo htmlspecialchars($item['category_name'] ?? 'Uncategorized'); ?>
                        </p>
                    </div>
                    <div class="storage-card-actions">
                        <?php if ($item['content_type'] === 'link'): ?>
                            <a href="<?php echo htmlspecialchars($item['link_url']); ?>" target="_blank" class="btn-view">
                                <span>🌐</span> View Site
                            </a>
                        <?php elseif ($item['content_type'] === 'attachment'): ?>
                            <a href="api/view_file.php?id=<?php echo $item['id']; ?>" target="_blank" class="btn-view">
                                <span>📎</span> View Attachment
                            </a>
                        <?php else: ?>
                            <a href="view_text.php?id=<?php echo $item['id']; ?>" target="_blank" class="btn-view">
                                <span>📝</span> View Text
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Add Storage Modal -->
<div id="addStorageModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Item</h2>
            <span class="modal-close" onclick="closeAddStorageModal()">&times;</span>
        </div>
        <form id="addStorageForm" onsubmit="submitStorage(event)" enctype="multipart/form-data">
            <div class="form-group">
                <label for="storage_title">Title <span style="color: #dc2626;">*</span></label>
                <input type="text" id="storage_title" name="storage_title" required autofocus>
            </div>
            
            <!-- Category Selection -->
            <div class="form-group">
                <label for="category_id">Category <span style="color: #dc2626;">*</span></label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select a category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Toggle Buttons -->
            <div class="form-group">
                <label>Type <span style="color: #dc2626;">*</span></label>
                <div class="toggle-buttons">
                    <button type="button" class="toggle-btn active" data-type="link" onclick="switchContentType('link')">
                        🔗 Link
                    </button>
                    <button type="button" class="toggle-btn" data-type="attachment" onclick="switchContentType('attachment')">
                        📎 Attachment
                    </button>
                    <button type="button" class="toggle-btn" data-type="text" onclick="switchContentType('text')">
                        📝 Text
                    </button>
                </div>
                <input type="hidden" id="content_type" name="content_type" value="link">
            </div>
            
            <!-- Link Field -->
            <div class="form-group content-field" id="link-field">
                <label for="link_url">URL <span style="color: #dc2626;">*</span></label>
                <input type="url" id="link_url" name="link_url" placeholder="https://example.com" required>
            </div>
            
            <!-- Attachment Field -->
            <div class="form-group content-field" id="attachment-field" style="display: none;">
                <label for="storage_file">Files <span style="color: #dc2626;">*</span></label>
                <div id="file-inputs-container">
                    <input type="file" name="storage_files[]" class="file-input" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar" required>
                </div>
                <button type="button" class="btn-add-file" onclick="addFileInput()">
                    <span>➕</span> Add Another File
                </button>
            </div>
            
            <!-- Text Field -->
            <div class="form-group content-field" id="text-field" style="display: none;">
                <label for="text_content">Content <span style="color: #dc2626;">*</span></label>
                <textarea id="text_content" name="text_content" rows="5" placeholder="Enter your text here..." required></textarea>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeAddStorageModal()">Cancel</button>
                <button type="submit" class="btn-primary">
                    <span class="btn-icon">✓</span>
                    Submit
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddStorageModal() {
    document.getElementById('addStorageModal').style.display = 'flex';
    document.getElementById('storage_title').focus();
    switchContentType('link'); // Default to link
}

function closeAddStorageModal() {
    document.getElementById('addStorageModal').style.display = 'none';
    document.getElementById('addStorageForm').reset();
    
    // Reset file inputs to just one
    const container = document.getElementById('file-inputs-container');
    container.innerHTML = '<input type="file" name="storage_files[]" class="file-input" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar" required>';
    
    switchContentType('link'); // Reset to default
}

function switchContentType(type) {
    // Update hidden input
    document.getElementById('content_type').value = type;
    
    // Update toggle buttons
    document.querySelectorAll('.toggle-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.type === type) {
            btn.classList.add('active');
        }
    });
    
    // Hide all content fields
    document.querySelectorAll('.content-field').forEach(field => {
        field.style.display = 'none';
        // Remove required attribute from all inputs
        field.querySelectorAll('input, textarea').forEach(input => {
            input.removeAttribute('required');
        });
    });
    
    // Show selected field and make it required
    const selectedField = document.getElementById(type + '-field');
    if (selectedField) {
        selectedField.style.display = 'block';
        const input = selectedField.querySelector('input, textarea');
        if (input && type !== 'attachment') {
            input.setAttribute('required', 'required');
        }
        // For attachments, require at least one file
        if (type === 'attachment') {
            const firstFileInput = selectedField.querySelector('.file-input');
            if (firstFileInput) {
                firstFileInput.setAttribute('required', 'required');
            }
        }
    }
}

function addFileInput() {
    const container = document.getElementById('file-inputs-container');
    const newInput = document.createElement('div');
    newInput.className = 'file-input-wrapper';
    newInput.innerHTML = `
        <input type="file" name="storage_files[]" class="file-input" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar" required>
        <button type="button" class="btn-remove-file" onclick="removeFileInput(this)">✕</button>
    `;
    container.appendChild(newInput);
}

function removeFileInput(button) {
    button.parentElement.remove();
}

function submitStorage(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    
    fetch('api/add_storage.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Failed to add item');
        }
    })
    .catch(error => {
        alert('An error occurred. Please try again.');
    });
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('addStorageModal');
    if (event.target === modal) {
        closeAddStorageModal();
    }
}
</script>
