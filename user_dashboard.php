<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
session_start();
check_login();

$user_id = $_SESSION['user_id'];
$message = '';

// Handle Cancellation
if (isset($_POST['cancel_reservation'])) {
    $issue_id = $_POST['issue_id'];
    
    // Check if valid reservation exists for this user
    $check = $pdo->prepare("SELECT book_id FROM issued_books WHERE id = ? AND user_id = ? AND return_status = 'pending'");
    $check->execute([$issue_id, $user_id]);
    $reservation = $check->fetch();

    if ($reservation) {
        $book_id = $reservation['book_id'];
        $pdo->beginTransaction();
        try {
            // Set status to canceled instead of deleting to keep history if needed, 
            $stmt = $pdo->prepare("UPDATE issued_books SET return_status = 'canceled', cancellation_reason = 'User Canceled' WHERE id = ?");
            $stmt->execute([$issue_id]);

            // Restore Qty
            $update = $pdo->prepare("UPDATE books SET available_qty = available_qty + 1 WHERE id = ?");
            $update->execute([$book_id]);

            $pdo->commit();
            $message = '<div class="alert alert-success border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-check-circle me-2"></i>Reservation cancelled successfully.</div>';
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = '<div class="alert alert-danger border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-exclamation-triangle me-2"></i>Error cancelling: ' . $e->getMessage() . '</div>';
        }
    } else {
        $message = '<div class="alert alert-danger border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-info-circle me-2"></i>Invalid request or already returned.</div>';
    }
}

// Fetch issued books
$query = "SELECT ib.*, b.title, b.isbn, b.author, b.image 
          FROM issued_books ib 
          JOIN books b ON ib.book_id = b.id 
          WHERE ib.user_id = ? 
          ORDER BY ib.issue_date DESC";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$issued_books = $stmt->fetchAll();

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
    }

    /* Background Orbs */
    .dashboard-bg {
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
        opacity: 0.4;
    }

    .orb-1 {
        top: -10%;
        right: -5%;
        width: 500px;
        height: 500px;
        background: #e0e7ff;
    }

    .orb-2 {
        bottom: -10%;
        left: -10%;
        width: 600px;
        height: 600px;
        background: #fef3c7;
    }

    /* Welcome Header */
    .welcome-container {
        padding: 4rem 0 3rem;
        animation: slideDown 0.8s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .welcome-title {
        font-family: 'Playfair Display', serif;
        font-weight: 900;
        font-size: 3rem;
        color: var(--deep-slate);
        letter-spacing: -0.02em;
        margin-bottom: 0.5rem;
    }

    .welcome-title span {
        background: linear-gradient(135deg, var(--royal-blue) 0%, #3b82f6 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .welcome-subtitle {
        color: #64748b;
        font-size: 1.15rem;
        font-weight: 500;
    }

    /* Stat Cards */
    .stat-card-premium {
        background: white;
        border-radius: 2rem;
        padding: 2.25rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0, 0, 0, 0.03);
        height: 100%;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stat-card-premium:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px -10px rgba(0, 0, 0, 0.1);
    }

    .stat-card-1 { border-top: 5px solid var(--royal-blue); }
    .stat-card-2 { border-top: 5px solid var(--accent-gold); }
    .stat-card-3 { border-top: 5px solid #10b981; }

    .stat-icon-box {
        width: 4rem;
        height: 4rem;
        border-radius: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.1);
    }

    .bg-icon-blue { background: #eff6ff; color: var(--royal-blue); }
    .bg-icon-gold { background: #fffbeb; color: var(--accent-gold); }
    .bg-icon-green { background: #ecfdf5; color: #10b981; }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--deep-slate);
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .stat-label-text {
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-size: 0.85rem;
    }

    /* Action Card */
    .action-card {
        background: linear-gradient(135deg, var(--deep-slate) 0%, #1e293b 100%);
        color: white;
        border-radius: 2.5rem;
        padding: 3rem;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.3);
        margin-bottom: 4rem;
    }

    .action-card::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(245, 158, 11, 0.1) 0%, transparent 70%);
        pointer-events: none;
    }

    .action-card h2 {
        color: var(--accent-gold);
        text-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    }

    .action-card p {
        color: rgba(255, 255, 255, 0.9);
    }

    .action-btn-premium {
        background: var(--accent-gold);
        color: var(--deep-slate) !important;
        font-weight: 800;
        padding: 1.25rem 2.5rem;
        border-radius: 1.25rem;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 15px 30px -5px rgba(245, 158, 11, 0.3);
        border: none;
    }

    .action-btn-premium:hover {
        transform: scale(1.05) translateY(-2px);
        box-shadow: 0 20px 40px -5px rgba(245, 158, 11, 0.4);
        background: #fbbf24;
    }

    /* History Table */
    .history-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(16px);
        border-radius: 2.5rem;
        border: 1px solid var(--glass-border);
        box-shadow: 0 20px 50px -15px rgba(0, 0, 0, 0.05);
        padding: 2.5rem;
        margin-bottom: 5rem;
        animation: fadeInUp 1s cubic-bezier(0.22, 1, 0.36, 1) delay-2;
    }

    .animate-up {
        animation: fadeInUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.25s; }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .table-title {
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        font-size: 2rem;
        color: var(--deep-slate);
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
    }

    .table-title::after {
        content: '';
        flex-grow: 1;
        height: 2px;
        background: linear-gradient(to right, #e2e8f0, transparent);
        margin-left: 2rem;
    }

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
        transform: scale(1.01);
        background: #f8fafc;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.05);
    }

    .book-icon-container {
        width: 5.5rem;
        height: 8rem;
        background: white;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: var(--royal-blue);
        margin-right: 1.5rem;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.08);
        flex-shrink: 0;
        box-shadow: 0 8px 20px -5px rgba(0, 0, 0, 0.1);
    }

    .book-icon-container img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 0.25rem;
    }

    .premium-table tr:hover .book-icon-container {
        background: var(--royal-blue);
        color: white;
        transform: rotate(-3deg) scale(1.05);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .status-badge-premium {
        padding: 0.5rem 1.25rem;
        border-radius: 50px;
        font-weight: 800;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: inline-flex;
        align-items: center;
    }

    .status-issued { background: #dbeafe; color: #1e40af; }
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-returned { background: #dcfce7; color: #065f46; }
    .status-overdue { background: #fee2e2; color: #991b1b; }
    .status-canceled { background: #f1f5f9; color: #475569; }

    .timeline-box {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .timeline-label {
        font-size: 0.7rem;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
    }

    .timeline-date {
        font-weight: 700;
        color: var(--deep-slate);
        font-size: 0.95rem;
    }

    .fine-amount {
        font-weight: 800;
        font-size: 1.1rem;
    }

    .empty-state {
        text-align: center;
        padding: 5rem 0;
    }

    .empty-icon {
        font-size: 5rem;
        color: #e2e8f0;
        margin-bottom: 2rem;
    }
</style>

<div class="dashboard-bg">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
</div>

<div class="welcome-container">
    <h1 class="welcome-title">Welcome Back, <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span></h1>
    <p class="welcome-subtitle">Your literary legacy awaits discovery and management.</p>
</div>

<?php echo $message; ?>

<!-- Stats Section -->
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="stat-card-premium stat-card-1">
            <div class="stat-icon-box bg-icon-blue">
                <i class="fas fa-book-reader"></i>
            </div>
            <div class="stat-number"><?php echo count($issued_books); ?></div>
            <div class="stat-label-text">Total Books</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card-premium stat-card-2">
            <div class="stat-icon-box bg-icon-gold">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div class="stat-number">
                <?php 
                    $active_count = 0;
                    foreach($issued_books as $b) {
                        if($b['return_status'] == 'issued' || $b['return_status'] == 'pending') $active_count++;
                    }
                    echo $active_count;
                ?>
            </div>
            <div class="stat-label-text">Active Requests</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card-premium stat-card-3">
            <div class="stat-icon-box bg-icon-green">
                <i class="fas fa-check-double"></i>
            </div>
            <div class="stat-number">
                <?php 
                    $returned_count = 0;
                    foreach($issued_books as $b) {
                        if($b['return_status'] == 'returned') $returned_count++;
                    }
                    echo $returned_count;
                ?>
            </div>
            <div class="stat-label-text">Books Returned</div>
        </div>
    </div>
</div>

<!-- Hero Action Card -->
<div class="action-card">
    <div>
        <h2 class="display-5 fw-bold mb-3">Expand Your Horizons</h2>
        <p class="lead opacity-75 mb-0">Browse our vast collection of ancient wisdom and modern masterpieces.</p>
    </div>
    <a href="books.php" class="action-btn-premium">
        BROWSE REPOSITORY <i class="fas fa-chevron-right ms-2"></i>
    </a>
</div>

<!-- Reading History -->
<div class="history-card">
    <h3 class="table-title">Archives & Timeline</h3>
    
    <div class="table-responsive">
        <table class="premium-table">
            <thead>
                <tr>
                    <th>Literary Piece</th>
                    <th>Timeline</th>
                    <th>Status</th>
                    <th>Fine Entry</th>
                    <th class="text-end">Command</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($issued_books) > 0): ?>
                    <?php foreach ($issued_books as $book): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="book-icon-container">
                                        <?php if (!empty($book['image']) && file_exists('assets/uploads/' . $book['image'])): ?>
                                            <img src="assets/uploads/<?php echo htmlspecialchars($book['image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                                        <?php else: ?>
                                            <i class="fas fa-book"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark fs-5"><?php echo htmlspecialchars($book['title']); ?></div>
                                        <div class="text-muted small">ISBN: <?php echo htmlspecialchars($book['isbn']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="timeline-box">
                                    <div class="mb-2">
                                        <span class="timeline-label">Issued</span>
                                        <div class="timeline-date"><?php echo date('d M, Y', strtotime($book['issue_date'] ?: $book['created_at'])); ?></div>
                                    </div>
                                    <div>
                                        <span class="timeline-label text-primary">Return By</span>
                                        <div class="timeline-date"><?php echo date('d M, Y', strtotime($book['return_date'])); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if ($book['return_status'] == 'issued'): ?>
                                    <?php if (date('Y-m-d') > $book['return_date']): ?>
                                        <span class="status-badge-premium status-overdue"><i class="fas fa-exclamation-triangle me-2"></i>Overdue</span>
                                    <?php else: ?>
                                        <span class="status-badge-premium status-issued"><i class="fas fa-clock me-2"></i>Issued</span>
                                    <?php endif; ?>
                                <?php elseif ($book['return_status'] == 'pending'): ?>
                                    <span class="status-badge-premium status-pending"><i class="fas fa-hourglass-half me-2"></i>Pending</span>
                                <?php elseif ($book['return_status'] == 'rejected'): ?>
                                    <div class="d-flex flex-column gap-1">
                                        <span class="status-badge-premium status-overdue"><i class="fas fa-times-circle me-2"></i>Declined</span>
                                        <span class="text-danger small fw-bold px-2"><?php echo $book['cancellation_reason'] ?: 'Admin Rejected'; ?></span>
                                    </div>
                                <?php elseif ($book['return_status'] == 'returned'): ?>
                                    <span class="status-badge-premium status-returned"><i class="fas fa-check-circle me-2"></i>Returned</span>
                                <?php else: ?>
                                    <div class="d-flex flex-column gap-1">
                                        <span class="status-badge-premium status-canceled"><i class="fas fa-ban me-2"></i>Canceled</span>
                                        <span class="text-muted small fw-bold px-2"><?php echo $book['cancellation_reason'] ?: 'User Canceled'; ?></span>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php 
                                    $fine_amount = $book['fine'];
                                    if ($book['return_status'] == 'issued' && date('Y-m-d') > $book['return_date']) {
                                        $datetime1 = new DateTime($book['return_date']);
                                        $datetime2 = new DateTime(date('Y-m-d'));
                                        $interval = $datetime1->diff($datetime2);
                                        $fine_amount = $interval->days * 5;
                                    }
                                    
                                    if ($fine_amount > 0) {
                                        echo '<span class="fine-amount text-danger">₹' . number_format($fine_amount, 2) . '</span>';
                                    } else {
                                        echo '<span class="text-muted opacity-25">---</span>';
                                    }
                                ?>
                            </td>
                            <td class="text-end">
                                <?php if ($book['return_status'] == 'pending'): ?>
                                <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this reservation?');">
                                    <input type="hidden" name="issue_id" value="<?php echo $book['id']; ?>">
                                    <button type="submit" name="cancel_reservation" class="btn btn-outline-danger border-2 fw-bold btn-sm rounded-pill px-4 py-2">
                                        <i class="fas fa-times me-2"></i>CANCEL REQUEST
                                    </button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-icon"><i class="fas fa-book-open"></i></div>
                                <h4 class="fw-bold text-dark">No Literary Footprints</h4>
                                <p class="text-muted mb-4">Your reading journey hasn't started yet. Let's find your first book.</p>
                                <a href="books.php" class="btn btn-primary rounded-pill px-5 py-3 fw-bold">START EXPLORING</a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
