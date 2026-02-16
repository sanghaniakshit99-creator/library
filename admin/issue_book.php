<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
session_start();
check_admin();

$message = '';

// Issue Book Logic
if (isset($_POST['issue_book'])) {
    $user_id = $_POST['user_id'];
    $book_id = $_POST['book_id'];

    // Check availability
    $check = $pdo->prepare("SELECT available_qty FROM books WHERE id = ?");
    $check->execute([$book_id]);
    $book = $check->fetch();

    if ($book && $book['available_qty'] > 0) {
        $issue_date = $_POST['issue_date'];
        $return_date = $_POST['return_date'];

        $pdo->beginTransaction();
        try {
            // Insert issue record
            $stmt = $pdo->prepare("INSERT INTO issued_books (book_id, user_id, issue_date, return_date, return_status) VALUES (?, ?, ?, ?, 'issued')");
            $stmt->execute([$book_id, $user_id, $issue_date, $return_date]);

            // Update book qty
            $update = $pdo->prepare("UPDATE books SET available_qty = available_qty - 1 WHERE id = ?");
            $update->execute([$book_id]);

            $pdo->commit();
            $message = '<div class="alert alert-success border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-check-circle me-2"></i>Book issued successfully!</div>';
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = '<div class="alert alert-danger border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-exclamation-circle me-2"></i>Error issuing book: ' . $e->getMessage() . '</div>';
        }
    } else {
        $message = '<div class="alert alert-danger border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-exclamation-triangle me-2"></i>Book not available or out of stock.</div>';
    }
}

// Return Book Logic
if (isset($_POST['return_book'])) {
    $issue_id = $_POST['issue_id'];
    $fine = $_POST['fine'];

    $pdo->beginTransaction();
    try {
        // Get book id to update qty
        $get_book = $pdo->prepare("SELECT book_id FROM issued_books WHERE id = ?");
        $get_book->execute([$issue_id]);
        $row = $get_book->fetch();
        $book_id = $row['book_id'];

        // Update issued_books
        $stmt = $pdo->prepare("UPDATE issued_books SET return_status = 'returned', actual_return_date = NOW(), fine = ? WHERE id = ?");
        $stmt->execute([$fine, $issue_id]);

        // Update books qty
        $update = $pdo->prepare("UPDATE books SET available_qty = available_qty + 1 WHERE id = ?");
        $update->execute([$book_id]);

        $pdo->commit();
        $message = '<div class="alert alert-success border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-check-circle me-2"></i>Book returned successfully!</div>';
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = '<div class="alert alert-danger border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-exclamation-circle me-2"></i>Error returning book.</div>';
    }
}

// Filter by User
$filter_user_id = isset($_GET['filter_user_id']) ? clean_input($_GET['filter_user_id']) : '';

// Fetch Users (for both issue form and filter)
$users = $pdo->query("SELECT id, full_name, email FROM users WHERE status = 'active'")->fetchAll();
$books = $pdo->query("SELECT id, title, isbn, available_qty FROM books WHERE available_qty > 0")->fetchAll();

// Fetch Currently Issued Books
$query = "SELECT ib.*, u.full_name, b.title, b.isbn 
          FROM issued_books ib 
          JOIN users u ON ib.user_id = u.id 
          JOIN books b ON ib.book_id = b.id 
          WHERE ib.return_status = 'issued'"; 

$params = [];
if ($filter_user_id) {
    $query .= " AND ib.user_id = ?";
    $params[] = $filter_user_id;
}

$query .= " ORDER BY ib.issue_date ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$issued_list = $stmt->fetchAll();

// Calculate Total Penalty
$total_penalty = 0;
$curr_date = date('Y-m-d');
foreach ($issued_list as $item) {
    if ($curr_date > $item['return_date']) {
        $diff = strtotime($curr_date) - strtotime($item['return_date']);
        $days = floor($diff / (60 * 60 * 24));
        $total_penalty += ($days * 5);
    }
}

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

    /* Form Card - Glow-Glass */
    .glass-form-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 2.5rem;
        border: 2px solid rgba(255, 255, 255, 0.5);
        padding: 2.5rem;
        box-shadow: 0 20px 50px -10px rgba(0, 0, 0, 0.05);
        animation: fadeInUp 1s cubic-bezier(0.22, 1, 0.36, 1);
        transition: all 0.5s ease;
    }

    .glass-form-card:hover {
        border-color: var(--royal-blue);
        background: rgba(255, 255, 255, 0.7);
        box-shadow: 0 30px 60px -15px rgba(30, 58, 138, 0.1);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-header-premium {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        margin-bottom: 2.5rem;
        border-bottom: 1px solid rgba(226, 232, 240, 0.5);
        padding-bottom: 1.5rem;
    }

    .form-icon-premium {
        width: 3.5rem;
        height: 3.5rem;
        background: #eff6ff;
        color: var(--royal-blue);
        border-radius: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        transition: all 0.5s ease;
    }

    .glass-form-card:hover .form-icon-premium {
        background: var(--royal-blue);
        color: white;
        transform: rotate(-10deg) scale(1.1);
    }

    .form-title-premium {
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        font-size: 1.5rem;
        color: var(--royal-blue);
        margin: 0;
    }

    .form-label-premium {
        font-weight: 800;
        color: #475569;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.75rem;
    }

    .form-control-premium {
        background: rgba(255, 255, 255, 0.6);
        border: 2px solid rgba(255, 255, 255, 0.5);
        border-radius: 1.25rem;
        padding: 0.85rem 1.25rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .form-control-premium:focus {
        background: white;
        border-color: var(--royal-blue);
        box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.1);
    }

    .btn-issue {
        background: var(--royal-blue);
        color: white;
        border: none;
        padding: 1.15rem;
        border-radius: 1.25rem;
        font-weight: 800;
        font-size: 1rem;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.3);
    }

    .btn-issue:hover {
        transform: translateY(-5px);
        background: var(--deep-slate);
        color: white;
        box-shadow: 0 15px 30px -5px rgba(15, 23, 42, 0.4);
    }

    /* Table Container - Glow-Glass */
    .circulation-container {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 2.5rem;
        border: 1px solid var(--glass-border);
        padding: 2.5rem;
        box-shadow: 0 20px 50px -10px rgba(0, 0, 0, 0.05);
        animation: fadeInUp 1s cubic-bezier(0.22, 1, 0.36, 1) 0.2s backwards;
    }

    .table-header-premium {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .fine-summary {
        background: #fff1f2;
        color: #f43f5e;
        padding: 0.6rem 1.5rem;
        border-radius: 1rem;
        font-weight: 800;
        font-size: 0.9rem;
        border: 1px solid #fee2e2;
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
        padding: 1rem 1.25rem;
        border: none;
    }

    .premium-table td {
        background: white;
        padding: 1.5rem 1.25rem;
        vertical-align: middle;
        transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
    }

    .premium-table tr td:first-child { border-radius: 1.5rem 0 0 1.5rem; border-left: 1px solid #f1f5f9; }
    .premium-table tr td:last-child { border-radius: 0 1.5rem 1.5rem 0; border-right: 1px solid #f1f5f9; }

    .premium-table tr:hover td {
        background: white;
        transform: translateY(-5px);
        border-color: var(--royal-blue);
        box-shadow: 0 15px 35px -10px rgba(30, 58, 138, 0.15);
    }

    .book-title-cell {
        font-weight: 900;
        color: var(--royal-blue);
        font-size: 1rem;
        margin-bottom: 0.2rem;
    }

    .isbn-subtext {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.75rem;
        color: #94a3b8;
        font-weight: 600;
    }

    .user-cell {
        font-weight: 700;
        color: var(--deep-slate);
    }

    .date-cell {
        font-weight: 700;
        font-size: 0.9rem;
    }

    .date-overdue { color: #f43f5e; }
    .date-normal { color: #64748b; }

    .fine-cell {
        font-weight: 900;
        font-size: 1.1rem;
        color: #f43f5e;
        text-shadow: 0 0 15px rgba(244, 63, 94, 0.2);
    }

    .status-badge-premium {
        padding: 0.45rem 1rem;
        border-radius: 0.85rem;
        font-weight: 800;
        font-size: 0.7rem;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .badge-issued { background: #eff6ff; color: #3b82f6; }
    .badge-overdue { background: #fee2e2; color: #f43f5e; }

    .btn-return-premium {
        background: #ecfdf5;
        color: #10b981;
        border: none;
        padding: 0.6rem 1.25rem;
        border-radius: 1rem;
        font-weight: 800;
        font-size: 0.8rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-return-premium:hover {
        background: #10b981;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.3);
    }

    .filter-select-premium {
        background: rgba(255, 255, 255, 0.8);
        border: 2px solid #e2e8f0;
        border-radius: 1rem;
        padding: 0.5rem 1rem;
        font-weight: 700;
        font-size: 0.85rem;
        color: var(--deep-slate);
        min-width: 200px;
    }

    .btn-filter-premium {
        background: var(--deep-slate);
        color: white;
        border: none;
        padding: 0.5rem 1.25rem;
        border-radius: 1rem;
        font-weight: 800;
        font-size: 0.85rem;
        transition: all 0.3s ease;
    }

    .btn-filter-premium:hover {
        background: var(--royal-blue);
        transform: translateY(-2px);
    }

    .info-box-premium {
        margin-top: 1.5rem;
        padding: 1.25rem;
        background: rgba(248, 250, 252, 0.8);
        border-radius: 1.25rem;
        border: 1px solid #e2e8f0;
        font-size: 0.8rem;
        color: #64748b;
        display: flex;
        gap: 0.75rem;
        align-items: flex-start;
    }

    .info-box-premium i {
        color: var(--royal-blue);
        font-size: 1rem;
        margin-top: 0.1rem;
    }
</style>

<div class="admin-bg">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
</div>

<div class="container">
    <div class="header-section">
        <h1 class="page-title">Issue / Return</h1>
        <p class="page-subtitle">Manage book issuance and returns.</p>
    </div>

    <?php echo $message; ?>

    <div class="row g-5">
        <!-- Issue Book Form -->
        <div class="col-lg-4">
            <div class="glass-form-card">
                <div class="form-header-premium">
                    <div class="form-icon-premium">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h5 class="form-title-premium">Issue New Book</h5>
                </div>
                
                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label-premium">Select User</label>
                        <select name="user_id" class="form-select form-control-premium" required>
                            <option value="">-- Choose User --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?php echo $u['id']; ?>"><?php echo htmlspecialchars($u['full_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label-premium">Select Book</label>
                        <select name="book_id" class="form-select form-control-premium" required>
                            <option value="">-- Choose Book --</option>
                            <?php foreach ($books as $b): ?>
                                <option value="<?php echo $b['id']; ?>">
                                    <?php echo htmlspecialchars($b['title']); ?> (Avail: <?php echo $b['available_qty']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label-premium">Issue Date</label>
                        <input type="date" name="issue_date" class="form-control-premium w-100" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label-premium">Return Date</label>
                        <input type="date" name="return_date" class="form-control-premium w-100" required>
                    </div>
                    <button type="submit" name="issue_book" class="btn-issue w-100 mt-2">
                        <i class="fas fa-paper-plane me-2"></i> Issue Book
                    </button>
                    <div class="info-box-premium">
                        <i class="fas fa-info-circle"></i>
                        <div>Ensure the return date is set appropriately based on the user's borrowing privileges.</div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Issued Books List -->
        <div class="col-lg-8">
            <div class="circulation-container h-100">
                <div class="table-header-premium">
                    <div>
                        <h4 class="fw-bold text-dark m-0" style="font-family: 'Playfair Display', serif;">Currently Issued Books</h4>
                        <div class="fine-summary mt-2">
                            <i class="fas fa-coins me-2"></i>Total Pending Fines: ₹<?php echo $total_penalty; ?>
                        </div>
                    </div>
                    
                    <!-- Filter -->
                    <form method="GET" class="d-flex gap-2">
                        <select name="filter_user_id" class="filter-select-premium">
                            <option value="">All Users</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?php echo $u['id']; ?>" <?php echo ($filter_user_id == $u['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($u['full_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn-filter-premium">Filter</button>
                    </form>
                </div>
                
                <div class="table-responsive">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th width="60">Ref</th>
                                <th>Book Info</th>
                                <th>User</th>
                                <th>Return By</th>
                                <th>Fine</th>
                                <th>Status</th>
                                <th class="text-end">Command</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($issued_list as $item): ?>
                                <?php
                                    // Calculate fine if overdue
                                    $fine = 0;
                                    $today = date('Y-m-d');
                                    $is_overdue = ($today > $item['return_date']);
                                    if ($is_overdue) {
                                        $diff = strtotime($today) - strtotime($item['return_date']);
                                        $days = floor($diff / (60 * 60 * 24));
                                        $fine = $days * 5; // Fine: 5 RS per day
                                    }
                                ?>
                                <tr>
                                    <td class="fw-bold text-muted">#<?php echo $item['id']; ?></td>
                                    <td>
                                        <div class="book-title-cell"><?php echo htmlspecialchars($item['title']); ?></div>
                                        <div class="isbn-subtext">ISBN: <?php echo htmlspecialchars($item['isbn']); ?></div>
                                    </td>
                                    <td class="user-cell"><?php echo htmlspecialchars($item['full_name']); ?></td>
                                    <td>
                                        <div class="date-cell <?php echo $is_overdue ? 'date-overdue' : 'date-normal'; ?>">
                                            <i class="far fa-calendar-alt me-1"></i>
                                            <?php echo date('d M Y', strtotime($item['return_date'])); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($fine > 0): ?>
                                            <span class="fine-cell">₹<?php echo $fine; ?></span>
                                        <?php else: ?>
                                            <span class="text-muted fw-bold">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($is_overdue): ?>
                                            <span class="status-badge-premium badge-overdue"><i class="fas fa-clock"></i> Overdue</span>
                                        <?php else: ?>
                                            <span class="status-badge-premium badge-issued"><i class="fas fa-check"></i> Issued</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <form method="POST">
                                            <input type="hidden" name="issue_id" value="<?php echo $item['id']; ?>">
                                            <input type="hidden" name="fine" value="<?php echo $fine; ?>">
                                            <button type="submit" name="return_book" class="btn-return-premium" onclick="return confirm('Mark as returned? Fine collected: ₹<?php echo $fine; ?>')">
                                                <i class="fas fa-undo-alt"></i> Return
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php if (empty($issued_list)): ?>
                        <div class="text-center py-5 opacity-50">
                            <i class="fas fa-check-circle fa-4x mb-4 text-muted"></i>
                            <h5 class="fw-bold text-muted">All Clear</h5>
                            <p class="text-muted">No books are currently in circulation.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
