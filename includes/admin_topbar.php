<header class="top-header">
    <div class="header-search">
        <input type="text" placeholder="<?php echo __('admin_search_placeholder'); ?>">
    </div>
    
    <div style="display: flex; gap: 0.75rem; align-items: center;">
        <!-- Language Switcher -->
        <div style="display: flex; background: hsla(var(--primary), 0.05); padding: 2px; border-radius: 99px; border: 1px solid hsla(var(--primary), 0.1);">
            <a href="?lang=ar" class="btn btn-sm <?php echo $current_lang == 'ar' ? 'btn-primary shadow-sm' : 'btn-ghost'; ?>" style="border-radius: 99px; padding: 0.25rem 0.75rem; font-size: 0.75rem;">عربي</a>
            <a href="?lang=en" class="btn btn-sm <?php echo $current_lang == 'en' ? 'btn-primary shadow-sm' : 'btn-ghost'; ?>" style="border-radius: 99px; padding: 0.25rem 0.75rem; font-size: 0.75rem;">EN</a>
        </div>

        <button class="btn btn-icon btn-outline" style="border-radius: 50%; width: 36px; height: 36px;">
            <i data-lucide="bell" size="18"></i>
        </button>
        
        <button class="btn btn-icon btn-outline" style="border-radius: 50%; width: 36px; height: 36px;">
            <i data-lucide="moon" size="18"></i>
        </button>

        <div style="display: flex; align-items: center; gap: 0.75rem; padding-inline-start: 1rem; border-inline-start: 1px solid hsl(var(--border));">
            <div style="text-align: end;">
                <div style="font-weight: 600; font-size: 0.9rem; line-height: 1.1;"><?php echo $_SESSION['user_name'] ?? 'Admin'; ?></div>
                <div style="font-size: 0.75rem; color: hsl(var(--muted-foreground));"><?php echo __('system_admin'); ?></div>
            </div>
            <div style="width: 36px; height: 36px; background: hsl(var(--primary)); border-radius: 50%; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.85rem;">
                <?php echo strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)); ?>
            </div>
        </div>
    </div>
</header>
