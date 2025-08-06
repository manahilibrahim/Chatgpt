<?php
// Start session before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit();
}

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['user_message']) || !isset($input['ai_response'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
    exit();
}

require_once 'config.php';

try {
    $pdo = getDBConnection();
    
    $user_id = $_SESSION['user_id'];
    $user_message = $input['user_message'];
    $ai_response = $input['ai_response'];
    $conversation_id = $input['conversation_id'] ?? null;
    
    // If no conversation_id, create a new conversation
    if (!$conversation_id) {
        $title = substr($user_message, 0, 50) . '...';
        $stmt = $pdo->prepare("INSERT INTO conversations (user_id, title) VALUES (?, ?)");
        $stmt->execute([$user_id, $title]);
        $conversation_id = $pdo->lastInsertId();
    }
    
    // Save user message
    $stmt = $pdo->prepare("INSERT INTO messages (conversation_id, role, content) VALUES (?, 'user', ?)");
    $stmt->execute([$conversation_id, $user_message]);
    
    // Save AI response
    $stmt = $pdo->prepare("INSERT INTO messages (conversation_id, role, content) VALUES (?, 'assistant', ?)");
    $stmt->execute([$conversation_id, $ai_response]);
    
    echo json_encode([
        'success' => true,
        'conversation_id' => $conversation_id
    ]);
    
} catch (Exception $e) {
    error_log("Error saving conversation: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
?> 