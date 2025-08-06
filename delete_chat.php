<?php
// Start session before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'User not authenticated']);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$conversation_id = $input['conversation_id'] ?? null;

if (!$conversation_id) {
    echo json_encode(['success' => false, 'error' => 'Conversation ID is required']);
    exit();
}

try {
    $pdo = getDBConnection();
    
    // Verify conversation belongs to user
    $stmt = $pdo->prepare("SELECT id FROM conversations WHERE id = ? AND user_id = ?");
    $stmt->execute([$conversation_id, $_SESSION['user_id']]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'error' => 'Conversation not found or access denied']);
        exit();
    }
    
    // Delete conversation (messages will be deleted automatically due to CASCADE)
    $stmt = $pdo->prepare("DELETE FROM conversations WHERE id = ? AND user_id = ?");
    $stmt->execute([$conversation_id, $_SESSION['user_id']]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Conversation deleted successfully'
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Exception: ' . $e->getMessage()]);
}
?> 