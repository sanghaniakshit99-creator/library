<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
session_start();
check_login();

$message = '';
$book_id = isset($_GET['book_id']) ? clean_input($_GET['book_id']) : '';

if (!$book_id) {
    redirect('books.php');
}

// Fetch Book Details
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch();

if (!$book) {
    die("Book not found.");
}

// Handle Reservation
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $issue_date = $_POST['issue_date'];
    $return_date = $_POST['return_date'];
    $user_id = $_SESSION['user_id'];

    $today = date('Y-m-d');
    
    // Validation
    if ($issue_date < $today) {
        $message = '<div class="alert alert-danger shadow-sm border-0 rounded-3"><i class="fas fa-exclamation-circle me-2"></i>Issue date cannot be in the past.</div>';
    } elseif ($return_date <= $issue_date) {
        $message = '<div class="alert alert-danger shadow-sm border-0 rounded-3"><i class="fas fa-exclamation-circle me-2"></i>Return date must be after issue date.</div>';
    } elseif ($book['available_qty'] <= 0) {
        $message = '<div class="alert alert-danger shadow-sm border-0 rounded-3"><i class="fas fa-exclamation-circle me-2"></i>Book is out of stock.</div>';
    } else {
        // Check if already reserved (Server Side)
        $check_stmt = $pdo->prepare("SELECT id FROM issued_books WHERE user_id = ? AND book_id = ? AND (return_status = 'issued' OR return_status = 'pending')");
        $check_stmt->execute([$_SESSION['user_id'], $book_id]);
        if ($check_stmt->fetch()) {
             $message = '<div class="alert alert-warning shadow-sm border-0 rounded-3"><i class="fas fa-exclamation-triangle me-2"></i>You have already reserved/requested this book.</div>';
        } else {
            // Create Reservation (Self-Issue) -> Status: Pending
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("INSERT INTO issued_books (book_id, user_id, issue_date, return_date, return_status) VALUES (?, ?, ?, ?, 'pending')");
                $stmt->execute([$book_id, $user_id, $issue_date, $return_date]);

                // Decrease Qty logic remains same (Reserve the book)
                $update = $pdo->prepare("UPDATE books SET available_qty = available_qty - 1 WHERE id = ?");
                $update->execute([$book_id]);

                $pdo->commit();
                $message = '<div class="alert alert-success shadow-sm border-0 rounded-3"><i class="fas fa-check-circle me-2"></i>Reservation requested! Status: <strong>Pending Approval</strong>. <a href="user_dashboard.php" class="alert-link">Go to Dashboard</a></div>';
            } catch (Exception $e) {
                $pdo->rollBack();
                $message = '<div class="alert alert-danger shadow-sm border-0 rounded-3">Error processing request. ' . $e->getMessage() . '</div>';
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
        --glass-border: rgba(255, 255, 255, 0.4);
    }

    body {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%) !important;
        min-height: 100vh;
        font-family: 'Inter', sans-serif;
    }

    .reserve-card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid var(--glass-border);
        border-radius: 2rem;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
        animation: slideUp 0.8s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .book-display {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        padding: 4rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .book-cover-container {
        position: relative;
        z-index: 2;
        transition: transform 0.5s ease;
    }

    .book-cover-container:hover {
        transform: rotate(-3deg) scale(1.02);
    }

    .book-cover-img {
        max-height: 380px;
        border-radius: 0.75rem;
        box-shadow: 20px 20px 40px rgba(0, 0, 0, 0.2);
    }

    .no-cover-art {
        width: 220px;
        height: 320px;
        background: white;
        border-radius: 0.75rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-shadow: 10px 10px 30px rgba(0, 0, 0, 0.1);
    }

    .reserve-form-side {
        padding: 4rem;
        background: rgba(255, 255, 255, 0.3);
    }

    .category-label {
        font-size: 0.75rem;
        font-weight: 800;
        color: var(--royal-blue);
        text-transform: uppercase;
        letter-spacing: 0.15em;
        margin-bottom: 0.75rem;
        display: block;
    }

    .book-main-title {
        font-size: 2.25rem;
        font-weight: 800;
        color: var(--deep-slate);
        line-height: 1.1;
        margin-bottom: 0.5rem;
    }

    .book-author-name {
        font-size: 1.1rem;
        color: #64748b;
        font-weight: 500;
        margin-bottom: 2rem;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1.25rem;
        border-radius: 2rem;
        font-size: 0.85rem;
        font-weight: 700;
        margin-bottom: 2rem;
    }

    .status-available { background: rgba(34, 197, 94, 0.1); color: #166534; }
    .status-out { background: rgba(239, 68, 68, 0.1); color: #991b1b; }

    .form-label-premium {
        font-size: 0.8rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .input-premium {
        background: rgba(255, 255, 255, 0.5);
        border: 2px solid transparent;
        border-radius: 1rem;
        padding: 0.8rem 1.2rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .input-premium:focus {
        background: white;
        border-color: var(--royal-blue);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        outline: none;
    }

    .policy-box {
        background: rgba(245, 158, 11, 0.05);
        border-left: 4px solid var(--accent-gold);
        padding: 1.25rem;
        border-radius: 0.75rem;
        margin-top: 2rem;
    }

    .btn-confirm-reserve {
        background: linear-gradient(135deg, var(--royal-blue) 0%, #1e40af 100%);
        color: white;
        border: none;
        padding: 1rem;
        border-radius: 1rem;
        font-weight: 700;
        font-size: 1.1rem;
        width: 100%;
        margin-top: 2rem;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.3);
    }

    .btn-confirm-reserve:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 15px 25px -5px rgba(30, 58, 138, 0.4);
        background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 100%);
    }

    .back-nav {
        display: inline-flex;
        align-items: center;
        color: #64748b;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        margin-bottom: 2rem;
        transition: color 0.3s ease;
    }

    .back-nav:hover {
        color: var(--royal-blue);
    }
</style>

<div class="container py-5">
    <a href="books.php" class="back-nav">
        <i class="fas fa-chevron-left me-2"></i> RETURN TO CATALOG
    </a>

    <div class="reserve-card">
        <div class="row g-0">
            <!-- Left: Book Visual -->
            <div class="col-lg-5 book-display">
                <div class="book-cover-container">
                    <?php if ($book['image']): ?>
                        <img src="assets/uploads/<?php echo $book['image']; ?>" class="book-cover-img" alt="Cover">
                    <?php else: ?>
                        <div class="no-cover-art">
                            <i class="fas fa-book-open fa-4x text-muted opacity-25 mb-3"></i>
                            <span class="text-muted small fw-bold">NO COVER ART</span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="mt-5 text-center px-4">
                    <span class="badge bg-white text-dark shadow-sm px-3 py-2 rounded-pill fw-bold">
                        ISBN: <?php echo htmlspecialchars($book['isbn']); ?>
                    </span>
                </div>
            </div>

            <!-- Right: Form -->
            <div class="col-lg-7 reserve-form-side">
                <?php echo $message; ?>

                <?php
                // Check if already reserved
                $check_stmt = $pdo->prepare("SELECT id FROM issued_books WHERE user_id = ? AND book_id = ? AND (return_status = 'issued' OR return_status = 'pending')");
                $check_stmt->execute([$_SESSION['user_id'], $book_id]);
                $already_reserved = $check_stmt->fetch();
                ?>

                <span class="category-label">RESERVATION PORTAL</span>
                <h1 class="book-main-title"><?php echo htmlspecialchars($book['title']); ?></h1>
                <p class="book-author-name">by <?php echo htmlspecialchars($book['author']); ?></p>

                <?php if ($book['available_qty'] > 0): ?>
                    <div class="status-badge status-available">
                        <i class="fas fa-check-circle me-2"></i> <?php echo $book['available_qty']; ?> COPIES AVAILABLE
                    </div>
                <?php else: ?>
                    <div class="status-badge status-out">
                        <i class="fas fa-times-circle me-2"></i> CURRENTLY OUT OF STOCK
                    </div>
                <?php endif; ?>

                <?php if (!$already_reserved && $book['available_qty'] > 0): ?>
                    <form method="POST">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label-premium">Requested Issue Date</label>
                                <input type="date" name="issue_date" class="form-control input-premium" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-premium">Target Return Date</label>
                                <input type="date" name="return_date" class="form-control input-premium" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>

                        <div class="policy-box">
                            <div class="d-flex">
                                <i class="fas fa-info-circle text-warning fs-4 me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">Borrowing Policy</h6>
                                    <p class="small text-muted mb-0">Standard borrowing period is 14 days. A late fee of <strong>₹5.00 per day</strong> will be applied for overdue items.</p>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-confirm-reserve">
                            CONFIRM RESERVATION REQUEST
                        </button>
                    </form>
                <?php elseif ($already_reserved): ?>
                    <div class="text-center py-5 border rounded-4 bg-light bg-opacity-50">
                        <i class="fas fa-hand-holding-heart fa-3x text-primary mb-3 opacity-25"></i>
                        <h5 class="fw-bold">Already Requested</h5>
                        <p class="text-muted px-4">You have already initiated a request or currently hold this book. Please check your dashboard for status updates.</p>
                        <a href="user_dashboard.php" class="btn btn-primary rounded-pill px-4 fw-bold mt-2">VIEW DASHBOARD</a>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 border rounded-4 bg-light">
                        <i class="fas fa-clock fa-3x text-muted mb-3 opacity-25"></i>
                        <h5 class="fw-bold text-muted">Out of Stock</h5>
                        <p class="text-muted">This book is temporarily unavailable. Please check back later or browse other titles.</p>
                        <a href="books.php" class="btn btn-outline-primary rounded-pill px-4 fw-bold mt-2">BACK TO CATALOG</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
