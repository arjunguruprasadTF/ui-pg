<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($title); ?></title>
</head>
<body>
    <h1><?php echo htmlspecialchars($title); ?></h1>
    
    <?php if ($user): ?>
        <div>
            <p>Name: <?php echo htmlspecialchars($user['first_name'].' '.$user['last_name']); ?></p>
            <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
        </div>
    <?php else: ?>
        <p>User not found.</p>
    <?php endif; ?>
    
    <a href="/user">Back to User List</a>
</body>
</html>