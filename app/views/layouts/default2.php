<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
        $basePath = defined('BASE_PATH') ? BASE_PATH : '';
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    
    <!-- Core CSS -->
    <link rel="stylesheet" href="/assets/css/main.css">
    
    <!-- Page-specific CSS -->
    <?php 
    $currentController = strtolower(str_replace('Controller', '', (new \ReflectionClass($this))->getShortName()));
    $pageCss = "/assets/css/{$currentController}.css";
    if (file_exists(dirname(__DIR__, 3) . '/public' . $pageCss)): 
    ?>
        <link rel="stylesheet" href="<?php echo $pageCss; ?>">
    <?php endif; ?>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="/">Home</a></li>
                <li><a href="/user">Users</a></li>
                <li><a href="/post">Posts</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <?php echo $content; ?>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> My Application. All rights reserved.</p>
    </footer>

    <!-- Core JavaScript -->
    <script src="/assets/js/main.js"></script>
    
    <!-- Page-specific JavaScript -->
    <?php 
    $pageJs = "/assets/js/{$currentController}.js";
    if (file_exists(dirname(__DIR__, 3) . '/public' . $pageJs)): 
    ?>
        <script src="<?php echo $pageJs; ?>"></script>
    <?php endif; ?>
</body>
</html>