<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $lang_data['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo __('about'); ?> - <?php echo $current_lang == 'ar' ? 'متجري' : 'MyStore'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .value-card { background: hsl(var(--card)); border: 1px solid hsl(var(--border)); padding: 2rem; border-radius: 1rem; text-align: center; transition: 0.3s; }
        .value-card:hover { transform: translateY(-5px); border-color: hsl(var(--primary)); box-shadow: var(--shadow-lg); }
        .value-icon { width: 60px; height: 60px; margin: 0 auto 1.5rem; background: hsla(var(--primary), 0.1); color: hsl(var(--primary)); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    </style>
</head>
<body>
    <?php include '../includes/nav.php'; ?>

    <!-- Hero -->
    <div style="background: hsl(var(--muted)); padding: 6rem 0; text-align: center; margin-bottom: 4rem;">
        <div class="container">
            <h1 class="text-5xl font-extrabold mb-6">
                <?php echo __('about_hero_title'); ?>
            </h1>
            <h2 class="text-2xl font-bold mb-6 text-primary">
                <?php echo __('about_hero_subtitle'); ?>
            </h2>
            <p class="text-xl text-muted-foreground max-w-3xl mx-auto leading-relaxed">
                <?php echo __('about_hero_desc'); ?>
            </p>
        </div>
    </div>

    <div class="container">
        
        <!-- Stats -->
        <div class="grid gap-6 mb-20" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="text-center">
                <div class="text-4xl font-extrabold text-primary mb-2">+150</div>
                <div class="text-muted-foreground"><?php echo __('stats_projects'); ?></div>
            </div>
             <div class="text-center">
                <div class="text-4xl font-extrabold text-secondary mb-2">+50</div>
                <div class="text-muted-foreground"><?php echo __('stats_customers'); ?></div>
            </div>
             <div class="text-center">
                <div class="text-4xl font-extrabold text-primary mb-2">5</div>
                <div class="text-muted-foreground"><?php echo __('stats_experience'); ?></div>
            </div>
             <div class="text-center">
                <div class="text-4xl font-extrabold text-secondary mb-2">24/7</div>
                <div class="text-muted-foreground"><?php echo __('stats_support'); ?></div>
            </div>
        </div>

        <!-- Values -->
        <div class="mb-20">
            <h2 class="text-3xl font-bold text-center mb-12"><?php echo __('why_choose_us'); ?></h2>
            <div class="grid gap-8" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
                <div class="value-card">
                    <div class="value-icon"><i data-lucide="code"></i></div>
                    <h3 class="font-bold text-xl mb-3"><?php echo __('value_1_title'); ?></h3>
                    <p class="text-muted-foreground">
                        <?php echo __('value_1_desc'); ?>
                    </p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i data-lucide="shield-check"></i></div>
                    <h3 class="font-bold text-xl mb-3"><?php echo __('value_2_title'); ?></h3>
                    <p class="text-muted-foreground">
                        <?php echo __('value_2_desc'); ?>
                    </p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i data-lucide="zap"></i></div>
                    <h3 class="font-bold text-xl mb-3"><?php echo __('value_3_title'); ?></h3>
                    <p class="text-muted-foreground">
                        <?php echo __('value_3_desc'); ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Team -->
        <div class="bg-muted rounded-2xl p-12 text-center mb-12">
            <h2 class="text-3xl font-bold mb-6"><?php echo __('have_project_idea'); ?></h2>
            <p class="text-muted-foreground max-w-2xl mx-auto mb-8">
                <?php echo __('turn_idea_reality'); ?>
            </p>
            <a href="contact.php" class="btn btn-primary px-8"><?php echo __('start_now'); ?></a>
        </div>

    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
