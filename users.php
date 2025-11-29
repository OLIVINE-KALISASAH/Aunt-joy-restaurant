<?php
require_once '../../config/db.php';
requireRole('admin');

/**
 * Inline AJAX router so everything works in one file.
 * Endpoints:
 * - ?action=get      [GET]    -> list users
 * - ?action=save     [POST]   -> create/update user
 * - ?action=delete   [POST]   -> delete user
 */
if (isset($_GET['action'])) {
    header('Content-Type: application/json');

    try {
        // Get database connection
        $pdo = getDB();
        if (!$pdo) {
            throw new Exception('Database connection not available.');
        }

        $action = $_GET['action'];

        if ($action === 'get') {
            $stmt = $pdo->query("SELECT id, full_name AS name, email, phone, role, address, is_active, created_at FROM users ORDER BY created_at DESC");
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $users]);
            exit;
        }

        if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $id        = isset($_POST['user_id']) && $_POST['user_id'] !== '' ? (int)$_POST['user_id'] : null;
            $full_name = trim($_POST['full_name'] ?? '');
            $email     = trim($_POST['email'] ?? '');
            $phone     = trim($_POST['phone'] ?? '');
            $role      = trim($_POST['role'] ?? '');
            $address   = trim($_POST['address'] ?? '');
            $password  = trim($_POST['password'] ?? '');

            if ($full_name === '' || $email === '' || $phone === '' || $role === '') {
                echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
                exit;
            }

            // Create new user
            if ($id === null) {
                if ($password === '') {
                    echo json_encode(['success' => false, 'message' => 'Password is required for new users.']);
                    exit;
                }
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("
                    INSERT INTO users (full_name, email, phone, role, address, password, is_active)
                    VALUES (:full_name, :email, :phone, :role, :address, :password, 1)
                ");
                $stmt->execute([
                    ':full_name' => $full_name,
                    ':email'     => $email,
                    ':phone'     => $phone,
                    ':role'      => $role,
                    ':address'   => $address,
                    ':password'  => $hash,
                ]);

                echo json_encode(['success' => true, 'message' => 'User created successfully.']);
                exit;
            }

            // Update existing user
            if ($id !== null) {
                // Check user exists
                $exists = $pdo->prepare("SELECT id FROM users WHERE id = :id");
                $exists->execute([':id' => $id]);
                if (!$exists->fetch()) {
                    echo json_encode(['success' => false, 'message' => 'User not found.']);
                    exit;
                }

                if ($password !== '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("
                        UPDATE users
                        SET full_name = :full_name,
                            email     = :email,
                            phone     = :phone,
                            role      = :role,
                            address   = :address,
                            password  = :password
                        WHERE id = :id
                    ");
                    $stmt->execute([
                        ':full_name' => $full_name,
                        ':email'     => $email,
                        ':phone'     => $phone,
                        ':role'      => $role,
                        ':address'   => $address,
                        ':password'  => $hash,
                        ':id'        => $id,
                    ]);
                } else {
                    $stmt = $pdo->prepare("
                        UPDATE users
                        SET full_name = :full_name,
                            email     = :email,
                            phone     = :phone,
                            role      = :role,
                            address   = :address
                        WHERE id = :id
                    ");
                    $stmt->execute([
                        ':full_name' => $full_name,
                        ':email'     => $email,
                        ':phone'     => $phone,
                        ':role'      => $role,
                        ':address'   => $address,
                        ':id'        => $id,
                    ]);
                }

                echo json_encode(['success' => true, 'message' => 'User updated successfully.']);
                exit;
            }
        }

        if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
            if ($id <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid user id.']);
                exit;
            }

            // Hard delete (switch to soft delete if preferred)
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute([':id' => $id]);

            echo json_encode(['success' => true, 'message' => 'User deleted successfully.']);
            exit;
        }

        echo json_encode(['success' => false, 'message' => 'Unsupported action.']);
        exit;

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        exit;
    }
}

$page_title = 'User Management';
$extra_css = ['dashboard.css'];
include '../templates/header.php';
?>

<div class="dashboard-container">
    <?php include '../templates/sidebar.php'; ?>

    <main class="dashboard-main">
        <div class="page-title-bar">
            <h1>User Management</h1>
        </div>

        <div class="content-card">
            <div class="action-bar">
                <div class="search-bar">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="userSearch" placeholder="Search users..." onkeyup="searchUsers()">
                </div>
                <button class="btn-add-new" onclick="openUserModal()">
                    <span>+</span> Add New User
                </button>
            </div>

            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        <tr><td colspan="6" style="text-align: center;">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- User Modal -->
<div id="userModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="userModalTitle">Add New User</h2>
            <button class="close-modal" onclick="closeUserModal()">×</button>
        </div>
        <div class="modal-body">
            <form id="userForm">
                <input type="hidden" id="userId" name="user_id">
                
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" id="userName" name="full_name" required>
                </div>

                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" id="userEmail" name="email" required>
                </div>

                <div class="form-group">
                    <label>Phone *</label>
                    <input type="tel" id="userPhone" name="phone" placeholder="0888123456" required>
                </div>

                <div class="form-group">
                    <label>Role *</label>
                    <select id="userRole" name="role" required>
                        <option value="">Select Role</option>
                        <option value="customer">Customer</option>
                        <option value="admin">Administrator</option>
                        <option value="sales">Sales Personnel</option>
                        <option value="manager">Manager</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" id="userPassword" name="password">
                    <small class="hint">Leave blank to keep existing password</small>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <textarea id="userAddress" name="address"></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn-cancel" onclick="closeUserModal()">Cancel</button>
            <button class="btn-save" onclick="saveUser()">Save User</button>
        </div>
    </div>
</div>

<style>
/* Modal overlay */
.modal {
    display: none;
    position: fixed;
    z-index: 999;
    inset: 0;
    background: rgba(0,0,0,0.5);
    overflow: auto;
}
.modal.show { display: block; }

/* Modal content */
.modal-content {
    background: #fff;
    margin: 4% auto;
    padding: 20px;
    border-radius: 10px;
    max-width: 640px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    animation: modalFade 0.25s ease;
}
@keyframes modalFade {
    from { opacity: 0; transform: translateY(-16px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Header */
.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}
.modal-header h2 { margin: 0; font-size: 20px; color: #222; }
.close-modal {
    background: none;
    border: none;
    font-size: 22px;
    cursor: pointer;
    line-height: 1;
}

/* Form */
form { display: grid; grid-template-columns: 1fr; gap: 14px; }
.form-group { display: flex; flex-direction: column; }
.form-group label {
    font-weight: 600;
    margin-bottom: 6px;
    color: #333;
}
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px 11px;
    border: 1px solid #cfcfcf;
    border-radius: 8px;
    background: #fff;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.form-group input::placeholder { color: #999; }
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #2979ff;
    box-shadow: 0 0 0 3px rgba(41,121,255,0.15);
    outline: none;
}
textarea { min-height: 90px; resize: vertical; }
.hint { color: #666; display: block; margin-top: 6px; }

/* Footer buttons */
.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 12px;
}
.btn-cancel,
.btn-save {
    padding: 10px 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
}
.btn-cancel { background: #e5e7eb; color: #374151; }
.btn-cancel:hover { background: #d1d5db; }
.btn-save { background: #2979ff; color: #fff; }
.btn-save:hover { background: #1f5fd1; }

/* Small screens */
@media (max-width: 560px) {
    .modal-content { margin: 8% 12px; max-width: none; }
}
</style>

<script>
const PAGE_URL = "<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>";
let users = [];

document.addEventListener('DOMContentLoaded', () => {
    loadUsers();
});

// Fetch all users (same file, action=get)
async function loadUsers() {
    try {
        const response = await fetch(`${PAGE_URL}?action=get`, { credentials: 'same-origin' });
        const data = await response.json();
        if (data.success) {
            users = data.data;
            renderUsers(users);
        } else {
            console.error('Load error:', data.message);
            showEmpty('Failed to load users');
        }
    } catch (error) {
        console.error('Error loading users:', error);
        showEmpty('Error loading users');
    }
}

function showEmpty(text) {
    const tbody = document.getElementById('usersTableBody');
    tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;">${text}</td></tr>`;
}

function renderUsers(usersToRender) {
    const tbody = document.getElementById('usersTableBody');
    if (!usersToRender || usersToRender.length === 0) {
        showEmpty('No users found');
        return;
    }
    tbody.innerHTML = usersToRender.map(user => `
        <tr>
            <td><strong>${escapeHtml(user.name ?? '')}</strong></td>
            <td>${escapeHtml(user.email ?? '')}</td>
            <td>${escapeHtml(user.phone ?? '')}</td>
            <td><span class="badge info" style="text-transform: capitalize;">${escapeHtml(user.role ?? '')}</span></td>
            <td><span class="badge ${user.is_active ? 'success' : 'danger'}">${user.is_active ? 'Active' : 'Inactive'}</span></td>
            <td>
                <div class="action-buttons">
                    <button class="btn-icon btn-edit" onclick="editUser(${Number(user.id)})" title="Edit">✏️</button>
                    <button class="btn-icon btn-delete" onclick="deleteUser(${Number(user.id)})" title="Delete">🗑️</button>
                </div>
            </td>
        </tr>
    `).join('');
}

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}

function searchUsers() {
    const searchTerm = document.getElementById('userSearch').value.toLowerCase();
    const filtered = users.filter(user =>
        (user.name ?? '').toLowerCase().includes(searchTerm) ||
        (user.email ?? '').toLowerCase().includes(searchTerm) ||
        (user.role ?? '').toLowerCase().includes(searchTerm)
    );
    renderUsers(filtered);
}

function openUserModal(userId = null) {
    const modal = document.getElementById('userModal');
    const form = document.getElementById('userForm');
    const title = document.getElementById('userModalTitle');

    form.reset();
    document.getElementById('userPassword').required = userId ? false : true;

    if (userId) {
        const user = users.find(u => Number(u.id) === Number(userId));
        if (!user) return;
        title.textContent = 'Edit User';
        document.getElementById('userId').value = user.id;
        document.getElementById('userName').value = user.name ?? '';
        document.getElementById('userEmail').value = user.email ?? '';
        document.getElementById('userPhone').value = user.phone ?? '';
        document.getElementById('userRole').value = user.role ?? '';
        document.getElementById('userAddress').value = user.address ?? '';
    } else {
        title.textContent = 'Add New User';
        document.getElementById('userId').value = '';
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
        const response = await fetch(`${PAGE_URL}?action=save`, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin'
        });
        const data = await response.json();

        alert(data.message || (data.success ? 'Success' : 'Failed'));

        if (data.success) {
            closeUserModal();
            await loadUsers();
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
    if (!confirm('Are you sure you want to delete this user?')) return;

    try {
        const formData = new FormData();
        formData.append('user_id', userId);

        const response = await fetch(`${PAGE_URL}?action=delete`, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin'
        });
        const data = await response.json();

        alert(data.message || (data.success ? 'Deleted' : 'Failed'));
        if (data.success) {
            await loadUsers();
        }
    } catch (error) {
        console.error('Error deleting user:', error);
        alert('An error occurred. Please try again.');
    }
}

// Close modal when clicking overlay
window.addEventListener('click', function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('show');
    }
});
</script>

<?php include '../templates/footer.php'; ?>
