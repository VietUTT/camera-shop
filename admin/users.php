<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/admin-check.php';

$page_title = 'Quản lý người dùng';

// Filters
$role_filter = $_GET['role'] ?? '';
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$sql = "SELECT * FROM users WHERE 1=1";

if ($role_filter) {
    $sql .= " AND role = '$role_filter'";
}

if ($status_filter) {
    $sql .= " AND status = '$status_filter'";
}

if ($search) {
    $search_term = sanitize($search);
    $sql .= " AND (username LIKE '%$search_term%' OR full_name LIKE '%$search_term%' OR email LIKE '%$search_term%' OR phone LIKE '%$search_term%')";
}

$sql .= " ORDER BY created_at DESC";
$users = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Quản lý người dùng</h1>
        <button class="btn btn-primary" onclick="showAddModal()">
            ➕ Thêm người dùng
        </button>
    </div>
    
    <!-- Filters -->
    <div class="admin-filters">
        <form method="GET" style="display: flex; gap: 15px; align-items: end; flex: 1;">
            <div class="filter-group">
                <label>Vai trò</label>
                <select name="role" class="form-control">
                    <option value="">Tất cả</option>
                    <option value="user" <?php echo $role_filter === 'user' ? 'selected' : ''; ?>>User</option>
                    <option value="admin" <?php echo $role_filter === 'admin' ? 'selected' : ''; ?>>Admin</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label>Trạng thái</label>
                <select name="status" class="form-control">
                    <option value="">Tất cả</option>
                    <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Hoạt động</option>
                    <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Không hoạt động</option>
                    <option value="banned" <?php echo $status_filter === 'banned' ? 'selected' : ''; ?>>Bị khóa</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label>Tìm kiếm</label>
                <input type="text" name="search" class="form-control" placeholder="Tên, email, SĐT..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            
            <button type="submit" class="btn btn-primary">Lọc</button>
            <a href="<?php echo SITE_URL; ?>/admin/users.php" class="btn" style="background: var(--text-gray);">Reset</a>
        </form>
    </div>
    
    <!-- Users Table -->
    <div class="admin-card">
        <div style="margin-bottom: 15px; color: var(--text-gray);">
            Tìm thấy <strong><?php echo count($users); ?></strong> người dùng
        </div>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên đăng nhập</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>SĐT</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['user_id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['phone']); ?></td>
                    <td>
                        <select class="role-select form-control" data-user-id="<?php echo $user['user_id']; ?>"
                                style="padding: 6px 10px; font-size: 13px; width: auto;">
                            <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>User</option>
                            <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </td>
                    <td>
                        <select class="status-select form-control" data-user-id="<?php echo $user['user_id']; ?>"
                                style="padding: 6px 10px; font-size: 13px; width: auto;">
                            <option value="active" <?php echo $user['status'] === 'active' ? 'selected' : ''; ?>>Hoạt động</option>
                            <option value="inactive" <?php echo $user['status'] === 'inactive' ? 'selected' : ''; ?>>Không hoạt động</option>
                            <option value="banned" <?php echo $user['status'] === 'banned' ? 'selected' : ''; ?>>Bị khóa</option>
                        </select>
                    </td>
                    <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-edit" onclick="editUser(<?php echo $user['user_id']; ?>)">
                                ✏️ Sửa
                            </button>
                            <?php if ($user['user_id'] != getUserId()): ?>
                                <button class="btn btn-sm btn-delete" onclick="deleteUser(<?php echo $user['user_id']; ?>)">
                                    🗑️ Xóa
                                </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit User Modal -->
<div id="userModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modal-title">Thêm người dùng</h2>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        
        <form id="user-form" method="POST" action="<?php echo SITE_URL; ?>/admin/process-user.php">
            <input type="hidden" name="action" id="form-action" value="add">
            <input type="hidden" name="user_id" id="user-id">
            
            <div class="form-group">
                <label>Tên đăng nhập *</label>
                <input type="text" name="username" id="user-username" class="form-control" required>
            </div>
            
            <div class="form-group" id="password-group">
                <label>Mật khẩu *</label>
                <input type="password" name="password" id="user-password" class="form-control" required minlength="6">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>Họ tên *</label>
                    <input type="text" name="full_name" id="user-fullname" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" id="user-email" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Số điện thoại</label>
                    <input type="tel" name="phone" id="user-phone" class="form-control">
                </div>
                
                <div class="form-group">
                    <label>Vai trò *</label>
                    <select name="role" id="user-role" class="form-control" required>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Trạng thái *</label>
                <select name="status" id="user-status" class="form-control" required>
                    <option value="active">Hoạt động</option>
                    <option value="inactive">Không hoạt động</option>
                    <option value="banned">Bị khóa</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" class="btn" onclick="closeModal()" style="background: var(--text-gray);">
                    Hủy
                </button>
                <button type="submit" class="btn btn-primary">
                    Lưu
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Change role
document.querySelectorAll('.role-select').forEach(select => {
    select.addEventListener('change', function() {
        const userId = this.dataset.userId;
        const newRole = this.value;
        
        if (confirm('Thay đổi vai trò người dùng?')) {
            fetch('<?php echo SITE_URL; ?>/admin/process-user.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=change_role&user_id=${userId}&role=${newRole}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Đã cập nhật vai trò', 'success');
                } else {
                    alert(data.message || 'Có lỗi xảy ra!');
                    location.reload();
                }
            });
        } else {
            location.reload();
        }
    });
});

// Change status
document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function() {
        const userId = this.dataset.userId;
        const newStatus = this.value;
        
        if (confirm('Thay đổi trạng thái người dùng?')) {
            fetch('<?php echo SITE_URL; ?>/admin/process-user.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=change_status&user_id=${userId}&status=${newStatus}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Đã cập nhật trạng thái', 'success');
                } else {
                    alert(data.message || 'Có lỗi xảy ra!');
                    location.reload();
                }
            });
        } else {
            location.reload();
        }
    });
});

function showAddModal() {
    document.getElementById('modal-title').textContent = 'Thêm người dùng';
    document.getElementById('form-action').value = 'add';
    document.getElementById('user-form').reset();
    document.getElementById('password-group').style.display = 'block';
    document.getElementById('user-password').required = true;
    document.getElementById('userModal').classList.add('show');
}

function editUser(userId) {
    fetch(`<?php echo SITE_URL; ?>/admin/get-user.php?id=${userId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('modal-title').textContent = 'Sửa người dùng';
                document.getElementById('form-action').value = 'edit';
                document.getElementById('user-id').value = data.user.user_id;
                document.getElementById('user-username').value = data.user.username;
                document.getElementById('user-fullname').value = data.user.full_name;
                document.getElementById('user-email').value = data.user.email;
                document.getElementById('user-phone').value = data.user.phone || '';
                document.getElementById('user-role').value = data.user.role;
                document.getElementById('user-status').value = data.user.status;
                
                document.getElementById('password-group').style.display = 'none';
                document.getElementById('user-password').required = false;
                
                document.getElementById('userModal').classList.add('show');
            }
        });
}

function deleteUser(userId) {
    if (confirm('Bạn có chắc muốn xóa người dùng này?')) {
        fetch('<?php echo SITE_URL; ?>/admin/process-user.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=delete&user_id=${userId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Có lỗi xảy ra!');
            }
        });
    }
}

function closeModal() {
    document.getElementById('userModal').classList.remove('show');
}

window.onclick = function(event) {
    if (event.target.id === 'userModal') {
        closeModal();
    }
}
</script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
