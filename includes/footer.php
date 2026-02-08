</main>
    
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <h3>Camera Shop</h3>
                    <p>Hệ thống camera an ninh hàng đầu Việt Nam. Chuyên cung cấp các giải pháp an ninh toàn diện cho gia đình và doanh nghiệp.</p>
                    <div class="social-links">
                        <a href="#"><i class="icon-facebook"></i></a>
                        <a href="#"><i class="icon-youtube"></i></a>
                        <a href="#"><i class="icon-instagram"></i></a>
                        <a href="#"><i class="icon-zalo"></i></a>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h4>Hỗ trợ khách hàng</h4>
                    <ul>
                        <li><a href="#">Hướng dẫn mua hàng</a></li>
                        <li><a href="#">Chính sách bảo hành</a></li>
                        <li><a href="#">Chính sách đổi trả</a></li>
                        <li><a href="#">Phương thức thanh toán</a></li>
                        <li><a href="#">Câu hỏi thường gặp</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Về chúng tôi</h4>
                    <ul>
                        <li><a href="#">Giới thiệu công ty</a></li>
                        <li><a href="#">Tuyển dụng</a></li>
                        <li><a href="#">Tin tức</a></li>
                        <li><a href="#">Liên hệ</a></li>
                        <li><a href="#">Hệ thống showroom</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Thông tin liên hệ</h4>
                    <ul class="contact-info">
                        <li><i class="icon-location"></i> 123 Đường ABC, Quận XYZ, Hà Nội</li>
                        <li><i class="icon-phone"></i> Hotline: 1900-xxxx</li>
                        <li><i class="icon-email"></i> contact@camerashop.com</li>
                        <li><i class="icon-clock"></i> 8:00 - 22:00 (Kể cả T7, CN)</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="footer-payment">
                    <img src="<?php echo SITE_URL; ?>/assets/images/icons/visa.png" alt="Visa">
                    <img src="<?php echo SITE_URL; ?>/assets/images/icons/mastercard.png" alt="Mastercard">
                    <img src="<?php echo SITE_URL; ?>/assets/images/icons/momo.png" alt="Momo">
                    <img src="<?php echo SITE_URL; ?>/assets/images/icons/vnpay.png" alt="VNPay">
                </div>
                <p class="copyright">&copy; <?php echo date('Y'); ?> Camera Shop. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    <?php if (isset($extra_js)): ?>
        <?php foreach ($extra_js as $js): ?>
            <script src="<?php echo SITE_URL . $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>