<?php
/**
 * Main Entry Point
 * Aunt Joy's Restaurant
 */

require_once 'config/db.php';

// If user is logged in, redirect to appropriate dashboard
if (isLoggedIn()) {
    $role = $_SESSION['user_role'];
    switch ($role) {
        case 'admin':
            redirect('/views/admin/dashboard.php');
            break;
        case 'sales':
            redirect('/views/sales/dashboard.php');
            break;
        case 'manager':
            redirect('/views/manager/dashboard.php');
            break;
        default:
            redirect('/views/customer/menu.php');
    }
}

// Include landing page template
include 'views/templates/header.php';
?>

<style>
.landing-page {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

/* Hero Section */
.hero {
    background-image: url('<?php echo ASSETS_PATH; ?>/images/lounge.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    position: relative;
    min-height: 600px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-bottom: 5px solid var(--primary);
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(0,0,0,0.5) 0%, rgba(255,127,50,0.3) 100%);
}

.hero-content {
    position: relative;
    z-index: 2;
    color: #fff;
    text-align: center;
    padding: 120px 20px;
    max-width: 900px;
}

.hero-content h1 {
    margin: 0 0 20px;
    font-size: 3.5rem;
    font-weight: 800;
    text-shadow: 0 4px 12px rgba(0,0,0,0.6);
    line-height: 1.2;
    animation: fadeInUp 0.8s ease;
}

.hero-content p {
    margin: 0 0 35px;
    font-size: 1.4rem;
    text-shadow: 0 2px 6px rgba(0,0,0,0.6);
    font-weight: 300;
    animation: fadeInUp 0.8s ease 0.2s both;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.btn {
    display: inline-block;
    padding: 1rem 3rem;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1.1rem;
    text-decoration: none;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    animation: fadeInUp 0.8s ease 0.4s both;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary) 0%, #ff6b35 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(255,127,50,0.4);
}

.btn-secondary {
    background: linear-gradient(135deg, var(--secondary) 0%, #1a5490 100%);
    color: white;
}

.btn-secondary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(44,62,80,0.4);
}

/* Features Section */
.features {
    padding: 80px 20px;
    background: linear-gradient(180deg, #fff 0%, #f8f9fa 100%);
}

.container {
    max-width: 1200px;
    margin: 0 auto;
}

.features h2 {
    text-align: center;
    font-size: 2.8rem;
    font-weight: 700;
    color: var(--secondary);
    margin: 0 0 60px;
    position: relative;
    padding-bottom: 20px;
}

.features h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 4px;
    background: linear-gradient(90deg, var(--primary) 0%, #ff6b35 100%);
    border-radius: 2px;
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 40px;
}

.feature-card {
    background: white;
    padding: 40px 30px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    border-color: var(--primary);
}

.feature-icon {
    font-size: 4rem;
    margin-bottom: 20px;
    filter: drop-shadow(0 4px 10px rgba(0,0,0,0.1));
}

.feature-card h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--secondary);
    margin: 0 0 15px;
}

.feature-card p {
    color: #666;
    font-size: 1rem;
    line-height: 1.6;
    margin: 0;
}

/* Featured Meals Section */
.featured-meals {
    padding: 80px 20px;
    background: white;
}

.featured-meals h2 {
    text-align: center;
    font-size: 2.8rem;
    font-weight: 700;
    color: var(--secondary);
    margin: 0 0 60px;
    position: relative;
    padding-bottom: 20px;
}

.featured-meals h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 4px;
    background: linear-gradient(90deg, var(--primary) 0%, #ff6b35 100%);
    border-radius: 2px;
}

.meals-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 40px;
    margin-bottom: 50px;
}

.meal-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.meal-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    border-color: var(--primary);
}

.meal-card img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.meal-card:hover img {
    transform: scale(1.05);
}

.meal-card h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--secondary);
    margin: 20px 20px 10px;
}

.meal-card p {
    color: #666;
    font-size: 0.95rem;
    line-height: 1.6;
    margin: 0 20px 15px;
}

.meal-card .price {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary);
    margin: 0 20px 20px;
    padding-top: 15px;
    border-top: 2px solid #f0f0f0;
}

.text-center {
    text-align: center;
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-content h1 {
        font-size: 2.5rem;
    }
    
    .hero-content p {
        font-size: 1.1rem;
    }
    
    .features h2,
    .featured-meals h2 {
        font-size: 2rem;
    }
    
    .feature-grid,
    .meals-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .hero-content h1 {
        font-size: 2rem;
    }
    
    .btn {
        padding: 0.9rem 2rem;
        font-size: 1rem;
    }
}
</style>

<div class="landing-page">
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Delicious Meals</h1>
            <h1>Fast Delivery</h1>
            <p>Order your favorite meal online from Aunt Joy's Restaurant!</p>
            <p>Delivered Fast & Fresh to Your Doorstep Around Mzuzu</p>
            <a href="<?php echo SITE_URL; ?>/views/customer/menu.php" class="btn btn-primary">Order Now</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2>Why Choose Us?</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon">🍽️</div>
                    <h3>Fresh Ingredients</h3>
                    <p>We use only the freshest, locally sourced ingredients</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🚀</div>
                    <h3>Fast Delivery</h3>
                    <p>Quick delivery throughout Mzuzu</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💳</div>
                    <h3>Easy Ordering</h3>
                    <p>Simple and secure online ordering</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Meals -->
    <section class="featured-meals">
        <div class="container">
            <h2>Popular Dishes</h2>
            <div class="meals-grid" id="featuredMeals">
                <!-- Meals will be loaded via JavaScript -->
            </div>
            <div class="text-center">
                <a href="<?php echo SITE_URL; ?>/views/customer/menu.php" class="btn btn-secondary">View Full Menu</a>
            </div>
        </div>
    </section>
</div>

<script>
// Load featured meals
fetch('<?php echo SITE_URL; ?>/controllers/customer/get_meals.php?featured=true')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const container = document.getElementById('featuredMeals');
            container.innerHTML = data.data.slice(0, 3).map(meal => `
                <div class="meal-card">
                    <img src="<?php echo ASSETS_PATH; ?>/images/meals/${meal.image}" alt="${meal.name}">
                    <h3>${meal.name}</h3>
                    <p>${meal.description}</p>
                    <div class="price">${formatPrice(meal.price)}</div>
                </div>
            `).join('');
        }
    });

function formatPrice(price) {
    return 'MWK ' + price.toLocaleString();
}
</script>

<?php include 'views/templates/footer.php'; ?>