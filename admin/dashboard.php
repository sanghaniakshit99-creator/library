<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
session_start();
check_admin();

// Get Stats
$books_count = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$issued_count = $pdo->query("SELECT COUNT(*) FROM issued_books WHERE return_status = 'issued'")->fetchColumn();
$returned_count = $pdo->query("SELECT COUNT(*) FROM issued_books WHERE return_status = 'returned'")->fetchColumn();

include '../includes/header.php';
?>

<style>
    :root {
        --royal-blue: #1e3a8a;
        --deep-slate: #0f172a;
        --accent-gold: #f59e0b;
        --emerald-admin: #059669;
        --glass-bg: rgba(255, 255, 255, 0.75);
        --glass-border: rgba(255, 255, 255, 0.4);
    }

    body {
        background: #f1f5f9 !important;
        font-family: 'Inter', sans-serif;
    }

    /* Page Background Patterns */
    .admin-bg-pattern {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        opacity: 0.03;
        background-image: radial-gradient(#0f172a 1px, transparent 1px);
        background-size: 40px 40px;
        pointer-events: none;
    }

    .admin-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(100px);
        opacity: 0.3;
        z-index: -1;
    }

    .orb-primary { top: -10%; right: -5%; width: 500px; height: 500px; background: #3b82f6; }
    .orb-accent { bottom: -10%; left: -5%; width: 400px; height: 400px; background: #fbbf24; }

    /* Dashboard Header */
    .admin-header-container {
        padding: 3rem 0;
        animation: slideDown 0.8s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .admin-title {
        font-family: 'Playfair Display', serif;
        font-weight: 900;
        font-size: 2.75rem;
        color: var(--deep-slate);
        letter-spacing: -0.02em;
    }

    .admin-subtitle {
        color: #64748b;
        font-weight: 500;
        font-size: 1.1rem;
    }

    .btn-issue-premium {
        background: linear-gradient(135deg, var(--deep-slate) 0%, #1e293b 100%);
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: 1.25rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.3);
    }

    .btn-issue-premium:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 15px 35px -5px rgba(15, 23, 42, 0.4);
        color: var(--accent-gold);
    }

    /* Stat Widgets */
    .admin-stat-card {
        background: white;
        border-radius: 2.25rem;
        padding: 2.25rem;
        border: 1px solid rgba(0, 0, 0, 0.03);
        box-shadow: 0 15px 40px -10px rgba(0, 0, 0, 0.05);
        height: 100%;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .admin-stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.1);
    }

    .stat-bar {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 6px;
    }

    .bar-books { background: var(--royal-blue); }
    .bar-users { background: var(--emerald-admin); }
    .bar-issued { background: var(--accent-gold); }
    .bar-returned { background: #3b82f6; }

    .stat-icon-wrapper {
        width: 3.5rem;
        height: 3.5rem;
        border-radius: 1.15rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 16px -4px rgba(0, 0, 0, 0.1);
    }

    .icon-blue { background: #eff6ff; color: var(--royal-blue); }
    .icon-emerald { background: #ecfdf5; color: var(--emerald-admin); }
    .icon-gold { background: #fffbeb; color: var(--accent-gold); }
    .icon-sky { background: #f0f9ff; color: #3b82f6; }

    .stat-val {
        font-size: 2.75rem;
        font-weight: 800;
        color: var(--deep-slate);
        line-height: 1;
        margin-bottom: 0.5rem;
        font-feature-settings: "tnum";
    }

    .stat-name {
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.08em;
    }

    /* Quick Action Tiles */
    .actions-grid-container {
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 3rem;
        border: 1px solid var(--glass-border);
        padding: 3rem;
        margin-bottom: 4rem;
        box-shadow: 0 30px 70px -20px rgba(0, 0, 0, 0.08);
        animation: fadeInUp 1s cubic-bezier(0.22, 1, 0.36, 1) delay-2;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .actions-header {
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        font-size: 1.75rem;
        color: var(--deep-slate);
        margin-bottom: 2.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .actions-header i {
        color: var(--accent-gold);
    }

    .action-tile-premium {
        background: rgba(255, 255, 255, 0.4);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 2.25rem;
        padding: 2.5rem 1.5rem;
        border: 2px solid rgba(255, 255, 255, 0.5);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        text-decoration: none !important;
        transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        position: relative;
        height: 100%;
        overflow: hidden;
    }

    /* Glow Effects per Tile */
    .row.g-4 > div:nth-child(1) .action-tile-premium { box-shadow: 0 10px 30px -10px rgba(59, 130, 246, 0.1); }
    .row.g-4 > div:nth-child(2) .action-tile-premium { box-shadow: 0 10px 30px -10px rgba(16, 185, 129, 0.1); }
    .row.g-4 > div:nth-child(3) .action-tile-premium { box-shadow: 0 10px 30px -10px rgba(245, 158, 11, 0.1); }
    .row.g-4 > div:nth-child(4) .action-tile-premium { box-shadow: 0 10px 30px -10px rgba(99, 102, 241, 0.1); }

    .action-tile-premium:hover {
        transform: translateY(-10px);
        background: rgba(255, 255, 255, 0.8);
    }

    .row.g-4 > div:nth-child(1) .action-tile-premium:hover { border-color: #3b82f6; box-shadow: 0 20px 40px -10px rgba(59, 130, 246, 0.3); }
    .row.g-4 > div:nth-child(2) .action-tile-premium:hover { border-color: #10b981; box-shadow: 0 20px 40px -10px rgba(16, 185, 129, 0.3); }
    .row.g-4 > div:nth-child(3) .action-tile-premium:hover { border-color: #f59e0b; box-shadow: 0 20px 40px -10px rgba(245, 158, 11, 0.3); }
    .row.g-4 > div:nth-child(4) .action-tile-premium:hover { border-color: #6366f1; box-shadow: 0 20px 40px -10px rgba(99, 102, 241, 0.3); }

    .action-tile-premium .tile-icon {
        width: 4rem;
        height: 4rem;
        border-radius: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin-bottom: 1.25rem;
        transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .row.g-4 > div:nth-child(1) .tile-icon { background: #eff6ff; color: #3b82f6; }
    .row.g-4 > div:nth-child(2) .tile-icon { background: #ecfdf5; color: #10b981; }
    .row.g-4 > div:nth-child(3) .tile-icon { background: #fffbeb; color: #f59e0b; }
    .row.g-4 > div:nth-child(4) .tile-icon { background: #eef2ff; color: #6366f1; }

    .action-tile-premium:hover .tile-icon {
        transform: scale(1.1) rotate(-8deg);
    }

    .row.g-4 > div:nth-child(1) .action-tile-premium:hover .tile-icon { background: #3b82f6; color: white; }
    .row.g-4 > div:nth-child(2) .action-tile-premium:hover .tile-icon { background: #10b981; color: white; }
    .row.g-4 > div:nth-child(3) .action-tile-premium:hover .tile-icon { background: #f59e0b; color: white; }
    .row.g-4 > div:nth-child(4) .action-tile-premium:hover .tile-icon { background: #6366f1; color: white; }

    .action-tile-premium span {
        font-weight: 700;
        color: var(--deep-slate);
        font-size: 1.05rem;
        letter-spacing: -0.01em;
        transition: all 0.3s ease;
    }
</style>

<div class="admin-bg-pattern"></div>
<div class="admin-orb orb-primary"></div>
<div class="admin-orb orb-accent"></div>

<div class="container-fluid px-lg-5">
    <!-- Header -->
    <div class="admin-header-container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
            <div>
                <h1 class="admin-title">Admin Dashboard</h1>
                <p class="admin-subtitle mb-0">Overview of system statistics and quick management.</p>
            </div>
            <div>
                <a href="issue_book.php" class="btn-issue-premium">
                    <i class="fas fa-plus-circle"></i>
                    <span>Issue New Book</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Widgets -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="admin-stat-card">
                <div class="stat-bar bar-books"></div>
                <div class="stat-icon-wrapper icon-blue">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-val"><?php echo $books_count; ?></div>
                <div class="stat-name">Total Books</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="admin-stat-card">
                <div class="stat-bar bar-users"></div>
                <div class="stat-icon-wrapper icon-emerald">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-val"><?php echo $users_count; ?></div>
                <div class="stat-name">Registered Users</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="admin-stat-card">
                <div class="stat-bar bar-issued"></div>
                <div class="stat-icon-wrapper icon-gold">
                    <i class="fas fa-book-reader"></i>
                </div>
                <div class="stat-val"><?php echo $issued_count; ?></div>
                <div class="stat-name">Books Issued</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="admin-stat-card">
                <div class="stat-bar bar-returned"></div>
                <div class="stat-icon-wrapper icon-sky">
                    <i class="fas fa-undo"></i>
                </div>
                <div class="stat-val"><?php echo $returned_count; ?></div>
                <div class="stat-name">Books Returned</div>
            </div>
        </div>
    </div>

    <!-- Control Center / Quick Actions -->
    <div class="actions-grid-container">
        <h4 class="actions-header">
            <i class="fas fa-shield-alt"></i>
            Quick Actions
        </h4>
        
        <div class="row g-4">
            <div class="col-md-3">
                <a href="manage_requests.php" class="action-tile-premium">
                    <div class="tile-icon">
                        <i class="fas fa-envelope-open-text"></i>
                    </div>
                    <span>Manage Requests</span>
                </a>
            </div>
            <div class="col-md-3">
                <a href="manage_books.php" class="action-tile-premium">
                    <div class="tile-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <span>Manage Books</span>
                </a>
            </div>
            <div class="col-md-3">
                <a href="manage_users.php" class="action-tile-premium">
                    <div class="tile-icon">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <span>Manage Users</span>
                </a>
            </div>
            <div class="col-md-3">
                <a href="issue_book.php" class="action-tile-premium">
                    <div class="tile-icon">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <span>Issue / Return</span>
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
