<?php
$page_title = 'Liên hệ';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <h1 class="section-title">Liên Hệ Với Chúng Tôi</h1>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
        <!-- Contact Form -->
        <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: var(--shadow);">
            <h2 style="margin-bottom: 20px;">Gửi Tin Nhắn</h2>
            <form method="POST" action="">
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Họ và tên *</label>
                    <input type="text" name="name" required class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px;">
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email *</label>
                    <input type="email" name="email" required class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px;">
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Số điện thoại</label>
                    <input type="tel" name="phone" class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px;">
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Nội dung *</label>
                    <textarea name="message" required rows="5" class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 4px;"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px;">Gửi tin nhắn</button>
            </form>
        </div>
        
        <!-- Contact Info -->
        <div>
            <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: var(--shadow); margin-bottom: 20px;">
                <h2 style="margin-bottom: 20px;">Thông Tin Liên Hệ</h2>
                <div style="margin-bottom: 20px;">
                    <h4 style="color: var(--primary-color); margin-bottom: 10px;">📍 Địa chỉ</h4>
                    <p>123 Đường ABC, Quận XYZ, Hà Nội, Việt Nam</p>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <h4 style="color: var(--primary-color); margin-bottom: 10px;">📞 Hotline</h4>
                    <p>1900-xxxx (8:00 - 22:00)</p>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <h4 style="color: var(--primary-color); margin-bottom: 10px;">✉️ Email</h4>
                    <p>contact@camerashop.com</p>
                </div>
                
                <div>
                    <h4 style="color: var(--primary-color); margin-bottom: 10px;">🕐 Giờ làm việc</h4>
                    <p>Thứ 2 - Chủ nhật: 8:00 - 22:00</p>
                </div>
            </div>
            
            <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: var(--shadow);">
                <h3 style="margin-bottom: 15px;">Kết Nối Với Chúng Tôi</h3>
                <div style="display: flex; gap: 15px;">
                    <a href="#" style="width: 50px; height: 50px; background: #1877f2; color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 24px;">f</a>
                    <a href="#" style="width: 50px; height: 50px; background: #ff0000; color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 24px;">▶</a>
                    <a href="#" style="width: 50px; height: 50px; background: #e1306c; color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 24px;">📷</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
