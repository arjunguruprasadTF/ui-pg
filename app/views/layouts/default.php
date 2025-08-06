<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
        $basePath = defined('BASE_PATH') ? BASE_PATH : '';
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="base-path" content="<?php echo $basePath; ?>">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    
    <!-- Core CSS -->
    <link rel="stylesheet" href="<?php echo $basePath; ?>/public/assets/css/main.css">
    
    <!-- Page-specific CSS -->
    <?php 
    $currentController = strtolower(str_replace('Controller', '', (new \ReflectionClass($this))->getShortName()));
    $pageCss = "/assets/css/{$currentController}.css";
    
    $cssFilePath = str_replace('/', DIRECTORY_SEPARATOR, dirname(__DIR__, 3) . '/public' . $pageCss);
    if (file_exists($cssFilePath)): 
    ?>
        <link rel="stylesheet" href="<?php echo $basePath . '/public' . $pageCss . "?version=" . time(); ?>">
    <?php endif; ?>

    <!-- Add Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="header-container">
            <div class="logo-container">
                <a href="<?php echo $basePath; ?>/" class="logo-link">
                    <span class="portal-name">DocProAI API</span>
                    <span class="portal-type">Portal</span>
                </a>
            </div>
            <nav class="main-nav">
                <div class="nav-right">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <ul class="main-menu">
                            <li><a href="<?php echo $basePath; ?>/"><i class="fas fa-users"></i> Clients</a></li>
                            <li><a href="<?php echo $basePath; ?>/prompt"><i class="fas fa-comment-alt"></i> Prompts</a></li>
                            <li><a href="<?php echo $basePath; ?>/home/requests"><i class="fas fa-history"></i> Request Logs</a></li>
                        </ul>
                        <ul class="profile-nav">
                            <li><a href="<?php echo $basePath; ?>/user/profile"><i class="fas fa-user"></i> Profile</a></li>
                            <li><a href="<?php echo $basePath; ?>/auth/signout"><i class="fas fa-sign-out-alt"></i> Sign Out</a></li>
                        </ul>
                    <?php else: ?>
                        <ul class="profile-nav">
                            <li><a href="<?php echo $basePath; ?>/auth/signin"><i class="fas fa-sign-in-alt"></i> Sign In</a></li>
                        </ul>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <?php echo $content; ?>
        </div>
    </main>

    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> ThoughtFocus. DocProAI API Portal. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Core JavaScript -->
    <script src="<?php echo $basePath; ?>/public/assets/js/main.js"></script>
    
    <!-- Page-specific JavaScript -->
    <?php 
    $pageJs = "/public/assets/js/{$currentController}.js";
    if (file_exists(dirname(__DIR__, 3) . $pageJs)): 
    ?>
        <script src="<?php echo $basePath . $pageJs . "?version=" . time(); ?>"></script>
    <?php endif; ?>
</body>
</html>
