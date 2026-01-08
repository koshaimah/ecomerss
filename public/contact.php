<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $subject = sanitizeInput($_POST['subject']);
    $message = sanitizeInput($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $phone, $subject, $message])) {
            setFlashMessage('success', __('message_success'));
        } else {
            setFlashMessage('error', __('message_error'));
        }
    } else {
        setFlashMessage('error', __('fill_required_fields'));
    }
    redirect('contact.php');
}
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $lang_data['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo __('contact'); ?> - <?php echo $current_lang == 'ar' ? 'متجري' : 'MyStore'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
        }
        @media (max-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .why-us-box {
            background: white;
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            padding: 32px;
            margin-bottom: 24px;
        }
        
        .urgent-box {
            background: linear-gradient(135deg, #1F3A5F 0%, #2C4F7C 100%);
            border-radius: 16px;
            padding: 32px;
            color: white;
        }
        
        .social-icons {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }
        .social-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }
        .social-icon:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .form-box {
            background: white;
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            padding: 32px;
            height: 100%;
        }

        .info-card i {
            transition: transform 0.3s;
        }
        .info-card:hover i {
            transform: scale(1.1);
        }
    </style>
</head>
<body>
    <?php include '../includes/nav.php'; ?>

    <!-- Hero Section -->
    <div style="background: linear-gradient(to bottom, #F9FAFB, #FFFFFF); padding: 5rem 0; text-align: center;">
        <div class="container">
            <h1 class="text-5xl font-extrabold mb-4 text-[#1F3A5F]"><?php echo __('contact'); ?></h1>
            <p class="text-gray-500 text-lg max-w-2xl mx-auto">
                <?php echo __('contact_hero_desc'); ?>
            </p>
        </div>
    </div>

    <div class="container pb-20">
        
        <!-- قسم المعلومات جنب بعض -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">

            <!-- ساعات العمل -->
            <div class="info-card bg-white rounded-xl p-6 shadow-sm border border-gray-100 text-center h-full flex flex-col items-center justify-center hover:shadow-md transition-shadow">
                <div class="w-14 h-14 mx-auto mb-4 bg-[#1F3A5F] text-white rounded-full flex items-center justify-center shrink-0">
                    <i data-lucide="clock" size="24"></i>
                </div>
                <h3 class="font-bold text-[#1F3A5F] text-lg mb-2"><?php echo __('working_hours'); ?></h3>
                <p class="text-gray-500 text-sm mb-1"><?php echo __('saturday_thursday'); ?></p>
                <p class="text-[#1F3A5F] font-bold text-sm dir-ltr">9:00 AM - 6:00 PM</p>
            </div>

            <!-- الموقع -->
            <div class="info-card bg-white rounded-xl p-6 shadow-sm border border-gray-100 text-center h-full flex flex-col items-center justify-center hover:shadow-md transition-shadow">
                <div class="w-14 h-14 mx-auto mb-4 bg-[#1F3A5F] text-white rounded-full flex items-center justify-center shrink-0">
                    <i data-lucide="map-pin" size="24"></i>
                </div>
                <h3 class="font-bold text-[#1F3A5F] text-lg mb-2"><?php echo __('address'); ?></h3>
                <p class="text-gray-500 text-sm mb-1"><?php echo __('location_yemen'); ?></p>
                <p class="text-[#1F3A5F] font-bold text-xs mt-auto">
                    <?php echo __('remote_work_desc'); ?>
                </p>
            </div>

            <!-- رقم الهاتف -->
            <div class="info-card bg-white rounded-xl p-6 shadow-sm border border-gray-100 text-center h-full flex flex-col items-center justify-center hover:shadow-md transition-shadow">
                <div class="w-14 h-14 mx-auto mb-4 bg-[#1F3A5F] text-white rounded-full flex items-center justify-center shrink-0">
                    <i data-lucide="phone" size="24"></i>
                </div>
                <h3 class="font-bold text-[#1F3A5F] text-lg mb-2"><?php echo __('phone'); ?></h3>
                <p class="text-gray-500 text-sm mb-1 dir-ltr">+967 775 459 135</p>
                <p class="text-green-600 font-bold text-xs mt-auto">
                    <?php echo __('available_to_respond'); ?>
                </p>
            </div>

            <!-- البريد الإلكتروني -->
            <div class="info-card bg-white rounded-xl p-6 shadow-sm border border-gray-100 text-center h-full flex flex-col items-center justify-center hover:shadow-md transition-shadow">
                <div class="w-14 h-14 mx-auto mb-4 bg-[#1F3A5F] text-white rounded-full flex items-center justify-center shrink-0">
                    <i data-lucide="mail" size="24"></i>
                </div>
                <h3 class="font-bold text-[#1F3A5F] text-lg mb-2"><?php echo __('email'); ?></h3>
                <p class="text-gray-500 text-sm mb-1 dir-ltr">mkoshaimah@gmail.com</p>
                <p class="text-blue-600 font-bold text-xs mt-auto">
                    <?php echo __('write_to_us'); ?>
                </p>
            </div>

        </div>


        <div class="contact-grid">
            <!-- الجانب الأيسر (النموذج) -->
            <div>
                <div class="form-box">
                    <h2 class="text-2xl font-bold mb-8 text-[#1F3A5F]"><?php echo __('send_message_title'); ?></h2>
                    <form method="POST" class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700"><?php echo __('full_name'); ?> *</label>
                            <input type="text" name="name" class="w-full p-3 rounded-lg border border-gray-300 bg-white focus:outline-none focus:border-[#1F3A5F] focus:ring-2 focus:ring-[#1F3A5F]/20 transition-all placeholder:text-gray-400" placeholder="<?php echo __('contact_name_placeholder'); ?>" required>
                        </div>
                        
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700"><?php echo __('email'); ?> *</label>
                            <input type="email" name="email" class="w-full p-3 rounded-lg border border-gray-300 bg-white focus:outline-none focus:border-[#1F3A5F] focus:ring-2 focus:ring-[#1F3A5F]/20 transition-all placeholder:text-gray-400" placeholder="example@email.com" required>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-700"><?php echo __('phone'); ?></label>
                                <input type="tel" name="phone" class="w-full p-3 rounded-lg border border-gray-300 bg-white focus:outline-none focus:border-[#1F3A5F] focus:ring-2 focus:ring-[#1F3A5F]/20 transition-all placeholder:text-gray-400" placeholder="+967 xxx xxx xxx" dir="ltr">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-700"><?php echo __('subject'); ?> *</label>
                                <input type="text" name="subject" class="w-full p-3 rounded-lg border border-gray-300 bg-white focus:outline-none focus:border-[#1F3A5F] focus:ring-2 focus:ring-[#1F3A5F]/20 transition-all placeholder:text-gray-400" placeholder="<?php echo __('contact_subject_placeholder'); ?>" required>
                            </div>
                        </div>
                        
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700"><?php echo __('message'); ?> *</label>
                            <textarea name="message" class="w-full p-3 rounded-lg border border-gray-300 bg-white focus:outline-none focus:border-[#1F3A5F] focus:ring-2 focus:ring-[#1F3A5F]/20 transition-all min-h-[150px] placeholder:text-gray-400" placeholder="<?php echo __('contact_message_placeholder'); ?>" required></textarea>
                        </div>
                        
                        <button type="submit" class="w-full bg-[#1F3A5F] text-white py-3 rounded-lg font-bold hover:bg-[#2C4F7C] transition-colors flex items-center justify-center gap-2 shadow-md">
                            <i data-lucide="send" size="18"></i>
                            <?php echo __('send_btn'); ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- الجانب الأيمن (المعلومات) -->
            <div class="space-y-6">
                <!-- لماذا تتواصل معنا -->
                <div class="why-us-box">
                    <h2 class="text-2xl font-bold mb-4 text-[#1F3A5F]"><?php echo __('why_contact_us'); ?></h2>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        <?php echo __('why_contact_us_desc'); ?>
                    </p>
                    
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-blue-50 text-[#1F3A5F] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" size="14"></i>
                            </div>
                            <span class="text-gray-700"><?php echo __('consultation_free'); ?></span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-blue-50 text-[#1F3A5F] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" size="14"></i>
                            </div>
                            <span class="text-gray-700"><?php echo __('custom_quotes'); ?></span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-blue-50 text-[#1F3A5F] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" size="14"></i>
                            </div>
                            <span class="text-gray-700"><?php echo __('fast_support'); ?></span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-blue-50 text-[#1F3A5F] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" size="14"></i>
                            </div>
                            <span class="text-gray-700"><?php echo __('satisfied_followup'); ?></span>
                        </li>
                    </ul>
                </div>

                <!-- مشروع عاجل -->
                <div class="urgent-box">
                    <h3 class="font-bold text-xl mb-3"><?php echo __('urgent_project_title'); ?></h3>
                    <p class="opacity-90 text-sm mb-6"><?php echo __('urgent_project_desc'); ?></p>
                    
                    <a href="tel:+967775459135" class="bg-white text-[#1F3A5F] px-6 py-3 rounded-full font-bold hover:bg-gray-100 transition-colors inline-flex items-center gap-3 shadow-lg" dir="ltr">
                        <i data-lucide="phone" size="18"></i>
                        <span>+967 775 459 135</span>
                    </a>
                    
                    <div class="mt-8 pt-6 border-t border-white/20">
                        <p class="text-sm mb-3 text-center"><?php echo __('follow_us_on'); ?></p>
                        <div class="social-icons justify-center">
                            <a href="#" class="social-icon">
                                <i data-lucide="facebook" size="18"></i>
                            </a>
                            <a href="#" class="social-icon">
                                <i data-lucide="twitter" size="18"></i>
                            </a>
                            <a href="#" class="social-icon">
                                <i data-lucide="instagram" size="18"></i>
                            </a>
                            <a href="#" class="social-icon">
                                <i data-lucide="linkedin" size="18"></i>
                            </a>
                        </div>
                        <p class="text-xs mt-4 opacity-80 text-center"><?php echo __('stay_updated'); ?></p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <?php include '../includes/footer.php'; ?>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>