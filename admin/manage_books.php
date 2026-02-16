<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
session_start();
check_admin();

$message = '';
$edit_mode = false;
$book_to_edit = [
    'id' => '', 'title' => '', 'author' => '', 'category_id' => '', 'isbn' => '', 'quantity' => '', 'image' => ''
];

// Handle Edit Mode Fetch
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = clean_input($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$id]);
    $book_to_edit = $stmt->fetch();
    if (!$book_to_edit) {
        $edit_mode = false;
        $message = '<div class="alert alert-danger border-0 shadow-sm rounded-4 animate-fade-in">Book not found.</div>';
    }
}

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['save_book'])) {
        $title = clean_input($_POST['title']);
        $author = clean_input($_POST['author']);
        $category_id = clean_input($_POST['category_id']);
        $isbn = clean_input($_POST['isbn']);
        $quantity = clean_input($_POST['quantity']);
        $current_image = $_POST['current_image'] ?? null;
        
        // Image Upload
        $image_path = $current_image; // Default to existing
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "../assets/uploads/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            $file_ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
            $new_filename = uniqid() . '.' . $file_ext;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_path = $new_filename;
            }
        }

        if (isset($_POST['book_id']) && !empty($_POST['book_id'])) {
            // UPDATE
            $id = $_POST['book_id'];
            $old_stmt = $pdo->prepare("SELECT quantity, available_qty FROM books WHERE id = ?");
            $old_stmt->execute([$id]);
            $old_book = $old_stmt->fetch();
            
            $qty_diff = $quantity - $old_book['quantity'];
            $new_available = $old_book['available_qty'] + $qty_diff;

            if ($new_available < 0) $new_available = 0;

            $stmt = $pdo->prepare("UPDATE books SET title = ?, author = ?, category_id = ?, isbn = ?, quantity = ?, available_qty = ?, image = ? WHERE id = ?");
            if ($stmt->execute([$title, $author, $category_id, $isbn, $quantity, $new_available, $image_path, $id])) {
                 $message = '<div class="alert alert-success border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-check-circle me-2"></i>Book updated successfully! <a href="manage_books.php" class="alert-link ms-2">Add New</a></div>';
                 $book_to_edit = ['id' => $id, 'title' => $title, 'author' => $author, 'category_id' => $category_id, 'isbn' => $isbn, 'quantity' => $quantity, 'image' => $image_path];
            } else {
                 $message = '<div class="alert alert-danger border-0 shadow-sm rounded-4 animate-fade-in">Error updating book.</div>';
            }

        } else {
            // INSERT
            $stmt = $pdo->prepare("INSERT INTO books (title, author, category_id, isbn, quantity, available_qty, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$title, $author, $category_id, $isbn, $quantity, $quantity, $image_path])) {
                $message = '<div class="alert alert-success border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-check-circle me-2"></i>Book added successfully!</div>';
            } else {
                $message = '<div class="alert alert-danger border-0 shadow-sm rounded-4 animate-fade-in">Error adding book.</div>';
            }
        }
    }

    if (isset($_POST['delete_book'])) {
        $id = $_POST['book_id'];
        $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
        try {
           if ($stmt->execute([$id])) {
             $message = '<div class="alert alert-success border-0 shadow-sm rounded-4 animate-fade-in"><i class="fas fa-trash-alt me-2"></i>Book deleted successfully!</div>';
           }
        } catch (PDOException $e) {
             $message = '<div class="alert alert-danger border-0 shadow-sm rounded-4 animate-fade-in">Cannot delete book. It might be issued.</div>';
        }
    }
}

// Fetch Categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

// Fetch Books
$books = $pdo->query("SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id ORDER BY b.id DESC")->fetchAll();

include '../includes/header.php';
?>

<style>
    :root {
        --royal-blue: #1e3a8a;
        --deep-slate: #0f172a;
        --accent-gold: #f59e0b;
        --glass-bg: rgba(255, 255, 255, 0.4);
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

    /* Form Container - Glow-Glass */
    .form-container-premium {
        background: rgba(255, 255, 255, 0.45);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 3rem;
        border: 2px solid rgba(255, 255, 255, 0.5);
        padding: 3.5rem;
        margin-bottom: 4rem;
        box-shadow: 0 30px 70px -20px rgba(0, 0, 0, 0.08), 0 0 40px -10px rgba(30, 58, 138, 0.05);
        animation: fadeInUp 1s cubic-bezier(0.22, 1, 0.36, 1);
        transition: all 0.5s ease;
    }

    .form-container-premium:hover {
        border-color: var(--royal-blue);
        background: rgba(255, 255, 255, 0.7);
        box-shadow: 0 30px 70px -20px rgba(30, 58, 138, 0.15);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-header {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 3rem;
    }

    .form-icon {
        width: 4rem;
        height: 4rem;
        background: #eff6ff;
        color: var(--royal-blue);
        border-radius: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .form-container-premium:hover .form-icon {
        background: var(--royal-blue);
        color: white;
        transform: rotate(-10deg) scale(1.1);
    }

    .form-title {
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        font-size: 1.75rem;
        color: var(--royal-blue);
        margin: 0;
    }

    .form-control-glass {
        background: rgba(255, 255, 255, 0.6);
        border: 2px solid rgba(255, 255, 255, 0.5);
        border-radius: 1.25rem;
        padding: 1rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .form-control-glass:focus {
        background: white;
        border-color: var(--royal-blue);
        box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.1);
    }

    .form-label-glass {
        font-weight: 800;
        color: #475569;
        margin-bottom: 0.75rem;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .btn-authorize {
        background: var(--deep-slate);
        color: white;
        border: none;
        padding: 1.25rem;
        border-radius: 1.5rem;
        font-weight: 800;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .btn-authorize:hover {
        transform: translateY(-5px);
        background: var(--royal-blue);
        box-shadow: 0 15px 30px -5px rgba(30, 58, 138, 0.4);
    }

    /* Catalog Container - Glow-Glass */
    .catalog-container {
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 3rem;
        border: 1px solid var(--glass-border);
        padding: 3.5rem;
        margin-bottom: 6rem;
        animation: fadeInUp 1s cubic-bezier(0.22, 1, 0.36, 1) delay-1;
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

    .cover-thumb {
        height: 75px;
        width: 50px;
        object-fit: cover;
        border-radius: 0.75rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .premium-table tr:hover .cover-thumb {
        transform: scale(1.2) rotate(5deg);
    }

    .book-title {
        font-weight: 900;
        color: var(--royal-blue);
        font-size: 1.1rem;
        margin-bottom: 0.2rem;
    }

    .book-author {
        color: #475569;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .badge-premium {
        background: #f1f5f9;
        color: var(--royal-blue);
        padding: 0.5rem 1.25rem;
        border-radius: 1rem;
        font-weight: 800;
        font-size: 0.75rem;
        text-transform: uppercase;
    }

    .inventory-box {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .qty-avail {
        font-weight: 900;
        font-size: 1.15rem;
    }
    .qty-avail.normal { color: #10b981; }
    .qty-avail.low { color: #f43f5e; }

    .qty-total {
        font-size: 0.7rem;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        margin-top: 3px;
    }

    .btn-circle-cmd {
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        border: none;
        text-decoration: none !important;
    }

    .btn-cmd-edit { background: #eff6ff; color: var(--royal-blue); }
    .btn-cmd-edit:hover { background: var(--royal-blue); color: white; transform: rotate(-10deg) scale(1.15); }

    .btn-cmd-delete { background: #fff1f2; color: #f43f5e; }
    .btn-cmd-delete:hover { background: #f43f5e; color: white; transform: rotate(10deg) scale(1.15); }

    .btn-outline-cancel {
        color: #64748b;
        border: 2px solid #e2e8f0;
        padding: 0.6rem 1.5rem;
        border-radius: 1.25rem;
        font-weight: 800;
        font-size: 0.85rem;
        text-decoration: none !important;
        transition: all 0.3s ease;
    }

    .btn-outline-cancel:hover { background: #f1f5f9; color: var(--deep-slate); }
</style>

<div class="admin-bg">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
</div>

<div class="container">
    <div class="header-section">
        <h1 class="page-title">Manage Books</h1>
        <p class="page-subtitle">Add, edit, or remove books from the library.</p>
    </div>

    <?php echo $message; ?>

    <!-- Control Center Glow-Glass Form -->
    <div class="form-container-premium">
        <div class="form-header">
            <div class="form-icon">
                <i class="fas fa-<?php echo $edit_mode ? 'edit' : 'plus'; ?>"></i>
            </div>
            <h2 class="form-title"><?php echo $edit_mode ? 'Edit Book' : 'Add New Book'; ?></h2>
            <?php if ($edit_mode): ?> 
                <a href="manage_books.php" class="btn-outline-cancel ms-auto"><i class="fas fa-times me-2"></i>Cancel Edit</a> 
            <?php endif; ?>
        </div>
        
        <form method="POST" enctype="multipart/form-data" class="row g-4">
            <input type="hidden" name="book_id" value="<?php echo $book_to_edit['id']; ?>">
            <input type="hidden" name="current_image" value="<?php echo $book_to_edit['image']; ?>">
            
            <div class="col-md-6">
                <label class="form-label-glass">Title</label>
                <input type="text" name="title" class="form-control-glass w-100" value="<?php echo htmlspecialchars($book_to_edit['title']); ?>" required placeholder="Enter book title">
            </div>
            <div class="col-md-6">
                <label class="form-label-glass">Author</label>
                <input type="text" name="author" class="form-control-glass w-100" value="<?php echo htmlspecialchars($book_to_edit['author']); ?>" required placeholder="Enter author name">
            </div>
            <div class="col-md-4">
                <label class="form-label-glass">Category</label>
                <select name="category_id" class="form-select form-control-glass" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($book_to_edit['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label-glass">ISBN</label>
                <input type="text" name="isbn" class="form-control-glass w-100" value="<?php echo htmlspecialchars($book_to_edit['isbn']); ?>" required placeholder="ISBN Number">
            </div>

            <div class="col-md-4">
                <label class="form-label-glass">Quantity</label>
                <input type="number" name="quantity" class="form-control-glass w-100" value="<?php echo htmlspecialchars($book_to_edit['quantity']); ?>" required placeholder="Total copies">
            </div>
            <div class="col-12">
                <label class="form-label-glass">Cover Image</label>
                <input type="file" name="image" class="form-control-glass w-100" accept="image/*">
                <?php if ($edit_mode && $book_to_edit['image']): ?>
                    <div class="mt-3 text-primary small fw-bold"><i class="fas fa-image me-2"></i>Current Image: <?php echo $book_to_edit['image']; ?></div>
                <?php else: ?>
                    <div class="mt-3 text-muted small"><i class="fas fa-info-circle me-2"></i>Recommended size: 300x450px. Formats: jpg, png.</div>
                <?php endif; ?>
            </div>
            <div class="col-12 text-end">
                <button type="submit" name="save_book" class="btn-authorize w-100">
                    <i class="fas fa-save me-2"></i> <?php echo $edit_mode ? 'Update Book Details' : 'Save New Book'; ?>
                </button>
            </div>
        </form>
    </div>

    <!-- Repository Catalog Glow-Glass -->
    <div class="catalog-container">
        <div class="d-flex align-items-center justify-content-between mb-5">
            <h3 class="form-title" style="font-size: 1.5rem;"><i class="fas fa-book-open text-gold me-3"></i>Library Catalog</h3>
            <span class="badge bg-white text-primary border border-primary px-4 py-2 rounded-pill fw-bold"><?php echo count($books); ?> Total Books</span>
        </div>

        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th width="70">ID</th>
                        <th width="100">Cover</th>
                        <th>Book Details</th>
                        <th>Category</th>
                        <th>Inventory</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td class="fw-bold text-muted">#<?php echo $book['id']; ?></td>
                            <td>
                                <?php if ($book['image']): ?>
                                    <img src="../assets/uploads/<?php echo $book['image']; ?>" alt="Cover" class="cover-thumb">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted small" style="height: 75px; width: 50px;">N/A</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="book-title"><?php echo htmlspecialchars($book['title']); ?></div>
                                <div class="book-author"><?php echo htmlspecialchars($book['author']); ?></div>
                                <div class="small fw-bold mt-1" style="color: #94a3b8; font-family: 'JetBrains Mono', monospace; font-size: 0.7rem;">ISBN: <?php echo htmlspecialchars($book['isbn']); ?></div>
                            </td>
                            <td><span class="badge-premium"><?php echo htmlspecialchars($book['category_name']); ?></span></td>
                            <td>
                                <div class="inventory-box">
                                    <div class="qty-avail <?php echo $book['available_qty'] > 0 ? 'normal' : 'low'; ?>">
                                        <?php echo $book['available_qty']; ?> Available
                                    </div>
                                    <div class="qty-total">of <?php echo $book['quantity']; ?> Total</div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-3">
                                    <a href="manage_books.php?edit=<?php echo $book['id']; ?>" class="btn-circle-cmd btn-cmd-edit" title="Edit Book"><i class="fas fa-edit"></i></a>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this book? This action cannot be undone.');">
                                        <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                                        <button type="submit" name="delete_book" class="btn-circle-cmd btn-cmd-delete" title="Delete Book"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (empty($books)): ?>
                <div class="text-center py-5 opacity-50">
                    <i class="fas fa-book-open fa-4x mb-4 text-muted"></i>
                    <h5 class="fw-bold text-muted">No books found</h5>
                    <p class="text-muted">No books are currently in the catalog.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
