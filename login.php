<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

session_start();

if (isset($_SESSION['user_id'])) {
    redirect('user_dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = clean_input($_email = $_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please enter email and password';
    } else {
        $stmt = $pdo->prepare("SELECT id, full_name, password, status FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] == 'blocked') {
                $error = 'Your account has been blocked. Please contact admin.';
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                setcookie('lms_session_active', '1', time() + (86400 * 30), "/"); // 30 days
                redirect('user_dashboard.php');
            }
        } else {
            $error = 'Invalid email or password';
        }
    }
}
include 'includes/header.php';
?>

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
    }

    .login-wrapper {
        display: flex;
        height: 100vh;
        width: 100%;
    }

    /* Left Side: Visual Branding */
    .login-visual {
        flex: 1.2;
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
        filter: brightness(0.85) contrast(1.1);
    }

    .visual-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(30, 58, 138, 0.4) 0%, rgba(15, 23, 42, 0.6) 100%);
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 5rem;
        color: white;
        z-index: 5;
    }

    .visual-overlay h1 {
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        letter-spacing: -0.01em;
        text-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
        margin-bottom: 1.5rem;
        color: #ffffff;
        font-size: 3.5rem;
        line-height: 1.1;
    }

    .visual-overlay h1 span {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
        filter: drop-shadow(0 4px 10px rgba(245, 158, 11, 0.4));
    }

    .visual-overlay p {
        font-weight: 500;
        color: rgba(255, 255, 255, 0.95);
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
        max-width: 500px;
        line-height: 1.6;
        border-left: 3px solid var(--accent-gold);
        padding-left: 1.5rem;
        font-size: 1.25rem;
    }

    /* Right Side: Form */
    .login-form-side {
        flex: 1.5;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        padding: 3rem;
        position: relative;
        z-index: 10;
        box-shadow: -20px 0 60px rgba(0, 0, 0, 0.05);
        overflow-y: auto;
    }

    @media (max-width: 991px) {
        .login-form-side {
            padding: 2rem;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        }
    }

    .login-container {
        width: 100%;
        max-width: 450px;
        animation: fadeInUp 0.8s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .auth-logo-premium {
        width: 4.5rem;
        height: 4.5rem;
        background: var(--royal-blue);
        color: var(--accent-gold);
        border-radius: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 2.5rem;
        box-shadow: 0 15px 30px -5px rgba(30, 58, 138, 0.3);
    }

    .login-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--royal-blue);
        letter-spacing: -0.02em;
        margin-bottom: 0.5rem;
    }

    .login-subtitle {
        color: #64748b;
        margin-bottom: 2.5rem;
        font-weight: 500;
        font-size: 1.1rem;
    }

    .form-label-premium {
        font-size: 0.75rem;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 0.6rem;
        display: block;
    }

    .input-premium {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 1rem;
        padding: 1rem 1.25rem;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 1rem;
        width: 100%;
    }

    .input-premium:focus {
        background: white;
        border-color: var(--royal-blue);
        box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.1);
        outline: none;
    }

    .btn-login-premium {
        background: linear-gradient(135deg, var(--royal-blue) 0%, #1e40af 100%);
        color: white;
        border: none;
        padding: 1.1rem;
        border-radius: 1.25rem;
        font-weight: 800;
        font-size: 1.1rem;
        width: 100%;
        margin-top: 1.5rem;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 25px -5px rgba(30, 58, 138, 0.3);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .btn-login-premium:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 35px -5px rgba(30, 58, 138, 0.4);
        background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 100%);
    }

    .auth-footer {
        margin-top: 2.5rem;
        text-align: center;
        padding-top: 1.5rem;
        border-top: 1px solid #f1f5f9;
        color: #64748b;
        font-weight: 500;
    }

    .auth-footer a {
        color: var(--royal-blue);
        font-weight: 700;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .auth-footer a:hover {
        color: var(--accent-gold);
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #94a3b8;
        font-weight: 700;
        font-size: 0.8rem;
        text-decoration: none;
        margin-top: 2rem;
        transition: color 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .back-link:hover {
        color: var(--deep-slate);
    }
</style>

<div class="login-wrapper">
    <!-- Left: Branding side -->
    <div class="login-visual">
        <img src="assets/img/login_hero.png" alt="Royal Library Interior">
        <div class="visual-overlay">
            <h1 class="display-4 fw-bold mb-3">Continue Your <br><span>Legacy of Reading</span></h1>
            <p class="lead opacity-90 mb-0">Return to your private sanctuary of knowledge and resume your intellectual journey.</p>
        </div>
    </div>

    <!-- Right: Form side -->
    <div class="login-form-side">
        <div class="login-container">
            <div class="auth-logo-premium">
                <i class="fas fa-book-reader"></i>
            </div>
            <h3 class="login-title">Login In</h3>
            <p class="login-subtitle">Sign in to your account to continue</p>

            <?php if ($error): ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-4 py-3 mb-4 animate-fade-in">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4">
                    <label class="form-label-premium">Email Address</label>
                    <input type="email" name="email" class="input-premium" placeholder="name@example.com" required>
                </div>
                <div class="mb-4">
                    <label class="form-label-premium">Secret Key (Password)</label>
                    <input type="password" name="password" class="input-premium" placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn-login-premium">
                    LOG IN
                </button>

                <div class="auth-footer">
                    <p class="mb-0">New to the sanctuary? <a href="register.php">Initialize Membership</a></p>
                </div>

                <div class="text-center">
                    <a href="index.php" class="back-link">
                        <i class="fas fa-arrow-left"></i> BACK TO LANDING
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
