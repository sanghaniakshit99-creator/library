<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
session_start();
check_admin();

$message = '';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    
    $status = ($action == 'block') ? 'blocked' : 'active';
    
    $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
    if ($stmt->execute([$status, $id])) {
        $msg_text = ($status == 'active') ? 'User unblocked successfully.' : 'User blocked successfully.';
        $message = '<div class="alert alert-success border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-check-circle me-2"></i>'.$msg_text.'</div>';
    } else {
        $message = '<div class="alert alert-danger border-0 shadow-sm rounded-4 animate-fade-in">Action failed.</div>';
    }
}

$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();

include '../includes/header.php';
?>

<style>
    :root {
        --royal-blue: #1e3a8a;
        --deep-slate: #0f172a;
        --accent-gold: #f59e0b;
        --glass-bg: rgba(255, 255, 255, 0.45);
        --glass-border: rgba(255, 255, 255, 0.5);
    }

    body {
        background: #f8fafc !important;
        font-family: 'Inter', sans-serif;
    }

    /* Background Orbs */
    .admin-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        overflow: hidden;
        pointer-events: none;
    }

    .orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.3;
    }

    .orb-1 { top: -10%; right: -5%; width: 500px; height: 500px; background: #e0e7ff; }
    .orb-2 { bottom: -10%; left: -10%; width: 600px; height: 600px; background: #fef3c7; }

    /* Page Header */
    .header-section {
        padding: 4rem 0 3rem;
        animation: slideDown 0.8s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-title {
        font-family: 'Playfair Display', serif;
        font-weight: 900;
        font-size: 3.5rem;
        color: var(--royal-blue);
        letter-spacing: -0.02em;
        margin-bottom: 0.5rem;
    }

    .page-subtitle {
        color: #475569;
        font-size: 1.15rem;
        font-weight: 500;
    }

    /* Users Container - Glow-Glass */
    .users-container {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 3rem;
        border: 1px solid var(--glass-border);
        padding: 3.5rem;
        margin-bottom: 6rem;
        box-shadow: 0 30px 70px -20px rgba(0, 0, 0, 0.08);
        animation: fadeInUp 1s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .premium-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 1rem;
    }

    .premium-table th {
        color: #94a3b8;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.1em;
        padding: 1rem 1.5rem;
        border: none;
    }

    .premium-table td {
        background: white;
        padding: 1.75rem;
        vertical-align: middle;
        transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
    }

    .premium-table tr td:first-child { border-radius: 2rem 0 0 2rem; border-left: 1px solid #f1f5f9; }
    .premium-table tr td:last-child { border-radius: 0 2rem 2rem 0; border-right: 1px solid #f1f5f9; }

    .premium-table tr:hover td {
        background: white;
        transform: translateY(-5px);
        border-color: var(--royal-blue);
        box-shadow: 0 15px 35px -10px rgba(30, 58, 138, 0.15);
    }

    .avatar-royal {
        width: 48px;
        height: 48px;
        background: #eff6ff;
        color: var(--royal-blue);
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.25rem;
        transition: all 0.4s ease;
        box-shadow: 0 5px 15px rgba(30, 58, 138, 0.1);
    }

    .premium-table tr:hover .avatar-royal {
        background: var(--royal-blue);
        color: white;
        transform: rotate(-8deg) scale(1.1);
    }

    .user-name {
        font-weight: 900;
        color: var(--royal-blue);
        font-size: 1.1rem;
        margin-bottom: 0.2rem;
    }

    .user-role {
        color: #475569;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .contact-item {
        font-size: 0.9rem;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.25rem;
    }

    .contact-item i {
        width: 1rem;
        color: #94a3b8;
    }

    .status-badge {
        padding: 0.5rem 1.25rem;
        border-radius: 1rem;
        font-weight: 800;
        font-size: 0.75rem;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .status-active { background: #ecfdf5; color: #10b981; }
    .status-blocked { background: #fff1f2; color: #f43f5e; }

    .join-date {
        color: #64748b;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .btn-action-cmd {
        padding: 0.6rem 1.5rem;
        border-radius: 1.25rem;
        font-weight: 800;
        font-size: 0.85rem;
        text-decoration: none !important;
        transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: none;
    }

    .btn-block { background: #fefce8; color: #ca8a04; }
    .btn-block:hover { background: #facc15; color: var(--deep-slate); transform: translateY(-3px); box-shadow: 0 10px 20px -5px rgba(202, 138, 4, 0.3); }

    .btn-unblock { background: #ecfdf5; color: #10b981; }
    .btn-unblock:hover { background: #10b981; color: white; transform: translateY(-3px); box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.3); }

    .count-badge {
        background: white;
        color: var(--royal-blue);
        border: 1px solid var(--royal-blue);
        padding: 0.5rem 1.5rem;
        border-radius: 1rem;
        font-weight: 800;
        font-size: 0.85rem;
    }
</style>

<div class="admin-bg">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
</div>

<div class="container">
    <div class="header-section">
        <h1 class="page-title">Manage Users</h1>
        <p class="page-subtitle">View registered users and manage access.</p>
    </div>

    <?php echo $message; ?>

    <div class="users-container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h3 class="fw-bold text-dark m-0" style="font-family: 'Playfair Display', serif;">Registered Users</h3>
            <span class="count-badge"><?php echo count($users); ?> Total</span>
        </div>

        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th width="80">ID</th>
                        <th>User Details</th>
                        <th>Contact Info</th>
                        <th>Status</th>
                        <th>Joined Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td class="fw-bold text-muted">#<?php echo $user['id']; ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-royal me-3">
                                        <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <div class="user-name"><?php echo htmlspecialchars($user['full_name']); ?></div>
                                        <div class="user-role">User</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="contact-item"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($user['email']); ?></div>
                                <?php if($user['phone']): ?>
                                    <div class="contact-item"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($user['phone']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($user['status'] == 'active'): ?>
                                    <span class="status-badge status-active"><i class="fas fa-check-circle"></i> Active</span>
                                <?php else: ?>
                                    <span class="status-badge status-blocked"><i class="fas fa-ban"></i> Blocked</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="join-date"><?php echo date('d M Y', strtotime($user['created_at'])); ?></span>
                            </td>
                            <td class="text-end">
                                <?php if ($user['status'] == 'active'): ?>
                                    <a href="manage_users.php?action=block&id=<?php echo $user['id']; ?>" class="btn-action-cmd btn-block" onclick="return confirm('Are you sure you want to BLOCK this user?');">
                                        <i class="fas fa-ban"></i> Block
                                    </a>
                                <?php else: ?>
                                    <a href="manage_users.php?action=unblock&id=<?php echo $user['id']; ?>" class="btn-action-cmd btn-unblock" onclick="return confirm('Are you sure you want to UNBLOCK this user?');">
                                        <i class="fas fa-check-circle"></i> Unblock
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (empty($users)): ?>
                 <div class="text-center py-5 opacity-50">
                    <i class="fas fa-users-slash fa-4x mb-4 text-muted"></i>
                    <h5 class="fw-bold text-muted">No users found</h5>
                    <p class="text-muted">No users are currently registered in the system.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
