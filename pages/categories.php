<?php
// Fetch all categories with item counts for current user
$stmt = $pdo->prepare('
    SELECT c.*, COUNT(CASE WHEN s.user_id = ? THEN s.id END) as item_count 
    FROM categories c 
    LEFT JOIN storage s ON c.id = s.category_id AND s.user_id = ?
    GROUP BY c.id 
    ORDER BY c.name ASC
');
$stmt->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
$categories = $stmt->fetchAll();
?>

<div class="card">
    <div class="card-header">
        <h2>Your Categories</h2>
        <div class="header-actions">
            <button class="btn-primary" onclick="openAddCategoryModal()">
                <span class="btn-icon">➕</span>
                Add
            </button>
            <button class="btn-update" onclick="openUpdateCategoryModal()">
                <span class="btn-icon">✏️</span>
                Update
            </button>
            <button class="btn-delete-action" onclick="openDeleteCategoryModal()">
                <span class="btn-icon">🗑️</span>
                Delete
            </button>
        </div>
    </div>
</div>

<?php if (empty($categories)): ?>
    <div class="card">
        <p style="color: #999;">No categories created yet. Click "Add" to create your first category.</p>
    </div>
<?php else: ?>
    <div class="category-cards-grid">
        <?php foreach ($categories as $category): ?>
            <div class="category-card">
                <div class="category-card-icon">📁</div>
                <div class="category-card-content">
                    <h3 class="category-card-title"><?php echo htmlspecialchars($category['name']); ?></h3>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Update Category Modal -->
<div id="updateCategoryModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Update Category</h2>
            <span class="modal-close" onclick="closeUpdateCategoryModal()">&times;</span>
        </div>
        <form id="updateCategoryForm" onsubmit="submitUpdateCategory(event)">
            <div class="form-group">
                <label for="update_category_select">Select Category <span style="color: #dc2626;">*</span></label>
                <select id="update_category_select" name="category_id" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="update_category_name">New Category Name <span style="color: #dc2626;">*</span></label>
                <input type="text" id="update_category_name" name="category_name" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeUpdateCategoryModal()">Cancel</button>
                <button type="submit" class="btn-primary">
                    <span class="btn-icon">✓</span>
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Category Modal -->
<div id="deleteCategoryModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Delete Category</h2>
            <span class="modal-close" onclick="closeDeleteCategoryModal()">&times;</span>
        </div>
        <form id="deleteCategoryForm" onsubmit="submitDeleteCategory(event)">
            <div class="form-group">
                <label for="delete_category_select">Select Category <span style="color: #dc2626;">*</span></label>
                <select id="delete_category_select" name="category_id" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <p style="color: #dc2626; font-size: 14px; margin-top: 12px;">
                <strong>Note:</strong> Items in this category will not be deleted, but will become uncategorized.
            </p>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeDeleteCategoryModal()">Cancel</button>
                <button type="submit" class="btn-danger">
                    <span class="btn-icon">✓</span>
                    Delete
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Add Category Modal -->
<div id="addCategoryModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Category</h2>
            <span class="modal-close" onclick="closeAddCategoryModal()">&times;</span>
        </div>
        <form id="addCategoryForm" onsubmit="submitCategory(event)">
            <div class="form-group">
                <label for="category_name">Category Name <span style="color: #dc2626;">*</span></label>
                <input type="text" id="category_name" name="category_name" required autofocus>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeAddCategoryModal()">Cancel</button>
                <button type="submit" class="btn-primary">
                    <span class="btn-icon">✓</span>
                    Submit
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddCategoryModal() {
    document.getElementById('addCategoryModal').style.display = 'flex';
    document.getElementById('category_name').focus();
}

function closeAddCategoryModal() {
    document.getElementById('addCategoryModal').style.display = 'none';
    document.getElementById('addCategoryForm').reset();
}

function submitCategory(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    
    fetch('api/add_category.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Failed to add category');
        }
    })
    .catch(error => {
        alert('An error occurred. Please try again.');
    });
}

function openUpdateCategoryModal() {
    document.getElementById('updateCategoryModal').style.display = 'flex';
    document.getElementById('update_category_select').focus();
}

function closeUpdateCategoryModal() {
    document.getElementById('updateCategoryModal').style.display = 'none';
    document.getElementById('updateCategoryForm').reset();
}

function submitUpdateCategory(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    
    fetch('api/update_category.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Failed to update category');
        }
    })
    .catch(error => {
        alert('An error occurred. Please try again.');
    });
}

function openDeleteCategoryModal() {
    document.getElementById('deleteCategoryModal').style.display = 'flex';
    document.getElementById('delete_category_select').focus();
}

function closeDeleteCategoryModal() {
    document.getElementById('deleteCategoryModal').style.display = 'none';
    document.getElementById('deleteCategoryForm').reset();
}

function submitDeleteCategory(event) {
    event.preventDefault();
    
    const select = document.getElementById('delete_category_select');
    const categoryName = select.options[select.selectedIndex].text;
    
    if (!confirm(`Are you sure you want to delete "${categoryName}"?`)) {
        return;
    }
    
    const formData = new FormData(event.target);
    
    fetch('api/delete_category.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Failed to delete category');
        }
    })
    .catch(error => {
        alert('An error occurred. Please try again.');
    });
}

// Close modal when clicking outside
window.onclick = function(event) {
    const addModal = document.getElementById('addCategoryModal');
    const updateModal = document.getElementById('updateCategoryModal');
    const deleteModal = document.getElementById('deleteCategoryModal');
    
    if (event.target === addModal) {
        closeAddCategoryModal();
    }
    if (event.target === updateModal) {
        closeUpdateCategoryModal();
    }
    if (event.target === deleteModal) {
        closeDeleteCategoryModal();
    }
}
</script>
