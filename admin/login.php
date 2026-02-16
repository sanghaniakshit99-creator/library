<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

session_start();

if (isset($_SESSION['admin_id'])) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = 'Please enter username and password';
    } else {
        $stmt = $pdo->prepare("SELECT id, password FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            setcookie('lms_session_active', '1', time() + (86400 * 30), "/"); // 30 days
            redirect('dashboard.php');
        } else {
            $error = 'Invalid username or password';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Royal Library</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --royal-blue: #1e3a8a;
            --deep-slate: #0f172a;
            --accent-gold: #f59e0b;
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(255, 255, 255, 0.3);
        }

        body {
            background: #f8fafc !important;
            font-family: 'Inter', sans-serif;
            height: 100vh;
            overflow: hidden;
            margin: 0;
        }

        .login-wrapper {
            display: flex;
            height: 100vh;
            width: 100%;
        }

        .login-visual {
            flex: 1.3;
            position: relative;
            overflow: hidden;
            display: none;
        }

        @media (min-width: 992px) {
            .login-visual { display: block; }
        }

        .login-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center center;
            filter: brightness(0.8) contrast(1.1);
        }

        .visual-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.7) 0%, rgba(30, 58, 138, 0.4) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 5rem;
            color: white;
            z-index: 5;
        }

        .visual-overlay h1 {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: 3.5rem;
            letter-spacing: -0.02em;
            text-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            margin-bottom: 1.5rem;
        }

        .visual-overlay h1 span {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            filter: drop-shadow(0 4px 10px rgba(245, 158, 11, 0.4));
        }

        .visual-overlay p {
            font-size: 1.25rem;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.9);
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
            max-width: 550px;
            line-height: 1.6;
            border-left: 4px solid var(--accent-gold);
            padding-left: 2rem;
        }

        .login-form-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            padding: 4rem;
            position: relative;
            z-index: 10;
            box-shadow: -20px 0 60px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 991px) {
            .login-form-side {
                padding: 2rem;
                background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            }
            .login-glass-card {
                background: rgba(255, 255, 255, 0.8) !important;
                backdrop-filter: blur(12px);
                padding: 3rem;
                border-radius: 2rem;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }
        }

        .login-form-container {
            width: 100%;
            max-width: 420px;
            animation: fadeInUp 0.8s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-logo-premium {
            width: 4.5rem;
            height: 4.5rem;
            background: var(--deep-slate);
            color: var(--accent-gold);
            border-radius: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 15px 30px -5px rgba(15, 23, 42, 0.3);
        }

        .login-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--deep-slate);
            letter-spacing: -0.02em;
            margin-bottom: 0.5rem;
        }

        .login-subtitle {
            color: #64748b;
            margin-bottom: 3rem;
            font-weight: 500;
            font-size: 1.1rem;
        }

        .form-label-premium {
            font-size: 0.8rem;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.6rem;
        }

        .input-premium {
            background: #f1f5f9;
            border: 2px solid transparent;
            border-radius: 1rem;
            padding: 1rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            color: var(--deep-slate);
        }

        .input-premium:focus {
            background: white;
            border-color: var(--deep-slate);
            box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.1);
            outline: none;
        }

        .btn-auth-premium {
            background: var(--deep-slate);
            color: white;
            border: none;
            padding: 1.1rem;
            border-radius: 1.25rem;
            font-weight: 800;
            font-size: 1rem;
            width: 100%;
            margin-top: 2rem;
            transition: all 0.3s ease;
            box-shadow: 0 15px 30px -5px rgba(15, 23, 42, 0.4);
            letter-spacing: 0.05em;
        }

        .btn-auth-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px -5px rgba(15, 23, 42, 0.5);
            background: #1e293b;
            color: var(--accent-gold);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            margin-top: 3rem;
            color: #64748b;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            color: var(--deep-slate);
            transform: translateX(-5px);
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <!-- Left: Branding Side -->
    <div class="login-visual">
        <img src="../assets/img/admin_hero.png" alt="Admin Archives">
        <div class="visual-overlay">
            <h1>Command <br><span>Central</span></h1>
            <p>Oversee the grand repositories of knowledge. <br>Manage the legacy, ensure the future of wisdom.</p>
        </div>
    </div>

    <!-- Right: Form Side -->
    <div class="login-form-side">
        <div class="login-glass-card login-form-container">
            <div class="auth-logo-premium">
                <i class="fas fa-user-shield"></i>
            </div>
            
            <h3 class="login-title">Admin Login</h3>
            <p class="login-subtitle">Secure access for overseers only</p>

            <?php if ($error): ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-4 py-3 mb-4">
                    <i class="fas fa-shield-alt me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4">
                    <label class="form-label-premium">Administrative ID</label>
                    <input type="text" name="username" class="form-control input-premium" placeholder="Enter username" required>
                </div>
                <div class="mb-4">
                    <label class="form-label-premium">Access Code</label>
                    <input type="password" name="password" class="form-control input-premium" placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn-auth-premium">
                    AUTHORIZE ENTRY
                </button>
            </form>
            
            <div class="text-center">
                <a href="../index.php" class="back-link">
                    <i class="fas fa-chevron-left me-2"></i> RETURN TO MAIN LANDING
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
