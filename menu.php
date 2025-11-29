<?php
require_once '../../config/db.php';

$page_title = 'Menu';
$extra_css = ['customer.css'];
include '../templates/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Our Menu</h1>
        <p>Discover delicious meals made with fresh ingredients</p>
    </div>
</div>

<div class="container">
    <!-- Search and Filter -->
    <div class="menu-controls">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search for meals...">
            <button onclick="searchMeals()">🔍 Search</button>
        </div>
        
        <select id="sortSelect" onchange="loadMeals()">
            <option value="default">Sort By</option>
            <option value="price-low">Price: Low to High</option>
            <option value="price-high">Price: High to Low</option>
            <option value="name-asc">Name: A-Z</option>
        </select>
    </div>

    <!-- Categories -->
    <div class="categories">
        <button class="category-btn active" data-category="all" onclick="filterCategory('all')">All</button>
        <button class="category-btn" data-category="burgers" onclick="filterCategory('burgers')">Burgers</button>
        <button class="category-btn" data-category="pizza" onclick="filterCategory('pizza')">Pizza</button>
        <button class="category-btn" data-category="chicken" onclick="filterCategory('chicken')">Chicken</button>
        <button class="category-btn" data-category="rice" onclick="filterCategory('rice')">Rice</button>
        <button class="category-btn" data-category="beverages" onclick="filterCategory('beverages')">Beverages</button>
        <button class="category-btn" data-category="desserts" onclick="filterCategory('desserts')">Desserts</button>
    </div>

    <!-- Meals Grid -->
    <div class="meals-grid" id="mealsGrid">
        <!-- Meals loaded via JavaScript -->
    </div>

    <div id="loading" style="text-align: center; padding: 3rem;">
        <p>Loading meals...</p>
    </div>

    <div id="noResults" style="display: none; text-align: center; padding: 3rem;">
        <h3>No meals found</h3>
        <p>Try adjusting your search or filter</p>
    </div>
</div>

<script>
let currentCategory = 'all';
let currentSort = 'default';
let allMeals = [];

// Load meals on page load
document.addEventListener('DOMContentLoaded', () => {
    loadMeals();
});

async function loadMeals() {
    const searchTerm = document.getElementById('searchInput').value;
    currentSort = document.getElementById('sortSelect').value;
    
    let url = '<?php echo SITE_URL; ?>/controllers/customer/get_meals.php?';
    
    if (currentCategory !== 'all') {
        url += `category=${currentCategory}&`;
    }
    if (searchTerm) {
        url += `search=${encodeURIComponent(searchTerm)}&`;
    }
    
    try {
        const response = await fetch(url);
        const data = await response.json();
        
        if (data.success) {
            allMeals = data.data;
            sortMeals();
            renderMeals(allMeals);
        }
    } catch (error) {
        console.error('Error loading meals:', error);
    }
}

function sortMeals() {
    if (currentSort === 'price-low') {
        allMeals.sort((a, b) => a.price - b.price);
    } else if (currentSort === 'price-high') {
        allMeals.sort((a, b) => b.price - a.price);
    } else if (currentSort === 'name-asc') {
        allMeals.sort((a, b) => a.name.localeCompare(b.name));
    }
}

function renderMeals(meals) {
    const grid = document.getElementById('mealsGrid');
    const loading = document.getElementById('loading');
    const noResults = document.getElementById('noResults');
    
    loading.style.display = 'none';
    
    if (meals.length === 0) {
        grid.style.display = 'none';
        noResults.style.display = 'block';
        return;
    }
    
    grid.style.display = 'grid';
    noResults.style.display = 'none';
    
    grid.innerHTML = meals.map(meal => `
        <div class="meal-card">
            <img src="<?php echo ASSETS_PATH; ?>/images/meals/${meal.image}" alt="${meal.name}">
            <div class="meal-content">
                <span class="meal-category">${meal.category}</span>
                <h3>${meal.name}</h3>
                <p>${meal.description}</p>
                <div class="meal-footer">
                    <span class="price">${formatPrice(meal.price)}</span>
                    ${meal.inStock ? `
                        <button class="btn-add" onclick="addToCart(${meal.id})">Add to Cart</button>
                    ` : `
                        <button class="btn-add" disabled>Out of Stock</button>
                    `}
                </div>
            </div>
        </div>
    `).join('');
}

function filterCategory(category) {
    currentCategory = category;
    
    // Update active button
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
    
    loadMeals();
}

function searchMeals() {
    loadMeals();
}

function addToCart(mealId) {
    const meal = allMeals.find(m => m.id === mealId);
    if (!meal) return;
    
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    const existing = cart.find(item => item.id === mealId);
    if (existing) {
        existing.quantity++;
    } else {
        cart.push({...meal, quantity: 1});
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    alert(`${meal.name} added to cart!`);
    updateCartCount();
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    // Update cart badge if it exists
    const badge = document.querySelector('.cart-count');
    if (badge) {
        badge.textContent = count;
    }
}

function formatPrice(price) {
    return 'MWK ' + price.toLocaleString();
}

// Initialize cart count
updateCartCount();
</script>

<?php include '../templates/footer.php'; ?>