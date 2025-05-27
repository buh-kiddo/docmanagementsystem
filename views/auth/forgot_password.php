<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Document Management System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/Document_Management_System/assets/css/style.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="form-auth">
            <div class="text-center mb-4">
                <h1 class="h3 mb-3 fw-normal">Reset Password</h1>
                <p>Enter your email address to receive password reset instructions</p>
            </div>
            
            <?php if (!empty($flash)): ?>
                <?php foreach ($flash as $type => $message): ?>
                    <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show" role="alert">
                        <?= $message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="/Document_Management_System/forgot_password.php" method="post">
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required autofocus>
                            <label for="email">Email address</label>
                        </div>
                        
                        <button class="w-100 btn btn-lg btn-primary" type="submit">Reset Password</button>
                    </form>
                </div>
            </div>
            
            <div class="mt-3 text-center">
                <p>
                    <a href="/Document_Management_System/login.php">Back to Login</a>
                </p>
                <p class="mt-3 text-muted">
                    &copy; <?= date('Y') ?> Document Management System
                </p>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
