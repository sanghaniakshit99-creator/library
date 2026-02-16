<?php
require_once 'config/db.php';
try {
    $pdo->exec("ALTER TABLE books ADD COLUMN image VARCHAR(255) DEFAULT NULL");
    echo "Table altered successfully.";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "Column already exists.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
?>
