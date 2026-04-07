
 @vite(['resources/css/userlayout/footer.css'])
 <footer class="site-footer">
    <div class="footer-container">

        <div class="footer-col">
            <h3 class="footer-logo"><?php echo __('user/footer.exclusive'); ?></h3>
            <h4 class="footer-heading"><?php echo __('user/footer.subscribe'); ?></h4>
            <p><?php echo __('user/footer.get_10_off'); ?></p>

            <form action="#" class="subscribe-form">
                <div class="input-wrapper">
                    <input type="email" placeholder="<?php echo __('user/footer.enter_email'); ?>" required>
                    <button type="submit" style="background: #FB2C36;padding: 14px;">
                        <i class="fa-regular fa-paper-plane"></i>
                    </button>
                </div>
            </form>
        </div>
        <div class="footer-col"></div>
        <div class="footer-col">
            <h4 class="footer-heading"><?php echo __('user/footer.support'); ?></h4>
            <p class="gray-color"><?php echo __('user/footer.address'); ?></p>
            <p class="gray-color">exclusive@gmail.com</p>
            <p class="gray-color">+88015-88888-9999</p>
        </div>

        <div class="footer-col">
            <h4 class="footer-heading"><?php echo __('user/footer.account'); ?></h4>
            <ul>
                <li><a href="#" class="gray-color"><?php echo __('user/footer.my_account'); ?></a></li>
                <li><a href="#" class="gray-color"><?php echo __('user/footer.login_register'); ?></a></li>
                <li><a href="#" class="gray-color"><?php echo __('user/footer.cart'); ?></a></li>
                <li><a href="#" class="gray-color"><?php echo __('user/footer.wishlist'); ?></a></li>
                <li><a href="#" class="gray-color"><?php echo __('user/footer.shop'); ?></a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4 class="footer-heading"><?php echo __('user/footer.quick_link'); ?></h4>
            <ul>
                <li><a href="#" class="gray-color"><?php echo __('user/footer.privacy'); ?></a></li>
                <li><a href="#" class="gray-color"><?php echo __('user/footer.terms'); ?></a></li>
                <li><a href="#" class="gray-color"><?php echo __('user/footer.faq'); ?></a></li>
                <li><a href="#" class="gray-color"><?php echo __('user/footer.contact'); ?></a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-container bottom-flex">
            <div class="copyright" style="color:#99A1AF">
                &copy; <?php echo date('Y'); ?>. <?php echo __('user/footer.copyright'); ?>
            </div>
            <div class="social-icons">
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>
</footer>
