<?php
$page_title = 'Khuyến mãi';
require_once __DIR__ . '/includes/header.php';

$promotions_query = $conn->query("SELECT * FROM promotions WHERE status = 'active' AND end_date >= NOW() ORDER BY created_at DESC");
$promotions = $promotions_query->fetch_all(MYSQLI_ASSOC);
?>

<div class="container">
    <h1 class="section-title">Chương Trình Khuyến Mãi</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(400px, 1fr)); gap: 30px;">
        <?php foreach ($promotions as $promo): ?>
        <div style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); 
                    color: white; padding: 30px; border-radius: 12px; box-shadow: var(--shadow-lg); position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -30px; left: -30px; width: 120px; height: 120px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
            
            <div style="position: relative; z-index: 1;">
                <h2 style="font-size: 24px; margin-bottom: 15px;">
                    <?php echo htmlspecialchars($promo['title']); ?>
                </h2>
                <p style="opacity: 0.9; margin-bottom: 20px; line-height: 1.6;">
                    <?php echo htmlspecialchars($promo['description']); ?>
                </p>
                
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                    <div style="background: rgba(255,255,255,0.2); padding: 15px 25px; border-radius: 8px; text-align: center;">
                        <div style="font-size: 32px; font-weight: 700;">
                            <?php 
                            if ($promo['discount_type'] === 'percentage') {
                                echo $promo['discount_value'] . '%';
                            } else {
                                echo formatPrice($promo['discount_value']);
                            }
                            ?>
                        </div>
                        <div style="font-size: 12px; opacity: 0.8; margin-top: 5px;">Giảm giá</div>
                    </div>
                    
                    <?php if ($promo['min_purchase'] > 0): ?>
                    <div style="flex: 1;">
                        <div style="font-size: 14px; opacity: 0.8;">Đơn hàng tối thiểu</div>
                        <div style="font-size: 20px; font-weight: 600; margin-top: 5px;">
                            <?php echo formatPrice($promo['min_purchase']); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div style="background: rgba(255,255,255,0.15); padding: 12px 15px; border-radius: 6px; margin-bottom: 20px;">
                    <div style="font-size: 13px; opacity: 0.8; margin-bottom: 5px;">Thời gian áp dụng:</div>
                    <div style="font-size: 15px;">
                        <?php echo date('d/m/Y', strtotime($promo['start_date'])); ?> - 
                        <?php echo date('d/m/Y', strtotime($promo['end_date'])); ?>
                    </div>
                </div>
                
                <a href="<?php echo SITE_URL; ?>/products.php" class="btn" 
                   style="width: 100%; text-align: center; background: white; color: var(--primary-color); padding: 12px;">
                    Mua ngay
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php if (empty($promotions)): ?>
        <div style="text-align: center; padding: 80px 20px; background: white; border-radius: 8px;">
            <div style="font-size: 64px; margin-bottom: 20px;">🎁</div>
            <h3 style="margin-bottom: 10px;">Hiện chưa có chương trình khuyến mãi</h3>
            <p style="color: var(--text-gray);">Vui lòng quay lại sau để không bỏ lỡ các ưu đãi hấp dẫn!</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
