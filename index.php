<?php include 'includes/header.php'; ?>

<style>
    :root {
        --royal-blue: #1e3a8a;
        --deep-slate: #0f172a;
        --accent-gold: #f59e0b;
        --glass-bg: rgba(255, 255, 255, 0.7);
        --glass-border: rgba(255, 255, 255, 0.3);
    }

    body {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%) !important;
        font-family: 'Inter', sans-serif;
    }

    /* Hero Section */
    .hero-section {
        position: relative;
        padding: 8rem 0;
        overflow: hidden;
        background: radial-gradient(circle at top right, rgba(37, 99, 235, 0.08), transparent 40%),
                    radial-gradient(circle at bottom left, rgba(245, 158, 11, 0.05), transparent 40%);
    }

    .hero-content {
        position: relative;
        z-index: 10;
        animation: fadeInUp 1s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .hero-title {
        font-size: 4.5rem;
        font-weight: 900;
        letter-spacing: -0.04em;
        line-height: 1;
        background: linear-gradient(135deg, var(--deep-slate) 0%, var(--royal-blue) 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        margin-bottom: 2rem;
    }

    .hero-subtitle {
        font-size: 1.25rem;
        color: #64748b;
        line-height: 1.6;
        margin-bottom: 3rem;
        max-width: 600px;
    }

    .hero-img {
        width: 100%;
        max-height: 80vh;
        object-fit: contain;
        border-radius: 2rem;
        box-shadow: 0 40px 80px -15px rgba(0, 0, 0, 0.2);
        transition: all 0.5s ease;
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }

    .hero-img:hover {
        transform: scale(1.02);
    }

    /* Glass Cards */
    .glass-feature-card {
        background: var(--glass-bg);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid var(--glass-border);
        border-radius: 2rem;
        padding: 3rem;
        height: 100%;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        text-align: center;
    }

    .glass-feature-card:hover {
        transform: translateY(-15px);
        background: rgba(255, 255, 255, 0.9);
        box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.1);
    }

    .feature-icon-box {
        width: 4.5rem;
        height: 4.5rem;
        background: linear-gradient(135deg, var(--royal-blue) 0%, #3b82f6 100%);
        color: white;
        border-radius: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin: 0 auto 2rem;
        box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.3);
    }

    /* Stats Section */
    .premium-stat-card {
        text-align: center;
        padding: 2.5rem;
        background: rgba(255, 255, 255, 0.4);
        border-radius: 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        color: var(--royal-blue);
        margin-bottom: 0.5rem;
    }

    .stat-text {
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        font-size: 0.8rem;
    }

    /* Animations */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .btn-premium {
        padding: 1rem 2.5rem;
        border-radius: 1.25rem;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .btn-premium-primary {
        background: linear-gradient(135deg, var(--royal-blue) 0%, #1e40af 100%);
        color: white;
        border: none;
        box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.3);
    }

    .btn-premium-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 30px -5px rgba(30, 58, 138, 0.4);
        color: white;
    }
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <h1 class="hero-title">Elevate Your <br>Reading World</h1>
                <p class="hero-subtitle lead text-muted">A sophisticated management platform for contemporary libraries. Experience seamless access to a vast sanctuary of knowledge.</p>
                
                <div class="d-flex gap-3 mb-5">
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="register.php" class="btn btn-premium btn-premium-primary">JOIN THE CIRCLE</a>
                        <a href="login.php" class="btn btn-premium btn-outline-primary shadow-sm">SIGN IN</a>
                    <?php else: ?>
                        <a href="books.php" class="btn btn-premium btn-premium-primary">EXPLORE LIBRARY</a>
                        <a href="user_dashboard.php" class="btn btn-premium btn-outline-primary shadow-sm">MY PORTAL</a>
                    <?php endif; ?>
                </div>

                <div class="d-flex gap-5 pt-4 border-top">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success bg-opacity-10 text-success p-2 rounded-circle">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <span class="small fw-bold text-dark">SECURE ACCESS</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle">
                            <i class="fas fa-infinity"></i>
                        </div>
                        <span class="small fw-bold text-dark">UNLIMITED ASSETS</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="assets/img/hero.png" 
                     alt="Royal Library" 
                     class="hero-img">
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-5">
    <div class="container py-5">
        <div class="text-center mb-5">
            <span class="text-primary fw-bold text-uppercase tracking-widest small">Our Essentials</span>
            <h2 class="display-5 fw-bold text-dark mt-2">The Library of Tomorrow</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="glass-feature-card">
                    <div class="feature-icon-box">
                        <i class="fas fa-compass"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Discovery Engine</h4>
                    <p class="text-muted">Navigate through our vast collection with intelligent semantic search and curated recommendations.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-feature-card">
                    <div class="feature-icon-box">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Instant Portals</h4>
                    <p class="text-muted">Real-time availability tracking and one-click reservations to secure your favorite titles instantly.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-feature-card">
                    <div class="feature-icon-box">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Insight Portal</h4>
                    <p class="text-muted">Monitor your reading progression, active borrows, and personalized history with a sleek dashboard.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="premium-stat-card">
                    <div class="stat-number">5k+</div>
                    <div class="stat-text">Volumes</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="premium-stat-card">
                    <div class="stat-number">1k+</div>
                    <div class="stat-text">Active Minds</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="premium-stat-card">
                    <div class="stat-number">24/7</div>
                    <div class="stat-text">Intelligence</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="premium-stat-card">
                    <div class="stat-number">4.9</div>
                    <div class="stat-text">Excellence</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 text-center my-5">
    <div class="container glass-card py-5">
        <h2 class="display-4 fw-bold mb-4">Embrace the Wisdom</h2>
        <p class="text-muted fs-5 mb-5 max-w-xl mx-auto">Join our prestigious community of readers and gain access to an unparalleled sanctuary of knowledge.</p>
        <a href="register.php" class="btn btn-premium btn-premium-primary btn-lg px-5 text-uppercase">Become a Member</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
