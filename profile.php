<?php
require_once '../../config/db.php';
requireLogin();

$user = getCurrentUser();
$page_title = 'My Profile';
$extra_css = ['auth.css'];
include '../templates/header.php';
?>

<div class="page-header" style="background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-light) 100%); color: white; padding: 3rem 0; text-align: center; margin-bottom: 3rem;">
    <div class="container">
        <h1>My Profile</h1>
        <p>Manage your account information</p>
    </div>
</div>

<div class="container" style="max-width: 600px; margin-bottom: 3rem;">
    <div class="content-card" style="background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
        <h2 style="margin-bottom: 2rem; color: var(--secondary);">Profile Information</h2>
        
        <form id="profileForm">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="background: var(--light); cursor: not-allowed;">
                <small style="color: #666;">Email cannot be changed</small>
            </div>

            <div class="form-group">
                <label>Role</label>
                <input type="text" value="<?php echo ucfirst($user['role']); ?>" disabled style="background: var(--light); cursor: not-allowed;">
            </div>

            <div style="border-top: 2px solid var(--light); margin: 2rem 0; padding-top: 2rem;">
                <h3 style="margin-bottom: 1.5rem; color: var(--secondary);">Change Password</h3>
                
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" id="currentPassword" name="current_password">
                </div>

                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" id="newPassword" name="new_password">
                </div>

                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" id="confirmPassword" name="confirm_password">
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Update Profile</button>
        </form>
    </div>
</div>

<script>
document.getElementById('profileForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    
    // Disable button
    submitBtn.disabled = true;
    submitBtn.textContent = 'Updating...';
    
    try {
        const response = await fetch(`${SITE_URL}/controllers/auth/update_profile.php`, {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('Profile updated successfully!');
            location.reload();
        } else {
            alert(data.message);
            submitBtn.disabled = false;
            submitBtn.textContent = 'Update Profile';
        }
    } catch (error) {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Update Profile';
    }
});
</script>

<?php include '../templates/footer.php'; ?>