<?php
// Test script to check API functionality
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>API Test Results</h1>";

// Test 1: Check if config.php is accessible
echo "<h2>1. Configuration Test</h2>";
try {
    require_once 'config.php';
    echo "✅ config.php loaded successfully<br>";
    echo "Database Host: " . DB_HOST . "<br>";
    echo "Database Name: " . DB_NAME . "<br>";
    echo "API Key (first 10 chars): " . substr(GEMINI_API_KEY, 0, 10) . "...<br>";
} catch (Exception $e) {
    echo "❌ config.php error: " . $e->getMessage() . "<br>";
}

// Test 2: Database Connection
echo "<h2>2. Database Connection Test</h2>";
try {
    $pdo = getDBConnection();
    echo "✅ Database connection successful<br>";
    
    // Test if tables exist
    $tables = ['users', 'conversations', 'messages'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Table '$table' exists<br>";
        } else {
            echo "❌ Table '$table' does not exist<br>";
        }
    }
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
}

// Test 3: Gemini API Test
echo "<h2>3. Gemini API Test</h2>";
try {
    $apiKey = GEMINI_API_KEY;
    $testMessage = "Hello, this is a test message.";
    
    $body = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $testMessage]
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
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        echo "❌ cURL Error: " . $error . "<br>";
    } elseif ($http_code !== 200) {
        echo "❌ HTTP Error: " . $http_code . "<br>";
        echo "Response: " . substr($response, 0, 200) . "...<br>";
    } else {
        $data = json_decode($response, true);
        if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            echo "✅ Gemini API working correctly<br>";
            echo "Response: " . substr($data['candidates'][0]['content']['parts'][0]['text'], 0, 100) . "...<br>";
        } else {
            echo "❌ Invalid API response format<br>";
        }
    }
} catch (Exception $e) {
    echo "❌ API test failed: " . $e->getMessage() . "<br>";
}

// Test 4: Session Test
echo "<h2>4. Session Test</h2>";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
echo "✅ Session started<br>";
echo "Session ID: " . session_id() . "<br>";

// Test 5: File Permissions
echo "<h2>5. File Permissions Test</h2>";
$files = ['config.php', 'chatgpt.php', 'get_chat.php', 'get_chat_history.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        if (is_readable($file)) {
            echo "✅ $file is readable<br>";
        } else {
            echo "❌ $file is not readable<br>";
        }
    } else {
        echo "❌ $file does not exist<br>";
    }
}

echo "<h2>6. PHP Extensions Test</h2>";
$required_extensions = ['pdo', 'pdo_mysql', 'curl', 'json'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ $ext extension loaded<br>";
    } else {
        echo "❌ $ext extension not loaded<br>";
    }
}

echo "<h2>7. API Endpoints Test</h2>";
echo "To test the actual API endpoints, you need to:<br>";
echo "1. Start a web server (Apache/Nginx)<br>";
echo "2. Access the application through a browser<br>";
echo "3. Login first to get a session<br>";
echo "4. Then test these endpoints:<br>";
echo "- POST /chatgpt.php (send message)<br>";
echo "- POST /get_chat.php (get conversation)<br>";
echo "- POST /get_chat_history.php (get chat history)<br>";

echo "<h2>8. Quick Server Test</h2>";
echo "If you have PHP built-in server, run this command in your terminal:<br>";
echo "<code>php -S localhost:8000</code><br>";
echo "Then visit: <a href='http://localhost:8000' target='_blank'>http://localhost:8000</a><br>";
?> 