<?php
require_once '../../config/db.php';
requireRole('admin');

$page_title = 'Meal Management';
$extra_css = ['dashboard.css'];
include '../templates/header.php';
?>

<div class="dashboard-container">
    <?php include '../templates/sidebar.php'; ?>

    <main class="dashboard-main">
        <div class="page-title-bar">
            <h1>Meal Management</h1>
        </div>

        <div class="content-card">
            <div class="action-bar">
                <div class="search-bar">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="mealSearch" placeholder="Search meals..." onkeyup="searchMeals()">
                </div>
                <button class="btn-add-new" onclick="openMealModal()">
                    <span>+</span> Add New Meal
                </button>
            </div>

            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="mealsTableBody">
                        <tr><td colspan="6" style="text-align: center;">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Meal Modal -->
<div id="mealModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="mealModalTitle">Add New Meal</h2>
            <button class="close-modal" onclick="closeMealModal()">×</button>
        </div>
        <div class="modal-body">
            <form id="mealForm" enctype="multipart/form-data">
                <input type="hidden" id="mealId" name="meal_id">
                
                <div class="form-group">
                    <label>Meal Name *</label>
                    <input type="text" id="mealName" name="meal_name" required>
                </div>

                <div class="form-group">
                    <label>Description *</label>
                    <textarea id="mealDescription" name="description" required></textarea>
                </div>

                <div class="form-group">
                    <label>Price (MWK) *</label>
                    <input type="number" id="mealPrice" name="price" min="0" step="100" required>
                </div>

                <div class="form-group">
                    <label>Category *</label>
                    <select id="mealCategory" name="category" required>
                        <option value="">Select Category</option>
                        <option value="burgers">Burgers</option>
                        <option value="pizza">Pizza</option>
                        <option value="chicken">Chicken</option>
                        <option value="rice">Rice Dishes</option>
                        <option value="beverages">Beverages</option>
                        <option value="desserts">Desserts</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Status *</label>
                    <select id="mealStatus" name="in_stock" required>
                        <option value="1">In Stock</option>
                        <option value="0">Out of Stock</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Meal Image</label>
                    <input type="file" id="mealImage" name="meal_image" accept="image/*">
                    <div id="imagePreview" style="margin-top: 1rem;"></div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn-cancel" onclick="closeMealModal()">Cancel</button>
            <button class="btn-save" onclick="saveMeal()">Save Meal</button>
        </div>
    </div>
</div>

<script src="<?php echo ASSETS_PATH; ?>/js/admin-dashboard.js"></script>

<?php include '../templates/footer.php'; ?>