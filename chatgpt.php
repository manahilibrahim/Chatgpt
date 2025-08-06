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

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    $message = trim($input['message'] ?? '');
    $conversation_id = $input['conversation_id'] ?? null;
    
    if (empty($message)) {
        echo json_encode(['success' => false, 'error' => 'Message is required']);
        exit();
    }

    $pdo = getDBConnection();
    
    // Create new conversation if none exists
    if (!$conversation_id) {
        $stmt = $pdo->prepare("INSERT INTO conversations (user_id, title) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], substr($message, 0, 50) . '...']);
        $conversation_id = $pdo->lastInsertId();
    } else {
        // Verify conversation belongs to user
        $stmt = $pdo->prepare("SELECT id FROM conversations WHERE id = ? AND user_id = ?");
        $stmt->execute([$conversation_id, $_SESSION['user_id']]);
        if (!$stmt->fetch()) {
            echo json_encode(['success' => false, 'error' => 'Invalid conversation']);
            exit();
        }
    }

    // Save user message
    $stmt = $pdo->prepare("INSERT INTO messages (conversation_id, role, content) VALUES (?, 'user', ?)");
    $stmt->execute([$conversation_id, $message]);

    // Get conversation history for context
    $stmt = $pdo->prepare("SELECT role, content FROM messages WHERE conversation_id = ? ORDER BY created_at ASC");
    $stmt->execute([$conversation_id]);
    $history = $stmt->fetchAll();

    // Call Gemini API
    $apiKey = GEMINI_API_KEY;
    $userMessage = $message;
    
    // Debug: Log API key (first 10 characters for security)
    error_log("API Key (first 10 chars): " . substr($apiKey, 0, 10) . "...");
    error_log("User message: " . $userMessage);

    $body = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $userMessage]
                ]
            ]
        ]
    ];

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . $apiKey,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS => json_encode($body),
        CURLOPT_TIMEOUT => 60,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    // Debug: Log response details
    error_log("HTTP Code: " . $http_code);
    error_log("cURL Error: " . ($error ?: 'None'));
    error_log("API Response: " . substr($response, 0, 500) . "...");

    if ($error) {
        echo json_encode(['success' => false, 'error' => 'cURL Error: ' . $error]);
        exit();
    }

    if ($http_code !== 200) {
        $error_response = json_decode($response, true);
        $error_message = 'HTTP error: ' . $http_code;
        if (isset($error_response['error']['message'])) {
            $error_message .= ' - ' . $error_response['error']['message'];
        }
        echo json_encode(['success' => false, 'error' => $error_message, 'debug_response' => $response]);
        exit();
    }

    $data = json_decode($response, true);
    
    if (!$data || !isset($data['candidates'][0]['content']['parts'][0]['text'])) {
        echo json_encode(['success' => false, 'error' => 'Invalid API response format', 'debug_response' => $response]);
        exit();
    }
    
    $reply = $data['candidates'][0]['content']['parts'][0]['text'];

    // Save assistant response
    $stmt = $pdo->prepare("INSERT INTO messages (conversation_id, role, content) VALUES (?, 'assistant', ?)");
    $stmt->execute([$conversation_id, $reply]);

    echo json_encode([
        'success' => true,
        'response' => $reply,
        'conversation_id' => $conversation_id
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Exception: ' . $e->getMessage()]);
}
?> 