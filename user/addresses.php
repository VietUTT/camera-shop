<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/user-check.php';

$page_title = 'Địa chỉ giao hàng';
$user_id = getUserId();
$addresses = getUserAddresses($user_id);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1 class="section-title">Địa Chỉ Của Tôi</h1>
    
    <?php showAlert(); ?>
    
    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 30px;">
        <!-- Sidebar Menu -->
        <div>
            <div style="background: white; border-radius: 8px; overflow: hidden;">
                <a href="<?php echo SITE_URL; ?>/user/profile.php" class="profile-menu-item">
                    👤 Thông tin cá nhân
                </a>
                <a href="<?php echo SITE_URL; ?>/user/addresses.php" class="profile-menu-item active">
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
        
        <!-- Addresses List -->
        <div>
            <div style="margin-bottom: 20px;">
                <button class="btn btn-primary" onclick="showAddModal()">
                    ➕ Thêm địa chỉ mới
                </button>
            </div>
            
            <?php if (empty($addresses)): ?>
                <div class="admin-card" style="text-align: center; padding: 60px 20px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">📍</div>
                    <h3 style="margin-bottom: 10px;">Chưa có địa chỉ nào</h3>
                    <p style="color: var(--text-gray); margin-bottom: 20px;">Thêm địa chỉ để thuận tiện cho việc mua hàng</p>
                    <button class="btn btn-primary" onclick="showAddModal()">Thêm địa chỉ</button>
                </div>
            <?php else: ?>
                <div style="display: grid; gap: 15px;">
                    <?php foreach ($addresses as $addr): ?>
                    <div class="admin-card" style="position: relative;">
                        <?php if ($addr['is_default']): ?>
                            <span style="position: absolute; top: 15px; right: 15px; background: var(--success); color: white; padding: 4px 12px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                                Mặc định
                            </span>
                        <?php endif; ?>
                        
                        <div style="padding-right: <?php echo $addr['is_default'] ? '100px' : '0'; ?>;">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                                <div>
                                    <h4 style="margin-bottom: 5px;"><?php echo htmlspecialchars($addr['full_name']); ?></h4>
                                    <div style="color: var(--text-gray);"><?php echo htmlspecialchars($addr['phone']); ?></div>
                                </div>
                            </div>
                            
                            <div style="color: var(--text-dark); line-height: 1.6;">
                                <?php echo htmlspecialchars($addr['street_address']); ?><br>
                                <?php echo htmlspecialchars($addr['ward'] . ', ' . $addr['district'] . ', ' . $addr['province']); ?>
                            </div>
                            
                            <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid var(--border-color); display: flex; gap: 10px;">
                                <button class="btn btn-sm" onclick="editAddress(<?php echo $addr['address_id']; ?>)" 
                                        style="background: #17a2b8; color: white;">
                                    ✏️ Sửa
                                </button>
                                
                                <?php if (!$addr['is_default']): ?>
                                    <button class="btn btn-sm btn-primary" onclick="setDefault(<?php echo $addr['address_id']; ?>)">
                                        ⭐ Đặt mặc định
                                    </button>
                                    <button class="btn btn-sm" onclick="deleteAddress(<?php echo $addr['address_id']; ?>)" 
                                            style="background: var(--error); color: white;">
                                        🗑️ Xóa
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add/Edit Address Modal -->
<div id="addressModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modal-title">Thêm địa chỉ mới</h2>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        
        <form id="address-form" method="POST" action="<?php echo SITE_URL; ?>/user/process-address.php">
            <input type="hidden" name="action" id="form-action" value="add">
            <input type="hidden" name="address_id" id="address-id">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>Họ và tên *</label>
                    <input type="text" name="full_name" id="addr-fullname" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Số điện thoại *</label>
                    <input type="tel" name="phone" id="addr-phone" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Tỉnh/Thành phố *</label>
                    <input type="text" name="province" id="addr-province" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Quận/Huyện *</label>
                    <input type="text" name="district" id="addr-district" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Phường/Xã *</label>
                    <input type="text" name="ward" id="addr-ward" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Địa chỉ cụ thể *</label>
                    <input type="text" name="street_address" id="addr-street" class="form-control" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_default" id="addr-default" value="1">
                    Đặt làm địa chỉ mặc định
                </label>
            </div>
            
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" class="btn" onclick="closeModal()" style="background: var(--text-gray);">
                    Hủy
                </button>
                <button type="submit" class="btn btn-primary">
                    Lưu địa chỉ
                </button>
            </div>
        </form>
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

.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 10000;
    align-items: center;
    justify-content: center;
}

.modal.show {
    display: flex;
}

.modal-content {
    background: white;
    padding: 30px;
    border-radius: 8px;
    max-width: 700px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid var(--border-color);
}

.modal-close {
    background: none;
    border: none;
    font-size: 28px;
    cursor: pointer;
    color: var(--text-gray);
}
</style>

<script>
function showAddModal() {
    document.getElementById('modal-title').textContent = 'Thêm địa chỉ mới';
    document.getElementById('form-action').value = 'add';
    document.getElementById('address-form').reset();
    document.getElementById('addressModal').classList.add('show');
}

function editAddress(addressId) {
    // Fetch address data
    fetch(`<?php echo SITE_URL; ?>/user/get-address.php?id=${addressId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('modal-title').textContent = 'Sửa địa chỉ';
                document.getElementById('form-action').value = 'edit';
                document.getElementById('address-id').value = data.address.address_id;
                document.getElementById('addr-fullname').value = data.address.full_name;
                document.getElementById('addr-phone').value = data.address.phone;
                document.getElementById('addr-province').value = data.address.province;
                document.getElementById('addr-district').value = data.address.district;
                document.getElementById('addr-ward').value = data.address.ward;
                document.getElementById('addr-street').value = data.address.street_address;
                document.getElementById('addr-default').checked = data.address.is_default == 1;
                
                document.getElementById('addressModal').classList.add('show');
            }
        });
}

function setDefault(addressId) {
    if (confirm('Đặt làm địa chỉ mặc định?')) {
        fetch('<?php echo SITE_URL; ?>/user/process-address.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=set_default&address_id=${addressId}`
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

function deleteAddress(addressId) {
    if (confirm('Bạn có chắc muốn xóa địa chỉ này?')) {
        fetch('<?php echo SITE_URL; ?>/user/process-address.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=delete&address_id=${addressId}`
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
    document.getElementById('addressModal').classList.remove('show');
}

window.onclick = function(event) {
    if (event.target.id === 'addressModal') {
        closeModal();
    }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>