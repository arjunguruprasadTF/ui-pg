<!-- File: app/views/user/profile.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <!-- Include Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header text-center bg-primary text-white">
                        <h4><?php echo htmlspecialchars($title); ?></h4>
                    </div>
                    <div class="card-body">
                        <?php if ($user): ?>
                            <div class="mb-3">
                                <strong>Name:</strong> <?php echo htmlspecialchars($user['name'] ?? ''); ?>
                            </div>
                            <div class="mb-3">
                                <strong>Email:</strong> <?php echo htmlspecialchars($user['email'] ?? ''); ?>
                            </div>
                            <div class="mb-3">
                                <strong>Created:</strong> <?php echo htmlspecialchars($user['created_at'] ?? ''); ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                User not found. The requested user may not exist or you may not have permission to view this profile.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Include Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>