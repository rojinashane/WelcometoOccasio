<?php
// ── OCCASIO SUGGESTION BOX API ──
// Place this file at: your-project/api/suggestions.php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// ── DATABASE CONFIG ── change these to match your MySQL setup
// ── DATABASE CONFIG FOR RAILWAY ──
define('DB_HOST', $_ENV['MYSQLHOST']);
define('DB_NAME', $_ENV['MYSQLDATABASE']);
define('DB_USER', $_ENV['MYSQLUSER']);
define('DB_PASS', $_ENV['MYSQLPASSWORD']);
define('DB_PORT', $_ENV['MYSQLPORT']);
// ── READ & VALIDATE INPUT ──
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

$category = trim($data['category'] ?? '');
$message  = trim($data['message']  ?? '');

$allowed_cats = ['Feature', 'Bug', 'Venue', 'General'];

if (empty($message)) {
    http_response_code(400);
    echo json_encode(['error' => 'Message is required']);
    exit;
}

if (!in_array($category, $allowed_cats)) {
    $category = 'General';
}

if (mb_strlen($message) > 500) {
    http_response_code(400);
    echo json_encode(['error' => 'Message too long']);
    exit;
}

// ── CONNECT TO MYSQL ──
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed', 'detail' => $e->getMessage()]);
    exit;
}

// ── INSERT SUGGESTION ──
// No user data stored — fully anonymous
try {
    $stmt = $pdo->prepare("
        INSERT INTO suggestions (category, message, submitted_at)
        VALUES (:category, :message, NOW())
    ");

    $stmt->execute([
        ':category' => $category,
        ':message'  => $message,
    ]);

    http_response_code(201);
    echo json_encode(['success' => true]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save suggestion']);
}