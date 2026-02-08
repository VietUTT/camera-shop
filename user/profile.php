<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/user-check.php';

$page_title = 'Thông tin cá nhân';
$user_id = getUserId();
$user = getUser();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1 class="section-title">Thông Tin Cá Nhân</h1>
    
    <?php showAlert(); ?>
    
    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 30px;">
        <!-- Sidebar Menu -->
        <div>
            <div style="background: white; border-radius: 8px; overflow: hidden;">
                <a href="<?php echo SITE_URL; ?>/user/profile.php" class="profile-menu-item active">
                    👤 Thông tin cá nhân
                </a>
                <a href="<?php echo SITE_URL; ?>/user/addresses.php" class="profile-menu-item">
                    📍 Địa chỉ
                </a>
                <a href="<?php echo SITE_URL; ?>/user/orders.php" class="profile-menu-item">
                    📦 Đơn mua
                </a>
                <a href="<?php echo SITE_URL; ?>/user/messages.php" class="profile-menu-item">
                    💬 Tin nhắn
                </a>
            </div>
        </div>
        
        <!-- Profile Form -->
        <div>
            <!-- Avatar Section -->
            <div class="admin-card" style="margin-bottom: 20px;">
                <h3 style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--primary-color);">
                    Ảnh đại diện
                </h3>
                
                <div style="display: flex; align-items: center; gap: 30px;">
                    <div style="position: relative;">
                        <img id="avatar-preview" 
                             src="<?php echo SITE_URL; ?>/assets/images/users/<?php echo $user['avatar']; ?>" 
                             style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid var(--border-color);"
                             onerror="this.src='<?php echo SITE_URL; ?>/assets/images/users/default-avatar.png'">
                        <label for="avatar-upload" style="position: absolute; bottom: 10px; right: 10px; background: var(--primary-color); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 20px;">
                            📷
                        </label>
                        <input type="file" id="avatar-upload" accept="image/*" style="display: none;">
                    </div>
                    <div>
                        <h4 style="margin-bottom: 10px;"><?php echo htmlspecialchars($user['full_name'] ?: $user['username']); ?></h4>
                        <p style="color: var(--text-gray); margin-bottom: 15px;">Dung lượng file tối đa 2MB<br>Định dạng: JPG, PNG, GIF</p>
                        <button id="upload-avatar-btn" class="btn btn-primary" style="display: none;">Cập nhật ảnh</button>
                    </div>
                </div>
            </div>
            
            <!-- Personal Info -->
            <div class="admin-card">
                <h3 style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--primary-color);">
                    Thông tin cá nhân
                </h3>
                
                <form method="POST" action="<?php echo SITE_URL; ?>/user/process-profile.php">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Tên đăng nhập</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                        </div>
                        
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Họ và tên *</label>
                            <input type="text" name="full_name" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="tel" name="phone" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['phone']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Giới tính</label>
                            <select name="gender" class="form-control">
                                <option value="male" <?php echo $user['gender'] === 'male' ? 'selected' : ''; ?>>Nam</option>
                                <option value="female" <?php echo $user['gender'] === 'female' ? 'selected' : ''; ?>>Nữ</option>
                                <option value="other" <?php echo $user['gender'] === 'other' ? 'selected' : ''; ?>>Khác</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Ngày sinh</label>
                            <input type="date" name="birth_date" class="form-control" 
                                   value="<?php echo $user['birth_date']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Số CCCD</label>
                            <input type="text" name="id_card" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['id_card']); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Tiểu sử</label>
                        <textarea name="bio" rows="3" class="form-control"><?php echo htmlspecialchars($user['bio']); ?></textarea>
                    </div>
                    
                    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                        <button type="submit" class="btn btn-primary" style="padding: 12px 40px;">
                            💾 Lưu thay đổi
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Change Password -->
            <div class="admin-card" style="margin-top: 20px;">
                <h3 style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--primary-color);">
                    Đổi mật khẩu
                </h3>
                
                <form method="POST" action="<?php echo SITE_URL; ?>/user/process-profile.php">
                    <input type="hidden" name="action" value="change_password">
                    
                    <div class="form-group">
                        <label>Mật khẩu hiện tại *</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Mật khẩu mới *</label>
                            <input type="password" name="new_password" class="form-control" required minlength="6">
                        </div>
                        
                        <div class="form-group">
                            <label>Xác nhận mật khẩu mới *</label>
                            <input type="password" name="confirm_password" class="form-control" required minlength="6">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        🔒 Đổi mật khẩu
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.profile-menu-item {
    display: block;
    padding: 15px 20px;
    color: var(--text-dark);
    text-decoration: none;
    border-bottom: 1px solid var(--border-color);
    transition: all 0.3s;
}

.profile-menu-item:hover {
    background: var(--light-bg);
    padding-left: 25px;
}

.profile-menu-item.active {
    background: var(--primary-color);
    color: white;
    font-weight: 600;
}

.admin-card {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: var(--shadow);
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--text-dark);
}

.form-control {
    width: 100%;
    padding: 10px 15px;
    border: 1px solid var(--border-color);
    border-radius: 4px;
    font-size: 15px;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
}
</style>

<script>
// Avatar upload
let selectedFile = null;

document.getElementById('avatar-upload').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Check file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('File quá lớn! Vui lòng chọn file dưới 2MB');
            return;
        }
        
        // Check file type
        if (!file.type.match('image.*')) {
            alert('Vui lòng chọn file ảnh!');
            return;
        }
        
        selectedFile = file;
        
        // Preview
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatar-preview').src = e.target.result;
        };
        reader.readAsDataURL(file);
        
        // Show upload button
        document.getElementById('upload-avatar-btn').style.display = 'inline-block';
    }
});

document.getElementById('upload-avatar-btn').addEventListener('click', function() {
    if (!selectedFile) return;
    
    const formData = new FormData();
    formData.append('avatar', selectedFile);
    formData.append('action', 'upload_avatar');
    
    fetch('<?php echo SITE_URL; ?>/user/process-profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Cập nhật ảnh đại diện thành công!');
            location.reload();
        } else {
            alert(data.message || 'Có lỗi xảy ra!');
        }
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>