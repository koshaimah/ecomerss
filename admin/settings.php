<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $languages[$current_lang]['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('manage_settings'); ?> - <?php echo __('admin_panel'); ?></title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .settings-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem; 
            margin-top: 1rem;
         }
        .setting-nav-card { 
            background: white; 
            border: 1px solid #edf2f7; 
            border-radius: 16px; 
            padding: 1.5rem; 
            display: flex; 
            align-items: center; 
            gap: 1.25rem; 
            cursor: pointer; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .setting-nav-card:hover { 
            transform: translateY(-5px); 
            border-color: var(--primary); 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
        }
        .setting-nav-card .icon-box { 
            width: 50px; 
            height: 50px; 
            border-radius: 12px; 
            background: hsla(var(--primary), 0.1); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            color: hsl(var(--primary)); 
        }
        .setting-nav-card .content h4 { 
            font-weight: 800; 
            margin: 0; 
            font-size: 1rem; 
        }
        .setting-nav-card .content p {
             font-size: 0.8rem; 
             color: #64748b; 
             margin-top: 0.2rem;
        }

        .settings-view-container { 
            display: none;
        }
        .settings-view-container.active { 
            display: block; 
            animation: slideUp 0.4s ease-out;
        }
        
        @keyframes slideUp {
            from { opacity: 0; 
                transform: translateY(10px); 
                 }
            to { 
                opacity: 1; 
                transform: translateY(0);
               }
        }

        .back-btn { 
            display: inline-flex; 
            align-items: center; 
            gap: 0.5rem; 
            color: #64748b; 
            font-weight: 600; 
            cursor: pointer; 
            margin-bottom: 1.5rem;
            transition: color 0.2s;
        }
        .back-btn:hover { 
            color: var(--primary); 
        }

        .setting-section-title { 
            font-weight: 800; 
            font-size: 1.25rem; 
            margin-bottom: 2rem; 
            padding-bottom: 1rem; 
            border-bottom: 2px solid #f1f5f9;
            display: flex; 
            align-items: center; 
            gap: 0.75rem; 
            color: #1e293b;
        }

        .form-grid
         {
             display: grid; 
             grid-template-columns: 1fr 1fr; 
             gap: 1.5rem; 
         }
        .setting-group {
             margin-bottom: 1.5rem;
             }
        .setting-label {
             display: block; 
             font-weight: 700; 
             margin-bottom: 0.5rem;
              font-size: 0.9rem;
               color: #475569;
         }
        
        .toggle-switch 
        { 
            position: relative;
            display: inline-block;
            width: 44px; 
            height: 22px;
             
        }
        .toggle-switch input {
            opacity: 0; 
            width: 0; 
            height: 0;
         }
        .slider {
             position: absolute;
             cursor: pointer; top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e1;
            transition: .4s; border-radius: 34px; 
        }
        .slider:before { 
            position: absolute; 
            content: ""; 
            height: 16px; 
            width: 16px; 
            left: 3px; 
            bottom: 3px; 
            background-color: white; 
            transition: .4s; 
            border-radius: 50%;
         }
        input:checked + .slider { background-color: #1e3a8a; }
        input:checked + .slider:before { transform: translateX(22px); }

        .setting-card
         {
            background: white; 
            border: 1px solid #edf2f7; 
            border-radius: 12px; 
            padding: 1.5rem; 
            margin-bottom: 1.5rem;
         }
        .setting-row 
        {
             display: flex; 
             justify-content: space-between; 
             align-items: center; 
             padding: 1rem 0; 
             border-bottom: 1px solid #f8fafc;
         }
        .setting-row:last-child { border-bottom: none; }
        .setting-info h5 {
            margin: 0;
            font-weight: 700;
            font-size: 0.95rem;
        }
        .setting-info p
        {
             margin: 0.25rem 0 0; 
             font-size: 0.8rem;
             color: #64748b; 
        }
    </style>
</head>
<body>

    <div class="admin-layout">
        <?php include '../includes/admin_sidebar.php'; ?>
        
        <main class="main-content">
            <?php include '../includes/admin_topbar.php'; ?>
            
            <div class="content-wrapper">
                
                <?php $activeTab = $_GET['tab'] ?? ''; ?>

                <!-- 1. Main Landing Grid -->
                <?php if(!$activeTab): ?>
                <div class="animate-fade-in">
                    <div style="margin-bottom: 2rem;">
                        <h1 style="font-size: 1.75rem; font-weight: 900;"><?php echo __('manage_settings'); ?></h1>
                        <p style="color: #64748b;"><?php echo __('settings_desc'); ?></p>
                    </div>

                    <div class="settings-grid">
                        <div class="setting-nav-card" onclick="location.href='?tab=general'">
                            <div class="icon-box"><i data-lucide="settings"></i></div>
                            <div class="content"><h4><?php echo __('general_settings'); ?></h4><p><?php echo __('general_settings_desc'); ?></p></div>
                        </div>
                        <div class="setting-nav-card" onclick="location.href='?tab=locale'">
                            <div class="icon-box"><i data-lucide="globe"></i></div>
                            <div class="content"><h4><?php echo __('locale_settings'); ?></h4><p><?php echo __('locale_settings_desc'); ?></p></div>
                        </div>
                        <div class="setting-nav-card" onclick="location.href='?tab=mail'">
                            <div class="icon-box"><i data-lucide="mail"></i></div>
                            <div class="content"><h4><?php echo __('mail_settings'); ?></h4><p><?php echo __('mail_settings_desc'); ?></p></div>
                        </div>
                        <div class="setting-nav-card" onclick="location.href='?tab=payment'">
                            <div class="icon-box"><i data-lucide="credit-card"></i></div>
                            <div class="content"><h4><?php echo __('payment_settings'); ?></h4><p><?php echo __('payment_settings_desc'); ?></p></div>
                        </div>
                        <div class="setting-nav-card" onclick="location.href='?tab=shipping'">
                            <div class="icon-box"><i data-lucide="truck"></i></div>
                            <div class="content"><h4><?php echo __('shipping_settings'); ?></h4><p><?php echo __('shipping_settings_desc'); ?></p></div>
                        </div>
                        <div class="setting-nav-card" onclick="location.href='?tab=notifications'">
                            <div class="icon-box"><i data-lucide="bell"></i></div>
                            <div class="content"><h4><?php echo __('notifications_settings'); ?></h4><p><?php echo __('notifications_settings_desc'); ?></p></div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- 2. Detail Panels -->
                <div id="settingDetails" style="<?php echo $activeTab ? 'display:block;' : 'display:none;'; ?>">
                    <div class="back-btn" onclick="location.href='settings.php'">
                        <i data-lucide="<?php echo $languages[$current_lang]['dir'] == 'rtl' ? 'arrow-right' : 'arrow-left'; ?>"></i> <?php echo __('back_to_main_settings'); ?>
                    </div>

                    <form method="POST" enctype="multipart/form-data">
                        
                        <!-- TAB: General -->
                        <div id="panel-general" class="settings-view-container <?php echo $activeTab == 'general' ? 'active' : ''; ?>">
                            <div class="table-card" style="padding: 2.5rem;">
                                <h3 class="setting-section-title"><i data-lucide="info"></i> <?php echo __('store_info'); ?></h3>
                                <div class="form-grid">
                                    <div class="setting-group">
                                        <label class="setting-label"><?php echo __('store_name'); ?></label>
                                        <input type="text" class="form-input" value="متجر وفرة">
                                    </div>
                                    <div class="setting-group">
                                        <label class="setting-label"><?php echo __('store_email_label'); ?></label>
                                        <input type="email" class="form-input" value="admin@wafra.com">
                                    </div>
                                    <div class="setting-group">
                                        <label class="setting-label"><?php echo __('store_phone_label'); ?></label>
                                        <input type="text" class="form-input" value="+966 50 000 0000">
                                    </div>
                                    <div class="setting-group">
                                        <label class="setting-label"><?php echo __('store_address_label'); ?></label>
                                        <input type="text" class="form-input" value="الرياض، المملكة العربية السعودية">
                                    </div>
                                </div>
                                <div class="setting-group">
                                    <label class="setting-label"><?php echo __('store_desc_label'); ?></label>
                                    <textarea class="form-input" rows="3">وجهتك الأولى للحصول على أفضل المنتجات العالمية والمحلية.</textarea>
                                </div>
                                <div class="setting-group">
                                    <label class="setting-label"><?php echo __('store_logo_label'); ?></label>
                                    <div style="display: flex; align-items: center; gap: 1rem; margin-top: 0.5rem;">
                                        <div style="width: 60px; height: 60px; border: 1px dashed #cbd5e1; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><i data-lucide="image" color="#94a3b8"></i></div>
                                        <input type="file" class="form-input" style="flex: 1;">
                                    </div>
                                </div>

                                <h3 class="setting-section-title" style="margin-top: 3rem;"><i data-lucide="shield"></i> <?php echo __('operation_settings'); ?></h3>
                                <div class="setting-card">
                                    <div class="setting-row">
                                        <div class="setting-info"><h5><?php echo __('maintenance_mode'); ?></h5><p><?php echo __('maintenance_mode_desc'); ?></p></div>
                                        <label class="toggle-switch"><input type="checkbox"><span class="slider"></span></label>
                                    </div>
                                    <div class="setting-row">
                                        <div class="setting-info"><h5><?php echo __('allow_registration'); ?></h5><p><?php echo __('allow_registration_desc'); ?></p></div>
                                        <label class="toggle-switch"><input type="checkbox" checked><span class="slider"></span></label>
                                    </div>
                                    <div class="setting-row">
                                        <div class="setting-info"><h5><?php echo __('email_verification'); ?></h5><p><?php echo __('email_verification_desc'); ?></p></div>
                                        <label class="toggle-switch"><input type="checkbox"><span class="slider"></span></label>
                                    </div>
                                </div>
                                <button class="btn btn-primary" style="padding: 0.8rem 2.5rem;"><?php echo __('save_general_settings'); ?></button>
                            </div>
                        </div>

                        <!-- TAB: Locale -->
                        <div id="panel-locale" class="settings-view-container <?php echo $activeTab == 'locale' ? 'active' : ''; ?>">
                            <div class="table-card" style="padding: 2.5rem;">
                                <h3 class="setting-section-title"><i data-lucide="globe"></i> <?php echo __('locale_settings'); ?></h3>
                                <div class="form-grid">
                                    <div class="setting-group">
                                        <label class="setting-label"><?php echo __('default_language'); ?></label>
                                        <select class="form-input"><option>العربية (Arabic)</option><option>English (الإنجليزية)</option></select>
                                    </div>
                                    <div class="setting-group">
                                        <label class="setting-label"><?php echo __('currency_label_set'); ?></label>
                                        <select class="form-input"><option>ريال يمني  (YR)</option><option>دولار أمريكي (USD)</option><option>دينار كويتي (KWD)</option></select>
                                    </div>
                                    <div class="setting-group">
                                        <label class="setting-label"><?php echo __('timezone'); ?></label>
                                        <select class="form-input"><option>صنعاء (GMT+3)</option><option>القدس (GMT+4)</option><option>القاهرة (GMT+2)</option></select>
                                    </div>
                                    <div class="setting-group">
                                        <label class="setting-label"><?php echo __('date_format'); ?></label>
                                        <select class="form-input"><option>DD/MM/YYYY</option><option>YYYY-MM-DD</option><option>MM/DD/YYYY</option></select>
                                    </div>
                                </div>
                                <button class="btn btn-primary" style="padding: 0.8rem 2.5rem;"><?php echo __('save_locale_settings'); ?></button>
                            </div>
                        </div>

                        <!-- TAB: Mail -->
                        <div id="panel-mail" class="settings-view-container <?php echo $activeTab == 'mail' ? 'active' : ''; ?>">
                            <div class="table-card" style="padding: 2.5rem;">
                                <h3 class="setting-section-title"><i data-lucide="mail"></i> <?php echo __('smtp_server'); ?> (SMTP)</h3>
                                <div class="form-grid">
                                    <div class="setting-group"><label class="setting-label"><?php echo __('smtp_server'); ?></label><input type="text" class="form-input" placeholder="smtp.gmail.com"></div>
                                    <div class="setting-group"><label class="setting-label"><?php echo __('smtp_port'); ?></label><input type="number" class="form-input" placeholder="587"></div>
                                    <div class="setting-group"><label class="setting-label"><?php echo __('smtp_user'); ?></label><input type="text" class="form-input" placeholder="user@gmail.com"></div>
                                    <div class="setting-group"><label class="setting-label"><?php echo __('smtp_pass'); ?></label><input type="password" class="form-input" placeholder="********"></div>
                                </div>
                                <div class="setting-group">
                                    <label class="setting-label"><?php echo __('encryption_label'); ?></label>
                                    <div style="display: flex; gap: 1rem; margin-top: 0.5rem;">
                                        <label style="display: flex; align-items: center; gap: 0.4rem; cursor: pointer;"><input type="radio" name="ssl" checked> TLS / SSL</label>
                                        <label style="display: flex; align-items: center; gap: 0.4rem; cursor: pointer;"><input type="radio" name="ssl"> <?php echo __('none'); ?></label>
                                    </div>
                                </div>
                                <div class="form-grid">
                                    <div class="setting-group"><label class="setting-label"><?php echo __('sender_name'); ?></label><input type="text" class="form-input" value="متجر وفرة"></div>
                                    <div class="setting-group"><label class="setting-label"><?php echo __('sender_email'); ?></label><input type="email" class="form-input" value="noreply@wafra.com"></div>
                                </div>
                                <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                                    <button class="btn btn-primary" style="padding: 0.8rem 2.5rem;"><?php echo __('save_changes'); ?></button>
                                    <button type="button" class="btn btn-outline" style="padding: 0.8rem 1.5rem;"><?php echo __('test_connection'); ?> <i data-lucide="send" size="14"></i></button>
                                </div>
                            </div>
                        </div>

                        <!-- TAB: Payment -->
                        <div id="panel-payment" class="settings-view-container <?php echo $activeTab == 'payment' ? 'active' : ''; ?>">
                            <div class="table-card" style="padding: 2.5rem;">
                                <h3 class="setting-section-title"><i data-lucide="credit-card"></i> <?php echo __('available_payment_methods'); ?></h3>
                                <div class="setting-card">
                                    <div class="setting-row">
                                        <div class="setting-info"><h5><?php echo __('credit_cards'); ?></h5><p><?php echo __('credit_cards_desc'); ?></p></div>
                                        <label class="toggle-switch"><input type="checkbox" checked><span class="slider"></span></label>
                                    </div>
                                    <div class="setting-row">
                                        <div class="setting-info"><h5><?php echo __('cod_label'); ?></h5><p><?php echo __('cod_label_desc'); ?></p></div>
                                        <label class="toggle-switch"><input type="checkbox" checked><span class="slider"></span></label>
                                    </div>
                                    <div class="setting-row">
                                        <div class="setting-info"><h5><?php echo __('apple_pay'); ?></h5><p><?php echo __('apple_pay_desc'); ?></p></div>
                                        <label class="toggle-switch"><input type="checkbox"><span class="slider"></span></label>
                                    </div>
                                    <div class="setting-row">
                                        <div class="setting-info"><h5><?php echo __('stc_pay'); ?></h5><p><?php echo __('stc_pay_desc'); ?></p></div>
                                        <label class="toggle-switch"><input type="checkbox"><span class="slider"></span></label>
                                    </div>
                                </div>
                                <button class="btn btn-primary" style="padding: 0.8rem 2.5rem;"><?php echo __('update_payment_methods'); ?></button>
                            </div>
                        </div>

                        <!-- TAB: Shipping -->
                        <div id="panel-shipping" class="settings-view-container <?php echo $activeTab == 'shipping' ? 'active' : ''; ?>">
                            <div class="table-card" style="padding: 2.5rem;">
                                <h3 class="setting-section-title"><i data-lucide="truck"></i> <?php echo __('shipping_delivery_settings'); ?></h3>
                                <div class="setting-card">
                                    <div class="setting-row">
                                        <div class="setting-info"><h5><?php echo __('enable_free_shipping'); ?></h5><p><?php echo __('enable_free_shipping_desc'); ?></p></div>
                                        <label class="toggle-switch"><input type="checkbox" checked><span class="slider"></span></label>
                                    </div>
                                </div>
                                <div class="form-grid">
                                    <div class="setting-group">
                                        <label class="setting-label"><?php echo __('free_shipping_limit'); ?></label>
                                        <div style="position: relative;"><input type="number" class="form-input" value="300"><span style="position: absolute; <?php echo $languages[$current_lang]['dir'] == 'rtl' ? 'left: 1rem;' : 'right: 1rem;'; ?> top: 0.7rem; color: #94a3b8; font-weight: 700;"><?php echo __('currency_sar'); ?></span></div>
                                    </div>
                                    <div class="setting-group">
                                        <label class="setting-label"><?php echo __('default_shipping_cost'); ?></label>
                                        <div style="position: relative;"><input type="number" class="form-input" value="25"><span style="position: absolute; <?php echo $languages[$current_lang]['dir'] == 'rtl' ? 'left: 1rem;' : 'right: 1rem;'; ?> top: 0.7rem; color: #94a3b8; font-weight: 700;"><?php echo __('currency_sar'); ?></span></div>
                                    </div>
                                </div>
                                <button class="btn btn-primary" style="padding: 0.8rem 2.5rem;"><?php echo __('save_shipping_options'); ?></button>
                            </div>
                        </div>

                        <!-- TAB: Notifications -->
                        <div id="panel-notifications" class="settings-view-container <?php echo $activeTab == 'notifications' ? 'active' : ''; ?>">
                            <div class="table-card" style="padding: 2.5rem;">
                                <h3 class="setting-section-title"><i data-lucide="bell"></i> <?php echo __('notification_system'); ?></h3>
                                <div class="setting-card">
                                    <div class="setting-row">
                                        <div class="setting-info"><h5><?php echo __('new_order_alert'); ?></h5><p><?php echo __('new_order_alert_desc'); ?></p></div>
                                        <label class="toggle-switch"><input type="checkbox" checked><span class="slider"></span></label>
                                    </div>
                                    <div class="setting-row">
                                        <div class="setting-info"><h5><?php echo __('out_of_stock_alert'); ?></h5><p><?php echo __('out_of_stock_alert_desc'); ?></p></div>
                                        <label class="toggle-switch"><input type="checkbox" checked><span class="slider"></span></label>
                                    </div>
                                    <div class="setting-row">
                                        <div class="setting-info"><h5><?php echo __('new_review_alert'); ?></h5><p><?php echo __('new_review_alert_desc'); ?></p></div>
                                        <label class="toggle-switch"><input type="checkbox"><span class="slider"></span></label>
                                    </div>
                                    <div class="setting-row">
                                        <div class="setting-info"><h5><?php echo __('new_customer_alert'); ?></h5><p><?php echo __('new_customer_alert_desc'); ?></p></div>
                                        <label class="toggle-switch"><input type="checkbox"><span class="slider"></span></label>
                                    </div>
                                </div>
                                <div class="setting-group" style="width: 250px;">
                                    <label class="setting-label"><?php echo __('low_stock_limit'); ?></label>
                                    <input type="number" class="form-input" value="5">
                                </div>
                                <button class="btn btn-primary" style="padding: 0.8rem 2.5rem;"><?php echo __('save_notifications'); ?></button>
                            </div>
                        </div>

                    </form>
                </div>

            </div>
        </main>
    </div>

    <?php include '../includes/admin_footer_scripts.php'; ?>
</body>
</html>





