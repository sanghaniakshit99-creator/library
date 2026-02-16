<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? clean_input($_GET['category']) : '';

// Fetch categories for filter
$cat_stmt = $pdo->query("SELECT * FROM categories WHERE status = 1");
$categories = $cat_stmt->fetchAll();

// Build query
$query = "SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category_filter) {
    $query .= " AND b.category_id = ?";
    $params[] = $category_filter;
}

$query .= " ORDER BY b.id DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$books = $stmt->fetchAll();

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
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%) !important;
        min-height: 100vh;
        font-family: 'Inter', sans-serif;
    }

    .catalog-header {
        position: relative;
        padding: 4rem 0;
        text-align: center;
        margin-bottom: 3rem;
        background: radial-gradient(circle at top right, rgba(37, 99, 235, 0.05), transparent 40%);
    }

    .catalog-header h2 {
        font-size: 3.5rem;
        font-weight: 800;
        letter-spacing: -0.025em;
        background: linear-gradient(135deg, var(--deep-slate) 0%, var(--royal-blue) 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        margin-bottom: 1rem;
    }

    .search-container {
        background: var(--glass-bg);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid var(--glass-border);
        border-radius: 2rem;
        padding: 0.75rem 1.5rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        max-width: 800px;
        margin: 0 auto;
        transition: all 0.3s ease;
    }

    .search-container:focus-within {
        transform: translateY(-2px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        background: rgba(255, 255, 255, 0.9);
    }

    .search-input {
        border: none;
        background: transparent;
        width: 100%;
        padding: 0.5rem;
        font-size: 1.1rem;
        color: var(--deep-slate);
        outline: none;
    }

    .search-input::placeholder {
        color: #94a3b8;
    }

    .search-select {
        border: none;
        background: transparent;
        color: var(--royal-blue);
        font-weight: 600;
        padding-right: 2rem;
        cursor: pointer;
        outline: none;
    }

    .book-card {
        background: var(--glass-bg);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid var(--glass-border);
        border-radius: 1.5rem;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .book-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        background: rgba(255, 255, 255, 0.9);
    }

    .book-cover-wrapper {
        height: 280px;
        overflow: hidden;
        position: relative;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .book-cover {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.5s ease;
        padding: 1rem;
    }

    .book-card:hover .book-cover {
        transform: scale(1.05);
    }

    .book-badge {
        position: absolute;
        top: 1.25rem;
        right: 1.25rem;
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        z-index: 10;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .badge-available { background: rgba(34, 197, 94, 0.1); color: #166534; backdrop-filter: blur(4px); }
    .badge-out { background: rgba(239, 68, 68, 0.1); color: #991b1b; backdrop-filter: blur(4px); }

    .book-info {
        padding: 1.75rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .book-category {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--royal-blue);
        letter-spacing: 0.1em;
        margin-bottom: 0.5rem;
    }

    .book-title {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--deep-slate);
        line-height: 1.2;
        margin-bottom: 0.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-author {
        color: #64748b;
        font-weight: 500;
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
    }

    .book-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1.25rem;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
        font-size: 0.85rem;
        color: #94a3b8;
        margin-bottom: 1.5rem;
    }

    .btn-reserve {
        background: linear-gradient(135deg, var(--royal-blue) 0%, #1e40af 100%);
        color: white;
        padding: 0.9rem 1.5rem;
        border-radius: 1rem;
        font-weight: 700;
        transition: all 0.3s ease;
        border: none;
        width: 100%;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        text-decoration: none;
    }

    .btn-reserve:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4);
        background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 100%);
        color: white;
    }

    .btn-reserve:disabled {
        background: #e2e8f0;
        color: #94a3b8;
        cursor: not-allowed;
    }

    /* Animations */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-up {
        animation: fadeInUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
</style>

<div class="container py-5">
    <!-- Header Section -->
    <div class="catalog-header animate-up">
        <h2 class="mb-3">Explore Our Collection</h2>
        <p class="text-muted mb-5 max-w-2xl mx-auto lead">Your portal to wisdom. Browse through thousands of curated titles across all disciplines.</p>
        
        <form method="GET" class="search-container d-flex align-items-center">
            <div class="flex-grow-1">
                <input type="text" name="search" class="search-input" placeholder="Search by title, author, or ISBN..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="px-3 border-start border-2 opacity-25" style="height: 24px;"></div>
            <div>
                <select name="category" class="search-select form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($category_filter == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="ms-3 btn btn-primary rounded-pill px-4 py-2 fw-bold">
                <i class="fas fa-search me-2"></i> SEARCH
            </button>
        </form>
    </div>

    <!-- Results Section -->
    <div class="row g-4 mb-5">
        <?php if (count($books) > 0): ?>
            <?php foreach ($books as $index => $book): ?>
                <div class="col-md-6 col-lg-4 animate-up" style="animation-delay: <?php echo ($index % 6) * 0.1; ?>s">
                    <div class="book-card">
                        <?php if ($book['available_qty'] > 0): ?>
                            <span class="book-badge badge-available"><i class="fas fa-check-circle me-1"></i> Available</span>
                        <?php else: ?>
                            <span class="book-badge badge-out"><i class="fas fa-times-circle me-1"></i> Out of Stock</span>
                        <?php endif; ?>

                        <div class="book-cover-wrapper">
                            <?php if ($book['image']): ?>
                                <img src="assets/uploads/<?php echo $book['image']; ?>" class="book-cover" alt="Cover">
                            <?php else: ?>
                                <div class="text-center text-muted opacity-25">
                                    <i class="fas fa-book-open fa-4x mb-2"></i>
                                    <p class="small fw-bold">NO COVER</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="book-info">
                            <span class="book-category"><?php echo htmlspecialchars($book['category_name'] ?: 'General'); ?></span>
                            <h5 class="book-title" title="<?php echo htmlspecialchars($book['title']); ?>">
                                <?php echo htmlspecialchars($book['title']); ?>
                            </h5>
                            <p class="book-author">by <?php echo htmlspecialchars($book['author']); ?></p>
                            
                            <div class="book-meta">
                                <span><i class="fas fa-fingerprint me-1"></i> <?php echo htmlspecialchars($book['isbn']); ?></span>
                                <span><i class="fas fa-layer-group me-1"></i> <?php echo $book['available_qty']; ?> available</span>
                            </div>

                            <div class="mt-auto">
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <?php if ($book['available_qty'] > 0): ?>
                                        <a href="reserve.php?book_id=<?php echo $book['id']; ?>" class="btn-reserve d-block text-center">BORROW THIS BOOK</a>
                                    <?php else: ?>
                                        <button class="btn-reserve" disabled>CURRENTLY UNAVAILABLE</button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <a href="login.php" class="btn-reserve d-block text-center">SIGN IN TO BORROW</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 py-5 text-center animate-up">
                <div class="py-5">
                    <i class="fas fa-search-minus fa-4x text-muted mb-4 opacity-25"></i>
                    <h3 class="fw-bold text-dark">No matches found</h3>
                    <p class="text-muted">We couldn't find any books matching your criteria. Try different keywords or browse all categories.</p>
                    <a href="books.php" class="btn btn-outline-primary mt-3 px-4 rounded-pill">View All Books</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
