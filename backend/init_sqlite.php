<?php
// init_sqlite.php - Create SQLite tables and seed users if they don't exist
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

try {
    // Enable foreign key support
    $pdo->exec('PRAGMA foreign_keys = ON');

    // Create users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY,
        name TEXT NOT NULL,
        email TEXT NOT NULL
    )");

    // Create messages table
    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        sender_id INTEGER NOT NULL,
        receiver_id INTEGER NOT NULL,
        message TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    // Insert seed users (ignore if already present)
    $stmt = $pdo->prepare('INSERT OR IGNORE INTO users (id, name, email) VALUES (1, "Alice", "alice@test.com"), (2, "Bob", "bob@test.com")');
    $stmt->execute();

    echo json_encode(['success' => true, 'message' => 'SQLite database initialized']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Initialization failed', 'details' => $e->getMessage()]);
}
?>
