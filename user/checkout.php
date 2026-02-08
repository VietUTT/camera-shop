<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/user-check.php';

$page_title = 'Thanh toán';
$user_id = getUserId();

// Get selected cart items
$cart_items = $conn->query("SELECT c.*, p.product_name, p.price, p.image, p.stock_quantity 
                             FROM cart c 
                             JOIN products p ON c.product_id = p.product_id 
                             WHERE c.user_id = $user_id AND c.selected = 1")->fetch_all(MYSQLI_ASSOC);

if (empty($cart_items)) {
    header("Location: " . SITE_URL . "/user/cart.php");
    exit;
}

$user = getUser();
$addresses = getUserAddresses($user_id);
$default_address = getDefaultAddress($user_id);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1 class="section-title">Thanh Toán</h1>
    
    <form id="checkout-form" method="POST" action="<?php echo SITE_URL; ?>/user/process-checkout.php">
        <div style="display: grid; grid-template-columns: 1fr 400px; gap: 30px;">
            <!-- Left: Shipping & Payment -->
            <div>
                <!-- Shipping Address -->
                <div style="background: white; padding: 25px; border-radius: 8px; margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h3 style="margin: 0; color: var(--primary-color);">Địa chỉ giao hàng</h3>
                        <a href="<?php echo SITE_URL; ?>/user/addresses.php?redirect=checkout" class="btn btn-sm" 
                           style="background: var(--secondary-color); color: white; padding: 8px 15px;">
                            📍 Quản lý địa chỉ
                        </a>
                    </div>
                    
                    <?php if (!empty($default_address)): ?>
                        <input type="hidden" name="address_id" value="<?php echo $default_address['address_id']; ?>">
                        <div style="padding: 20px; background: var(--light-bg); border-radius: 4px; border-left: 4px solid var(--primary-color);">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div>
                                    <div style="font-weight: 600; margin-bottom: 5px; font-size: 16px;">
                                        <?php echo htmlspecialchars($default_address['full_name']); ?>
                                    </div>
                                    <div style="color: var(--text-gray); margin-bottom: 10px;">
                                        <?php echo htmlspecialchars($default_address['phone']); ?>
                                    </div>
                                    <div style="color: var(--text-dark);">
                                        <?php echo htmlspecialchars($default_address['street_address']); ?><br>
                                        <?php echo htmlspecialchars($default_address['ward'] . ', ' . $default_address['district'] . ', ' . $default_address['province']); ?>
                                    </div>
                                </div>
                                <span style="background: var(--success); color: white; padding: 4px 12px; border-radius: 4px; font-size: 12px;">
                                    Mặc định
                                </span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; padding: 40px 20px; background: var(--light-bg); border-radius: 4px;">
                            <div style="font-size: 48px; margin-bottom: 15px;">📍</div>
                            <p style="color: var(--text-gray); margin-bottom: 15px;">
                                Bạn chưa có địa chỉ giao hàng nào
                            </p>
                            <a href="<?php echo SITE_URL; ?>/user/addresses.php?redirect=checkout" class="btn btn-primary">
                                Thêm địa chỉ giao hàng
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Payment Method -->
                <div style="background: white; padding: 25px; border-radius: 8px; margin-bottom: 20px;">
                    <h3 style="margin-bottom: 20px; color: var(--primary-color);">Phương thức thanh toán</h3>
                    
                    <div class="payment-method" style="margin-bottom: 15px;">
                        <input type="radio" name="payment_method" value="cod" id="cod" checked required>
                        <label for="cod" style="margin-left: 10px; cursor: pointer;">
                            💵 Thanh toán khi nhận hàng (COD)
                        </label>
                    </div>
                    
                    <div class="payment-method" style="margin-bottom: 15px;">
                        <input type="radio" name="payment_method" value="bank_transfer" id="bank">
                        <label for="bank" style="margin-left: 10px; cursor: pointer;">
                            🏦 Chuyển khoản ngân hàng
                        </label>
                    </div>
                    
                    <div class="payment-method" style="margin-bottom: 15px;">
                        <input type="radio" name="payment_method" value="momo" id="momo">
                        <label for="momo" style="margin-left: 10px; cursor: pointer;">
                            📱 Ví MoMo
                        </label>
                    </div>
                    
                    <div class="payment-method">
                        <input type="radio" name="payment_method" value="vnpay" id="vnpay">
                        <label for="vnpay" style="margin-left: 10px; cursor: pointer;">
                            💳 VNPay
                        </label>
                    </div>
                </div>
                
                <!-- Note -->
                <div style="background: white; padding: 25px; border-radius: 8px;">
                    <h3 style="margin-bottom: 15px; color: var(--primary-color);">Ghi chú</h3>
                    <textarea name="note" rows="3" placeholder="Ghi chú cho người bán..." class="form-control"
                              style="padding: 10px; border: 1px solid var(--border-color); border-radius: 4px; width: 100%; resize: vertical;"></textarea>
                </div>
            </div>
            
            <!-- Right: Order Summary -->
            <div>
                <div style="background: white; padding: 25px; border-radius: 8px; position: sticky; top: 100px;">
                    <h3 style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--primary-color);">
                        Đơn hàng (<?php echo count($cart_items); ?> sản phẩm)
                    </h3>
                    
                    <div style="max-height: 300px; overflow-y: auto; margin-bottom: 20px;">
                        <?php 
                        $subtotal = 0;
                        foreach ($cart_items as $item): 
                            $item_total = $item['price'] * $item['quantity'];
                            $subtotal += $item_total;
                        ?>
                        <div style="display: flex; gap: 10px; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color);">
                            <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo $item['image']; ?>" 
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                            <div style="flex: 1;">
                                <div style="font-size: 14px; margin-bottom: 5px;">
                                    <?php echo htmlspecialchars($item['product_name']); ?>
                                </div>
                                <div style="font-size: 13px; color: var(--text-gray);">
                                    x<?php echo $item['quantity']; ?>
                                </div>
                            </div>
                            <div style="font-weight: 600; color: var(--accent-color);">
                                <?php echo formatPrice($item_total); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div style="margin-bottom: 12px; display: flex; justify-content: space-between;">
                        <span>Tạm tính:</span>
                        <strong><?php echo formatPrice($subtotal); ?></strong>
                    </div>
                    
                    <div style="margin-bottom: 12px; display: flex; justify-content: space-between;">
                        <span>Phí vận chuyển:</span>
                        <span>30,000đ</span>
                    </div>
                    
                    <div style="padding-top: 15px; margin-top: 15px; border-top: 2px solid var(--border-color); display: flex; justify-content: space-between; font-size: 18px;">
                        <strong>Tổng cộng:</strong>
                        <strong style="color: var(--accent-color);"><?php echo formatPrice($subtotal + 30000); ?></strong>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px; padding: 14px; font-size: 16px;">
                        Đặt hàng
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('address-select').addEventListener('change', function() {
    const newAddressForm = document.getElementById('new-address-form');
    const selectedAddress = document.getElementById('selected-address');
    
    if (this.value === 'new') {
        newAddressForm.style.display = 'block';
        selectedAddress.style.display = 'none';
    } else if (this.value) {
        const option = this.options[this.selectedIndex];
        document.getElementById('addr-fullname').textContent = option.dataset.fullname;
        document.getElementById('addr-phone').textContent = option.dataset.phone;
        document.getElementById('addr-address').textContent = option.dataset.address;
        
        newAddressForm.style.display = 'none';
        selectedAddress.style.display = 'block';
    } else {
        newAddressForm.style.display = 'none';
        selectedAddress.style.display = 'none';
    }
});

// Trigger on load if default address
if (document.getElementById('address-select').value) {
    document.getElementById('address-select').dispatchEvent(new Event('change'));
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>