<?php
// Ensure configuration is loaded
if (!defined('ROOT_PATH')) {
    require_once '../../config/db.php';
}

// Define constants if they don't exist (defensive programming)
if (!defined('SITE_NAME')) {
    define('SITE_NAME', 'Aunt Joy\'s Restaurant');
}
if (!defined('SITE_URL')) {
    define('SITE_URL', 'http://localhost/aunt_joy_restaurant');
}
if (!defined('ASSETS_PATH')) {
    define('ASSETS_PATH', SITE_URL . '/assets');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>/css/style.css">
    <?php if (isset($extra_css)): ?>
        <?php foreach ($extra_css as $css): ?>
            <link rel="stylesheet" href="<?php echo ASSETS_PATH . '/css/' . $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- JavaScript Variables (Available globally) -->
    <script>
        const SITE_URL = '<?php echo SITE_URL; ?>';
        const ASSETS_PATH = '<?php echo ASSETS_PATH; ?>';
    </script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="<?php echo SITE_URL; ?>" class="logo"><?php echo SITE_NAME; ?></a>
            
            <ul class="nav-links">
                <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
                <li><a href="<?php echo SITE_URL; ?>/views/customer/menu.php">Menu</a></li>
                
                <?php if (isLoggedIn()): ?>
                    <?php $user = getCurrentUser(); ?>
                    
                    <!-- Customer Links -->
                    <?php if ($user['role'] === 'customer'): ?>
                        <li><a href="<?php echo SITE_URL; ?>/views/customer/cart.php">Cart</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/views/customer/orders.php">My Orders</a></li>
                    <?php endif; ?>
                    
                    <!-- Admin Links -->
                    <?php if ($user['role'] === 'admin'): ?>
                        <li><a href="<?php echo SITE_URL; ?>/views/admin/dashboard.php">Dashboard</a></li>
                    <?php endif; ?>
                    
                    <!-- Sales Links -->
                    <?php if ($user['role'] === 'sales'): ?>
                        <li><a href="<?php echo SITE_URL; ?>/views/sales/dashboard.php">Orders</a></li>
                    <?php endif; ?>
                    
                    <!-- Manager Links -->
                    <?php if ($user['role'] === 'manager'): ?>
                        <li><a href="<?php echo SITE_URL; ?>/views/manager/dashboard.php">Reports</a></li>
                    <?php endif; ?>
                    
                    <!-- User Dropdown -->
                    <li class="dropdown">
                        <a href="#" class="user-menu">
                            <?php echo htmlspecialchars($user['name']); ?> ▼
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="<?php echo SITE_URL; ?>/views/auth/profile.php">Profile</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/controllers/auth/logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li><a href="<?php echo SITE_URL; ?>/views/auth/login.php">Login</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/views/auth/register.php" class="btn-signup">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="main-content">