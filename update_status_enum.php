<?php
require_once 'config/db.php';

try {
    echo "Updating database schema for approval workflow...\n";
    
    // Modify issued_books return_status enum
    // Current: ENUM('issued', 'returned')
    // New: ENUM('pending', 'issued', 'returned', 'rejected', 'canceled')
    
    $sql = "ALTER TABLE issued_books MODIFY COLUMN return_status ENUM('pending', 'issued', 'returned', 'rejected', 'canceled') DEFAULT 'pending'";
    
    $pdo->exec($sql);
    echo "Table 'issued_books' altered successfully.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
