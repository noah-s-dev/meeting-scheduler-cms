<?php
/**
 * 404 Error Page
 * Meeting Scheduler CMS
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php?page=dashboard">
                <i class="fas fa-calendar-alt me-2"></i><?php echo APP_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <?php if (isLoggedIn()): ?>
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=dashboard">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=meetings">
                            <i class="fas fa-calendar-check me-1"></i>Meetings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=add_meeting">
                            <i class="fas fa-plus me-1"></i>Add Meeting
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=calendar">
                            <i class="fas fa-calendar me-1"></i>Calendar
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['full_name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?page=profile">
                                <i class="fas fa-user-edit me-2"></i>Profile
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="index.php?page=logout">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
                <?php else: ?>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=login">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=register">
                            <i class="fas fa-user-plus me-1"></i>Register
                        </a>
                    </li>
                </ul>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="text-center mt-5">
                    <!-- 404 Icon -->
                    <div class="mb-4">
                        <i class="fas fa-exclamation-triangle fa-5x text-warning"></i>
                    </div>
                    
                    <!-- 404 Title -->
                    <h1 class="display-1 fw-bold text-primary">404</h1>
                    <h2 class="mb-4">Page Not Found</h2>
                    
                    <!-- Error Message -->
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <p class="lead mb-3">
                                Oops! The page you're looking for doesn't exist or has been moved.
                            </p>
                            <p class="text-muted mb-4">
                                This might have happened because:
                            </p>
                            <ul class="list-unstyled text-muted mb-4">
                                <li><i class="fas fa-check-circle text-info me-2"></i>The URL was typed incorrectly</li>
                                <li><i class="fas fa-check-circle text-info me-2"></i>The page has been moved or deleted</li>
                                <li><i class="fas fa-check-circle text-info me-2"></i>You don't have permission to access this page</li>
                                <li><i class="fas fa-check-circle text-info me-2"></i>The link you followed is outdated</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                        <?php if (isLoggedIn()): ?>
                            <a href="index.php?page=dashboard" class="btn btn-primary btn-lg">
                                <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                            </a>
                            <a href="index.php?page=meetings" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-calendar-check me-2"></i>View Meetings
                            </a>
                        <?php else: ?>
                            <a href="index.php?page=login" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </a>
                            <a href="index.php?page=register" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Register
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Additional Help -->
                    <div class="mt-5">
                        <p class="text-muted">
                            Need help? Here are some useful links:
                        </p>
                        <div class="row">
                            <?php if (isLoggedIn()): ?>
                                <div class="col-md-4 mb-3">
                                    <a href="index.php?page=add_meeting" class="text-decoration-none">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-plus fa-2x text-success mb-2"></i>
                                                <h6 class="card-title">Schedule Meeting</h6>
                                                <small class="text-muted">Create a new meeting</small>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <a href="index.php?page=calendar" class="text-decoration-none">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-calendar fa-2x text-info mb-2"></i>
                                                <h6 class="card-title">Calendar View</h6>
                                                <small class="text-muted">View your schedule</small>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <a href="index.php?page=profile" class="text-decoration-none">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-user-edit fa-2x text-warning mb-2"></i>
                                                <h6 class="card-title">Profile Settings</h6>
                                                <small class="text-muted">Manage your account</small>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="col-md-6 mb-3">
                                    <a href="index.php?page=login" class="text-decoration-none">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-sign-in-alt fa-2x text-primary mb-2"></i>
                                                <h6 class="card-title">Sign In</h6>
                                                <small class="text-muted">Access your account</small>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <a href="index.php?page=register" class="text-decoration-none">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-user-plus fa-2x text-success mb-2"></i>
                                                <h6 class="card-title">Create Account</h6>
                                                <small class="text-muted">Join us today</small>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-5 py-4 bg-dark text-light">
        <div class="container text-center">
            <p class="mb-0">
                &copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. 
                <span class="text-muted">Version <?php echo APP_VERSION; ?></span>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add fade-in animation
        document.addEventListener('DOMContentLoaded', function() {
            document.body.classList.add('fade-in');
        });
        
        // Go back button functionality
        function goBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = 'index.php?page=dashboard';
            }
        }
    </script>
</body>
</html>

