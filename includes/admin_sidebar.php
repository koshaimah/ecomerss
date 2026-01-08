<aside class="sidebar">
    <div class="sidebar-header">
        <div style="width: 32px; height: 32px; background: hsl(var(--primary)); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white;">
            <i data-lucide="shopping-bag" size="20"></i>
        </div>
        <span><?php echo __('admin_panel'); ?></span>
    </div>
    
    <div class="sidebar-menu">
        <div class="menu-label"><?php echo __('main'); ?></div>
        
        <a href="dashboard.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <i data-lucide="layout-dashboard"></i>
            <span><?php echo __('statistics'); ?></span>
        </a>
        
        <div class="menu-label"><?php echo __('store_management'); ?></div>
        
        <a href="orders.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
            <i data-lucide="shopping-cart"></i>
            <span><?php echo __('orders'); ?></span>
        </a>

        <a href="products.php" class="menu-item <?php echo in_array(basename($_SERVER['PHP_SELF']), ['products.php', 'add-product.php', 'edit-product.php']) ? 'active' : ''; ?>">
            <i data-lucide="package"></i>
            <span><?php echo __('products'); ?></span>
        </a>

        <a href="categories.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
            <i data-lucide="layers"></i>
            <span><?php echo __('categories'); ?></span>
        </a>
        
        <a href="users.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
            <i data-lucide="users"></i>
            <span><?php echo __('clients'); ?></span>
        </a>

        <div class="menu-label"><?php echo __('customization'); ?></div>

        <a href="settings.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
            <i data-lucide="settings"></i>
            <span><?php echo __('store_settings'); ?></span>
        </a>

        <a href="roles.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'roles.php' ? 'active' : ''; ?>">
            <i data-lucide="shield-check"></i>
            <span><?php echo __('permissions'); ?></span>
        </a>

        <a href="slider.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'slider.php' ? 'active' : ''; ?>">
            <i data-lucide="image"></i>
            <span><?php echo __('slider'); ?></span>
        </a>
    </div>

    <div style="padding: 1.5rem; border-top: 1px solid hsl(var(--border)); margin-top: auto;">
        <a href="../public/index.php" target="_blank" class="menu-item" style="margin: 0; background: #f8fafc; border: 1px solid #edf2f7;">
            <i data-lucide="external-link"></i>
            <span><?php echo __('visit_store'); ?></span>
        </a>
        <a href="../public/logout.php" class="menu-item" style="color: #ef4444; margin: 0.5rem 0 0;">
            <i data-lucide="log-out"></i>
            <span><?php echo __('logout'); ?></span>
        </a>
    </div>
</aside>
