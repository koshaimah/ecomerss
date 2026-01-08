<footer class="mt-20">
    <div class="container py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            <!-- Brand Column -->
            <div class="footer-col">
                <a href="index.php" class="flex items-center gap-3 mb-8 group">
                    <div class="flex items-center justify-center bg-primary text-white w-10 h-10 rounded-xl shadow-lg">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    </div>
                    <span class="font-extrabold text-2xl tracking-tight text-white"><?php echo __('mystore'); ?></span>
                </a>
                <p class="text-slate-400 text-sm leading-relaxed mb-8">
                    <?php echo __('footer_desc'); ?>
                </p>
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-slate-400 hover:bg-primary hover:text-white transition-all duration-300">
                        <i data-lucide="instagram" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-slate-400 hover:bg-primary hover:text-white transition-all duration-300">
                        <i data-lucide="twitter" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-slate-400 hover:bg-primary hover:text-white transition-all duration-300">
                        <i data-lucide="facebook" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h4 class="text-white font-bold mb-8"><?php echo __('quick_links'); ?></h4>
                <ul class="footer-links">
                    <li><a href="index.php"><?php echo __('home'); ?></a></li>
                    <li><a href="products.php"><?php echo __('all_products'); ?></a></li>
                    <li><a href="offers.php"><?php echo __('offers'); ?></a></li>
                    <li><a href="about.php"><?php echo __('about'); ?></a></li>
                    <li><a href="contact.php"><?php echo __('contact'); ?></a></li>
                </ul>
            </div>

            <!-- Customer Service -->
            <div class="footer-col">
                <h4 class="text-white font-bold mb-8"><?php echo __('customer_service'); ?></h4>
                <ul class="footer-links">
                    <li><a href="#"><?php echo __('order_tracking'); ?></a></li>
                    <li><a href="#"><?php echo __('privacy_policy'); ?></a></li>
                    <li><a href="#"><?php echo __('terms_conditions'); ?></a></li>
                    <li><a href="#"><?php echo __('faq'); ?></a></li>
                    <li><a href="#"><?php echo __('support_center'); ?></a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="footer-col">
                <h4 class="text-white font-bold mb-8"><?php echo __('newsletter'); ?></h4>
                <p class="text-slate-400 text-sm mb-6"><?php echo __('newsletter_desc'); ?></p>
                <form class="flex flex-col gap-3">
                    <input type="email" placeholder="<?php echo __('your_email'); ?>" class="bg-white/5 border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-primary transition-colors">
                    <button class="btn btn-primary w-full"><?php echo __('subscribe_now'); ?></button>
                </form>
            </div>
        </div>

        <div class="footer-bottom mt-20 pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-slate-500 text-sm">
                &copy; <?php echo date('Y'); ?> <?php echo __('mystore'); ?>. <?php echo __('all_rights_reserved'); ?>
            </p>
            <div class="flex gap-6 grayscale opacity-50">
                <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" alt="Visa" class="h-4">
                <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="Mastercard" class="h-6">
                <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" alt="PayPal" class="h-5">
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    // Initialize Lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
