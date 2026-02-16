<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
session_start();
check_admin();

$message = '';

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $request_id = $_POST['request_id'];
    $action = $_POST['action'];

    // Fetch request details
    $stmt = $pdo->prepare("SELECT book_id FROM issued_books WHERE id = ?");
    $stmt->execute([$request_id]);
    $request = $stmt->fetch();

    if ($request) {
        if ($action == 'approve') {
            $update = $pdo->prepare("UPDATE issued_books SET return_status = 'issued' WHERE id = ?");
            if ($update->execute([$request_id])) {
                $message = '<div class="alert alert-success border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-check-circle me-2"></i>Request Approved. Book Issued.</div>';
            }
        } elseif ($action == 'reject') {
            $pdo->beginTransaction();
            try {
                // Set status to rejected
                $update = $pdo->prepare("UPDATE issued_books SET return_status = 'rejected', cancellation_reason = 'Admin Rejected' WHERE id = ?");
                $update->execute([$request_id]);

                // Restore Quantity
                $restore = $pdo->prepare("UPDATE books SET available_qty = available_qty + 1 WHERE id = ?");
                $restore->execute([$request['book_id']]);

                $pdo->commit();
                $message = '<div class="alert alert-warning border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-times-circle me-2"></i>Request Rejected. Stock restored.</div>';
            } catch (Exception $e) {
                $pdo->rollBack();
                $message = '<div class="alert alert-danger border-0 shadow-sm rounded-4 animate-fade-in">Error: ' . $e->getMessage() . '</div>';
            }
        }
    }
}

// Auto-Cancel Expired Pending Requests
$today = date('Y-m-d');
$stmt_expired = $pdo->prepare("SELECT id, book_id FROM issued_books WHERE return_status = 'pending' AND issue_date < ?");
$stmt_expired->execute([$today]);
$expired_items = $stmt_expired->fetchAll();

if (!empty($expired_items)) {
    $pdo->beginTransaction();
    try {
        foreach ($expired_items as $item) {
            // Set status to canceled
            $pdo->prepare("UPDATE issued_books SET return_status = 'canceled', cancellation_reason = 'Expired' WHERE id = ?")->execute([$item['id']]);
            // Restore search quantity
            $pdo->prepare("UPDATE books SET available_qty = available_qty + 1 WHERE id = ?")->execute([$item['book_id']]);
        }
        $pdo->commit();
        $message .= '<div class="alert alert-info border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-clock me-2"></i> ' . count($expired_items) . ' pending requests were automatically cancelled because their issue date has passed.</div>';
    } catch (Exception $e) {
        $pdo->rollBack();
    }
}

// Fetch Pending Requests
$query = "SELECT ib.*, u.full_name, u.email, b.title, b.isbn 
          FROM issued_books ib 
          JOIN users u ON ib.user_id = u.id 
          JOIN books b ON ib.book_id = b.id 
          WHERE ib.return_status = 'pending' 
          ORDER BY ib.issue_date ASC";
$requests = $pdo->query($query)->fetchAll();

include '../includes/header.php';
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
        font-size: 3rem;
        color: var(--deep-slate);
        letter-spacing: -0.02em;
        margin-bottom: 0.5rem;
    }

    .page-subtitle {
        color: #64748b;
        font-size: 1.15rem;
        font-weight: 500;
    }

    /* Request Card / Table Container */
    .requests-container {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(16px);
        border-radius: 2.5rem;
        border: 1px solid var(--glass-border);
        box-shadow: 0 20px 50px -15px rgba(0, 0, 0, 0.05);
        padding: 3rem;
        margin-bottom: 5rem;
        animation: fadeInUp 1s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2.5rem;
    }

    .section-title {
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        font-size: 1.75rem;
        color: var(--deep-slate);
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .section-title i { color: var(--accent-gold); }

    .premium-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 1rem;
    }

    .premium-table th {
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.1em;
        padding: 1rem 1.5rem;
        border-bottom: none;
    }

    .premium-table tr td {
        background: white;
        padding: 1.5rem;
        vertical-align: middle;
        transition: all 0.3s ease;
    }

    .premium-table tr td:first-child { border-radius: 1.5rem 0 0 1.5rem; border-left: 1px solid #f1f5f9; }
    .premium-table tr td:last-child { border-radius: 0 1.5rem 1.5rem 0; border-right: 1px solid #f1f5f9; }

    .premium-table tr:hover td {
        background: #f8fafc;
        transform: scale(1.002);
        box-shadow: 0 10px 25px -10px rgba(0, 0, 0, 0.05);
    }

    /* Specific Column Styles */
    .date-badge {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 4rem;
        height: 4rem;
        background: #f1f5f9;
        border-radius: 1.25rem;
        color: var(--deep-slate);
        transition: all 0.3s ease;
    }

    .premium-table tr:hover .date-badge {
        background: var(--royal-blue);
        color: white;
    }

    .date-day { font-weight: 800; font-size: 1.25rem; line-height: 1; }
    .date-month { font-weight: 700; font-size: 0.7rem; text-transform: uppercase; margin-top: 2px; }

    .user-info .name { font-weight: 800; color: var(--deep-slate); font-size: 1.1rem; }
    .user-info .email { color: #64748b; font-size: 0.85rem; }

    .book-info .title { font-weight: 800; color: var(--royal-blue); font-size: 1.1rem; }
    .book-info .isbn { color: #94a3b8; font-size: 0.8rem; font-family: 'JetBrains Mono', monospace; }

    .timeline-pill {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .timeline-item {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.85rem;
        font-weight: 700;
        color: #475569;
    }

    .timeline-item i { width: 1rem; text-align: center; }

    /* Action Buttons */
    .btn-approve {
        background: #ecfdf5;
        color: #059669;
        border: 2px solid #ecfdf5;
        font-weight: 800;
        padding: 0.6rem 1.25rem;
        border-radius: 1rem;
        transition: all 0.3s ease;
    }

    .btn-approve:hover {
        background: #059669;
        color: white;
        border-color: #059669;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -5px rgba(5, 150, 105, 0.4);
    }

    .btn-reject {
        background: white;
        color: #dc2626;
        border: 2px solid #fee2e2;
        font-weight: 800;
        padding: 0.6rem 1.25rem;
        border-radius: 1rem;
        transition: all 0.3s ease;
    }

    .btn-reject:hover {
        background: #dc2626;
        color: white;
        border-color: #dc2626;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -5px rgba(220, 38, 38, 0.4);
    }

    .empty-state {
        text-align: center;
        padding: 5rem 0;
    }

    .empty-icon {
        font-size: 4rem;
        color: #e2e8f0;
        margin-bottom: 2rem;
    }
</style>

<div class="admin-bg">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
</div>

<div class="container">
    <div class="header-section">
        <h1 class="page-title">Manage Requests</h1>
        <p class="page-subtitle">Oversee user reservations and maintain repository flow.</p>
    </div>

    <?php echo $message; ?>

    <div class="requests-container">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-tasks"></i>
                Review Center
            </h2>
            <span class="badge bg-soft-gold text-gold rounded-pill px-4 py-2 fw-800 fs-6">
                <?php echo count($requests); ?> PENDING REQUESTS
            </span>
        </div>

        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th>Access Date</th>
                        <th>Requester</th>
                        <th>Selected Work</th>
                        <th>Duration</th>
                        <th class="text-end">Command</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($requests) > 0): ?>
                        <?php foreach ($requests as $req): ?>
                            <tr>
                                <td>
                                    <div class="date-badge">
                                        <span class="date-day"><?php echo date('d', strtotime($req['issue_date'])); ?></span>
                                        <span class="date-month"><?php echo date('M', strtotime($req['issue_date'])); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="user-info">
                                        <div class="name"><?php echo htmlspecialchars($req['full_name']); ?></div>
                                        <div class="email"><?php echo htmlspecialchars($req['email']); ?></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="book-info">
                                        <div class="title"><?php echo htmlspecialchars($req['title']); ?></div>
                                        <div class="isbn">#<?php echo htmlspecialchars($req['isbn']); ?></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="timeline-pill">
                                        <div class="timeline-item">
                                            <i class="fas fa-sign-out-alt text-success"></i>
                                            <span><?php echo date('d M, Y', strtotime($req['issue_date'])); ?></span>
                                        </div>
                                        <div class="timeline-item">
                                            <i class="fas fa-sign-in-alt text-danger"></i>
                                            <span><?php echo date('d M, Y', strtotime($req['return_date'])); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <form method="POST" class="d-flex justify-content-end gap-3">
                                        <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                        <button type="submit" name="action" value="approve" class="btn-approve">
                                            <i class="fas fa-check me-2"></i>Approve
                                        </button>
                                        <button type="submit" name="action" value="reject" class="btn-reject" onclick="return confirm('Reject this request?');">
                                            <i class="fas fa-times me-2"></i>Reject
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="fas fa-check-double"></i></div>
                                    <h4 class="fw-bold text-dark">All Clear</h4>
                                    <p class="text-muted">No pending reservations require your attention right now.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
