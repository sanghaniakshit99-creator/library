<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Define base URL if project is in a subdirectory, adjust if needed
$base_url = "http://localhost/akshit/"; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Prevent Back-Forward Cache (bfcache) Issues & unauthorized back-navigation -->
    <script>
        (function() {
            // Function to get cookie value
            function getCookie(name) {
                let nameEQ = name + "=";
                let ca = document.cookie.split(';');
                for(let i=0;i < ca.length;i++) {
                    let c = ca[i];
                    while (c.charAt(0)==' ') c = c.substring(1,c.length);
                    if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
                }
                return null;
            }

            // Check if page is protected
            const path = window.location.pathname;
            const isProtected = !(path.endsWith('login.php') || path.endsWith('register.php') || path.endsWith('index.php') || path === '/' || path === '/akshit/');
            
            if (isProtected) {
                if (!getCookie('lms_session_active')) {
                    window.location.replace('<?php echo $base_url; ?>login.php');
                }
            }
            
            window.addEventListener('pageshow', function(event) {
                if (event.persisted || (performance.navigation.type === 2)) {
                    window.location.reload();
                }
            });
        })();
    </script>
    
    <!-- Meta tags for extra cache control redundancy -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?php echo $base_url; ?>index.php"><i class="fas fa-book-reader"></i> LMS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>user_dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>books.php">Books</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>logout.php">Logout</a></li>
                <?php elseif (isset($_SESSION['admin_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>admin/dashboard.php">Admin Panel</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>register.php">Register</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>admin/login.php">Admin</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<?php 
$current_page = basename($_SERVER['PHP_SELF']);
if ($current_page == 'index.php' || $current_page == 'login.php' || $current_page == 'register.php'): 
?>
    <div class="flex-grow-1">
<?php else: ?>
    <div class="container my-4 flex-grow-1">
<?php endif; ?>
    <!-- Main Content Starts -->
