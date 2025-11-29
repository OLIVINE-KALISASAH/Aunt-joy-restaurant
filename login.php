<?php
require_once '../../config/db.php';

// Redirect if already logged in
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

$page_title = 'Login';
$extra_css = ['auth.css'];
include '../templates/header.php';
?>

<div class="auth-container">
    <div class="auth-box">
        <h1>Welcome Back</h1>
        <p class="subtitle">Login to your account</p>

        <form id="loginForm" method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
                <span class="error-message" id="emailError"></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <span class="error-message" id="passwordError"></span>
            </div>

            <div class="form-options">
                <label class="checkbox">
                    <input type="checkbox" name="remember">
                    <span>Remember me</span>
                </label>
                <a href="forgot-password.php" class="link">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Login</button>

            <div class="form-footer">
                <p>Don't have an account? <a href="register.php">Sign up</a></p>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    
    // Disable button
    submitBtn.disabled = true;
    submitBtn.textContent = 'Logging in...';
    
    try {
        const response = await fetch('<?php echo SITE_URL; ?>/controllers/auth/login.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            window.location.href = data.data.redirect;
        } else {
            alert(data.message);
            submitBtn.disabled = false;
            submitBtn.textContent = 'Login';
        }
    } catch (error) {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Login';
    }
});
</script>

<?php include '../templates/footer.php'; ?>