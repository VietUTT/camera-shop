<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/user-check.php';

$page_title = 'Giỏ hàng';
$user_id = getUserId();
$cart_items = getCart($user_id);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1 class="section-title">Giỏ Hàng Của Bạn</h1>
    
    <?php if (empty($cart_items)): ?>
        <div style="text-align: center; padding: 80px 20px; background: white; border-radius: 8px;">
            <div style="font-size: 64px; margin-bottom: 20px;">🛒</div>
            <h3 style="margin-bottom: 10px;">Giỏ hàng trống</h3>
            <p style="color: var(--text-gray); margin-bottom: 20px;">Hãy thêm sản phẩm vào giỏ hàng để tiếp tục mua sắm!</p>
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">Tiếp tục mua sắm</a>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
            <!-- Cart Items -->
            <div style="background: white; padding: 25px; border-radius: 8px;">
                <!-- Select All -->
                <div style="padding: 15px; background: var(--light-bg); border-radius: 4px; margin-bottom: 20px; display: flex; align-items: center;">
                    <input type="checkbox" id="select-all" style="width: 18px; height: 18px; cursor: pointer;">
                    <label for="select-all" style="margin-left: 10px; cursor: pointer; font-weight: 600;">
                        Chọn tất cả (<?php echo count($cart_items); ?> sản phẩm)
                    </label>
                </div>
                
                <!-- Cart Items Grid -->
                <div id="cart-items-container">
                    <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item" data-cart-id="<?php echo $item['cart_id']; ?>" 
                         data-price="<?php echo $item['price']; ?>"
                         style="display: grid; grid-template-columns: auto 1fr auto; gap: 20px; padding: 20px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 15px;">
                        
                        <!-- Checkbox -->
                        <div style="display: flex; align-items: center;">
                            <input type="checkbox" class="item-checkbox" data-cart-id="<?php echo $item['cart_id']; ?>"
                                   <?php echo $item['selected'] ? 'checked' : ''; ?>
                                   style="width: 18px; height: 18px; cursor: pointer;">
                        </div>
                        
                        <!-- Product Info -->
                        <div style="display: grid; grid-template-columns: 100px 1fr; gap: 15px;">
                            <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo $item['image']; ?>" 
                                 alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                 style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;"
                                 onerror="this.src='<?php echo SITE_URL; ?>/assets/images/products/default.jpg'">
                            <div>
                                <h3 style="margin-bottom: 8px; font-size: 16px;">
                                    <!-- <a href="?php echo SITE_URL; ?>/product-detail.php?slug=?php echo $item['slug']; ?>"  -->
                                       <!-- style="color: var(--text-dark);"> -->
                                        <?php echo htmlspecialchars($item['product_name']); ?>
                                    </a>
                                </h3>
                                <div style="color: var(--accent-color); font-size: 18px; font-weight: 600; margin-bottom: 10px;">
                                    <?php echo formatPrice($item['price']); ?>
                                </div>
                                <div style="color: var(--text-gray); font-size: 14px;">
                                    Còn lại: <?php echo $item['stock_quantity']; ?> sản phẩm
                                </div>
                            </div>
                        </div>
                        
                        <!-- Quantity & Actions -->
                        <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 15px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <button class="btn-quantity" data-action="decrease" data-cart-id="<?php echo $item['cart_id']; ?>"
                                        style="width: 30px; height: 30px; border: 1px solid var(--border-color); background: white; border-radius: 4px; cursor: pointer;">-</button>
                                <input type="number" class="quantity-input" data-cart-id="<?php echo $item['cart_id']; ?>"
                                       value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock_quantity']; ?>"
                                       style="width: 60px; text-align: center; padding: 5px; border: 1px solid var(--border-color); border-radius: 4px;">
                                <button class="btn-quantity" data-action="increase" data-cart-id="<?php echo $item['cart_id']; ?>"
                                        style="width: 30px; height: 30px; border: 1px solid var(--border-color); background: white; border-radius: 4px; cursor: pointer;">+</button>
                            </div>
                            <button class="btn-remove" data-cart-id="<?php echo $item['cart_id']; ?>"
                                    style="color: var(--error); background: none; border: none; cursor: pointer; font-size: 14px;">
                                🗑️ Xóa
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div>
                <div style="background: white; padding: 25px; border-radius: 8px; position: sticky; top: 100px;">
                    <h3 style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--primary-color);">
                        Thông tin đơn hàng
                    </h3>
                    
                    <div style="margin-bottom: 15px; display: flex; justify-content: space-between;">
                        <span>Sản phẩm đã chọn:</span>
                        <strong id="selected-count">0</strong>
                    </div>
                    
                    <div style="margin-bottom: 15px; display: flex; justify-content: space-between;">
                        <span>Tạm tính:</span>
                        <strong id="subtotal">0đ</strong>
                    </div>
                    
                    <div style="margin-bottom: 15px; display: flex; justify-content: space-between;">
                        <span>Phí vận chuyển:</span>
                        <span id="shipping-fee">30,000đ</span>
                    </div>
                    
                    <div style="padding-top: 15px; margin-top: 15px; border-top: 2px solid var(--border-color); display: flex; justify-content: space-between; font-size: 18px;">
                        <strong>Tổng cộng:</strong>
                        <strong id="total" style="color: var(--accent-color);">0đ</strong>
                    </div>
                    
                    <button id="checkout-btn" class="btn btn-primary" disabled
                            style="width: 100%; margin-top: 20px; padding: 14px; font-size: 16px;">
                        Thanh toán
                    </button>
                    
                    <a href="<?php echo SITE_URL; ?>/products.php" class="btn" 
                       style="width: 100%; margin-top: 10px; text-align: center; background: var(--text-gray);">
                        Tiếp tục mua sắm
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
const SHIPPING_FEE = 30000;

// Calculate total
function calculateTotal() {
    let selectedCount = 0;
    let subtotal = 0;
    
    document.querySelectorAll('.item-checkbox:checked').forEach(checkbox => {
        const cartItem = checkbox.closest('.cart-item');
        const price = parseFloat(cartItem.dataset.price);
        const quantity = parseInt(cartItem.querySelector('.quantity-input').value);
        
        selectedCount++;
        subtotal += price * quantity;
    });
    
    const total = subtotal + (selectedCount > 0 ? SHIPPING_FEE : 0);
    
    document.getElementById('selected-count').textContent = selectedCount;
    document.getElementById('subtotal').textContent = formatPrice(subtotal);
    document.getElementById('total').textContent = formatPrice(total);
    document.getElementById('checkout-btn').disabled = selectedCount === 0;
}

function formatPrice(price) {
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(price);
}

// Select all
document.getElementById('select-all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = this.checked;
        updateSelection(cb.dataset.cartId, this.checked);
    });
    calculateTotal();
});

// Item checkbox
document.querySelectorAll('.item-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        updateSelection(this.dataset.cartId, this.checked);
        calculateTotal();
        
        // Update select all
        const allChecked = document.querySelectorAll('.item-checkbox').length === 
                          document.querySelectorAll('.item-checkbox:checked').length;
        document.getElementById('select-all').checked = allChecked;
    });
});

// Quantity buttons
document.querySelectorAll('.btn-quantity').forEach(btn => {
    btn.addEventListener('click', function() {
        const cartId = this.dataset.cartId;
        const input = document.querySelector(`.quantity-input[data-cart-id="${cartId}"]`);
        const action = this.dataset.action;
        
        let newQty = parseInt(input.value);
        if (action === 'increase') {
            newQty++;
        } else if (action === 'decrease' && newQty > 1) {
            newQty--;
        }
        
        if (newQty <= parseInt(input.max)) {
            input.value = newQty;
            updateQuantity(cartId, newQty);
        }
    });
});

// Quantity input
document.querySelectorAll('.quantity-input').forEach(input => {
    input.addEventListener('change', function() {
        const cartId = this.dataset.cartId;
        let qty = parseInt(this.value);
        if (qty < 1) qty = 1;
        if (qty > parseInt(this.max)) qty = parseInt(this.max);
        this.value = qty;
        updateQuantity(cartId, qty);
    });
});

// Remove button
document.querySelectorAll('.btn-remove').forEach(btn => {
    btn.addEventListener('click', function() {
        if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
            removeFromCart(this.dataset.cartId);
        }
    });
});

// Update selection
function updateSelection(cartId, selected) {
    fetch('<?php echo SITE_URL; ?>/user/process-cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=select&cart_id=${cartId}&selected=${selected ? 1 : 0}`
    });
}

// Update quantity
function updateQuantity(cartId, quantity) {
    fetch('<?php echo SITE_URL; ?>/user/process-cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=update&cart_id=${cartId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            calculateTotal();
        }
    });
}

// Remove from cart
function removeFromCart(cartId) {
    fetch('<?php echo SITE_URL; ?>/user/process-cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=remove&cart_id=${cartId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

// Checkout
document.getElementById('checkout-btn')?.addEventListener('click', function() {
    const selectedItems = document.querySelectorAll('.item-checkbox:checked');
    if (selectedItems.length > 0) {
        window.location.href = '<?php echo SITE_URL; ?>/user/checkout.php';
    }
});

// Initial calculation
calculateTotal();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>