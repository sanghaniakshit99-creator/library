<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = clean_input($_POST['full_name']);
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = clean_input($_POST['phone']);
    $address = clean_input($_POST['address']);

    // Validation
    if (empty($full_name) || empty($email) || empty($password) || empty($phone)) {
        $error = 'Please fill all required fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = 'Email already exists';
        } else {
            // Hash password and insert
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$full_name, $email, $hashed_password, $phone, $address])) {
                $success = 'Registration successful! You can now login.';
            } else {
                $error = 'Something went wrong. Please try again.';
            }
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

    .register-wrapper {
        display: flex;
        height: 100vh;
        width: 100%;
    }

    .register-visual {
        flex: 1.2;
        position: relative;
        overflow: hidden;
        display: none;
    }

    @media (min-width: 992px) {
        .register-visual { display: block; }
    }

    .register-visual img {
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
        font-weight: 800;
        letter-spacing: -0.03em;
        text-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
        margin-bottom: 1.5rem;
        color: #ffffff;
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
    }

    .register-form-side {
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
        .register-form-side {
            padding: 2rem;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        }
    }

    .register-container {
        width: 100%;
        max-width: 600px;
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

    .reg-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--royal-blue);
        letter-spacing: -0.02em;
        margin-bottom: 0.5rem;
    }

    .reg-subtitle {
        color: #64748b;
        margin-bottom: 2rem;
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
        border: 2px solid transparent;
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .input-premium:focus {
        background: white;
        border-color: var(--royal-blue);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        outline: none;
    }

    .btn-reg-premium {
        background: linear-gradient(135deg, var(--royal-blue) 0%, #1e40af 100%);
        color: white;
        border: none;
        padding: 0.9rem;
        border-radius: 1rem;
        font-weight: 700;
        font-size: 1rem;
        width: 100%;
        margin-top: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.3);
    }

    .btn-reg-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 30px -5px rgba(30, 58, 138, 0.4);
        background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 100%);
        color: white;
    }
</style>

<div class="register-wrapper">
    <!-- Left: Branding -->
    <div class="register-visual">
        <img src="assets/img/register_hero.png" alt="Royal Library Interior">
        <div class="visual-overlay">
            <h1 class="display-4 fw-bold mb-3">Begin Your <br><span>Legacy of Reading</span></h1>
            <p class="lead opacity-90 mb-0">Establish your presence in our grand archives and unlock a world of knowledge.</p>
        </div>
    </div>

    <!-- Right: Form -->
    <div class="register-form-side">
        <div class="register-container">
            <div class="auth-logo-premium">
                <i class="fas fa-book-reader"></i>
            </div>
            <h3 class="reg-title">User Registration</h3>
            <p class="reg-subtitle">Enter your details to join the sanctuary</p>

            <?php if ($error): ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2 mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success border-0 shadow-sm rounded-3 py-2 mb-4">
                    <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?> <a href="login.php" class="alert-link">Sign In</a>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label-premium">Full Name</label>
                        <input type="text" name="full_name" class="form-control input-premium" placeholder="John Doe" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-premium">Secure Email</label>
                        <input type="email" name="email" class="form-control input-premium" placeholder="john@example.com" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-premium">Phone Reference</label>
                        <input type="text" name="phone" class="form-control input-premium" placeholder="+91 00000 00000" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-premium">Origin (Address)</label>
                        <input type="text" name="address" class="form-control input-premium" placeholder="City, State">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-premium">Secret Key (Password)</label>
                        <input type="password" name="password" class="form-control input-premium" placeholder="••••••••" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-premium">Confirm Secret Key</label>
                        <input type="password" name="confirm_password" class="form-control input-premium" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-reg-premium">
                    REGISTER
                </button>

                <div class="mt-4 text-center">
                    <p class="text-muted small fw-medium">Already recognized? <a href="login.php" class="text-primary fw-bold text-decoration-none">Return to Portal</a></p>
                </div>
            </form>
            
            <div class="mt-4 pt-4 border-top text-center">
                <a href="index.php" class="text-muted small text-decoration-none fw-bold">
                    <i class="fas fa-chevron-left me-1"></i> BACK TO LANDING
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
