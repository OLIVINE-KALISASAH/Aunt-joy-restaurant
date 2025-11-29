/**
 * Admin Dashboard JavaScript
 * Aunt Joy's Restaurant
 */

let meals = [];
let users = [];

// Load data on page load
document.addEventListener('DOMContentLoaded', () => {
    loadStats();
    loadMeals();
    loadUsers();
});

// Section switching
function showSection(section) {
    document.getElementById('meals-section').style.display = 'none';
    document.getElementById('users-section').style.display = 'none';
    
    if (section === 'meals') {
        document.getElementById('meals-section').style.display = 'block';
    } else if (section === 'users') {
        document.getElementById('users-section').style.display = 'block';
    }
}

// Load statistics
async function loadStats() {
    try {
        // Load meals count
        const mealsRes = await fetch(SITE_URL + '/controllers/customer/get_meals.php');
        const mealsData = await mealsRes.json();
        if (mealsData.success) {
            document.getElementById('totalMeals').textContent = mealsData.count;
        }

        // Load users count
        const usersRes = await fetch(SITE_URL + '/controllers/admin/get_users.php');
        const usersData = await usersRes.json();
        if (usersData.success) {
            document.getElementById('totalUsers').textContent = usersData.count;
        }

        // You can add more stat queries here
        document.getElementById('totalOrders').textContent = '0';
        document.getElementById('totalRevenue').textContent = 'MWK 0';
    } catch (error) {
        console.error('Error loading stats:', error);
    }
}

// ==================== MEALS MANAGEMENT ====================

async function loadMeals() {
    try {
        const response = await fetch(SITE_URL + '/controllers/customer/get_meals.php');
        const data = await response.json();
        
        if (data.success) {
            meals = data.data;
            renderMeals(meals);
        }
    } catch (error) {
        console.error('Error loading meals:', error);
    }
}

function renderMeals(mealsToRender) {
    const tbody = document.getElementById('mealsTableBody');
    
    if (mealsToRender.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No meals found</td></tr>';
        return;
    }
    
    tbody.innerHTML = mealsToRender.map(meal => `
        <tr>
            <td><img src="${ASSETS_PATH}/images/meals/${meal.image}" alt="${meal.name}" class="meal-thumbnail"></td>
            <td><strong>${meal.name}</strong></td>
            <td style="text-transform: capitalize;">${meal.category}</td>
            <td>${formatPrice(meal.price)}</td>
            <td><span class="badge ${meal.inStock ? 'success' : 'danger'}">${meal.inStock ? 'In Stock' : 'Out of Stock'}</span></td>
            <td>
                <div class="action-buttons">
                    <button class="btn-icon btn-edit" onclick="editMeal(${meal.id})" title="Edit">✏️</button>
                    <button class="btn-icon btn-delete" onclick="deleteMeal(${meal.id})" title="Delete">🗑️</button>
                </div>
            </td>
        </tr>
    `).join('');
}

function searchMeals() {
    const searchTerm = document.getElementById('mealSearch').value.toLowerCase();
    const filtered = meals.filter(meal => 
        meal.name.toLowerCase().includes(searchTerm) ||
        meal.category.toLowerCase().includes(searchTerm)
    );
    renderMeals(filtered);
}

function openMealModal(mealId = null) {
    const modal = document.getElementById('mealModal');
    const form = document.getElementById('mealForm');
    const title = document.getElementById('mealModalTitle');
    
    form.reset();
    document.getElementById('imagePreview').innerHTML = '';
    
    if (mealId) {
        const meal = meals.find(m => m.id === mealId);
        title.textContent = 'Edit Meal';
        document.getElementById('mealId').value = meal.id;
        document.getElementById('mealName').value = meal.name;
        document.getElementById('mealDescription').value = meal.description;
        document.getElementById('mealPrice').value = meal.price;
        document.getElementById('mealCategory').value = meal.category;
        document.getElementById('mealStatus').value = meal.inStock ? '1' : '0';
        
        // Show current image
        document.getElementById('imagePreview').innerHTML = 
            `<img src="${ASSETS_PATH}/images/meals/${meal.image}" style="max-width: 200px; border-radius: 8px;">`;
    } else {
        title.textContent = 'Add New Meal';
        document.getElementById('mealId').value = '';
    }
    
    modal.classList.add('show');
}

function closeMealModal() {
    document.getElementById('mealModal').classList.remove('show');
}

async function saveMeal() {
    const form = document.getElementById('mealForm');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    const formData = new FormData(form);
    
    try {
        const response = await fetch(SITE_URL + '/controllers/admin/save_meal.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(data.message);
            closeMealModal();
            loadMeals();
            loadStats();
        } else {
            alert(data.message);
        }
    } catch (error) {
        console.error('Error saving meal:', error);
        alert('An error occurred. Please try again.');
    }
}

function editMeal(mealId) {
    openMealModal(mealId);
}

async function deleteMeal(mealId) {
    if (!confirm('Are you sure you want to delete this meal?')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('meal_id', mealId);
        
        const response = await fetch(SITE_URL + '/controllers/admin/delete_meal.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(data.message);
            loadMeals();
            loadStats();
        } else {
            alert(data.message);
        }
    } catch (error) {
        console.error('Error deleting meal:', error);
        alert('An error occurred. Please try again.');
    }
}

// Image preview
document.getElementById('mealImage')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').innerHTML = 
                `<img src="${e.target.result}" style="max-width: 200px; border-radius: 8px;">`;
        };
        reader.readAsDataURL(file);
    }
});

// ==================== USERS MANAGEMENT ====================

async function loadUsers() {
    try {
        const response = await fetch(SITE_URL + '/controllers/admin/get_users.php');
        const data = await response.json();
        
        if (data.success) {
            users = data.data;
            renderUsers(users);
        }
    } catch (error) {
        console.error('Error loading users:', error);
    }
}

function renderUsers(usersToRender) {
    const tbody = document.getElementById('usersTableBody');
    
    if (usersToRender.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No users found</td></tr>';
        return;
    }
    
    tbody.innerHTML = usersToRender.map(user => `
        <tr>
            <td><strong>${user.name}</strong></td>
            <td>${user.email}</td>
            <td>${user.phone}</td>
            <td><span class="badge info" style="text-transform: capitalize;">${user.role}</span></td>
            <td><span class="badge ${user.is_active ? 'success' : 'danger'}">${user.is_active ? 'Active' : 'Inactive'}</span></td>
            <td>
                <div class="action-buttons">
                    <button class="btn-icon btn-edit" onclick="editUser(${user.id})" title="Edit">✏️</button>
                    <button class="btn-icon btn-delete" onclick="deleteUser(${user.id})" title="Delete">🗑️</button>
                </div>
            </td>
        </tr>
    `).join('');
}

function searchUsers() {
    const searchTerm = document.getElementById('userSearch').value.toLowerCase();
    const filtered = users.filter(user => 
        user.name.toLowerCase().includes(searchTerm) ||
        user.email.toLowerCase().includes(searchTerm) ||
        user.role.toLowerCase().includes(searchTerm)
    );
    renderUsers(filtered);
}

function openUserModal(userId = null) {
    const modal = document.getElementById('userModal');
    const form = document.getElementById('userForm');
    const title = document.getElementById('userModalTitle');
    
    form.reset();
    
    if (userId) {
        const user = users.find(u => u.id === userId);
        title.textContent = 'Edit User';
        document.getElementById('userId').value = user.id;
        document.getElementById('userName').value = user.name;
        document.getElementById('userEmail').value = user.email;
        document.getElementById('userPhone').value = user.phone;
        document.getElementById('userRole').value = user.role;
        document.getElementById('userAddress').value = user.address || '';
        document.getElementById('userPassword').required = false;
    } else {
        title.textContent = 'Add New User';
        document.getElementById('userId').value = '';
        document.getElementById('userPassword').required = true;
    }
    
    modal.classList.add('show');
}

function closeUserModal() {
    document.getElementById('userModal').classList.remove('show');
}

async function saveUser() {
    const form = document.getElementById('userForm');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    const formData = new FormData(form);
    
    try {
        const response = await fetch(SITE_URL + '/controllers/admin/save_user.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(data.message);
            closeUserModal();
            loadUsers();
            loadStats();
        } else {
            alert(data.message);
        }
    } catch (error) {
        console.error('Error saving user:', error);
        alert('An error occurred. Please try again.');
    }
}

function editUser(userId) {
    openUserModal(userId);
}

async function deleteUser(userId) {
    if (!confirm('Are you sure you want to delete this user?')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('user_id', userId);
        
        const response = await fetch(SITE_URL + '/controllers/admin/delete_user.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(data.message);
            loadUsers();
            loadStats();
        } else {
            alert(data.message);
        }
    } catch (error) {
        console.error('Error deleting user:', error);
        alert('An error occurred. Please try again.');
    }
}

// Close modals when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('show');
    }
}

// Helper function
function formatPrice(price) {
    return 'MWK ' + price.toLocaleString();
}