<?php
// Start session and check authentication
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If user is not logged in, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user data from session
$currentUser = [
    'id' => $_SESSION['user_id'],
    'username' => $_SESSION['username'],
    'email' => $_SESSION['email']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChatGPT</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #212121;
            color: #ececf1;
            height: 100vh;
            overflow: hidden;
        }

        .app-container {
            display: flex;
            height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 260px;
            background: #171717;
            border-right: 1px solid #4d4d4f;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .sidebar-header {
            padding: 14px;
            border-bottom: 1px solid #4d4d4f;
        }

        .new-chat-btn {
            width: 100%;
            background: transparent;
            border: 1px solid #4d4d4f;
            color: #ececf1;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }

        .new-chat-btn:hover {
            background: #2a2a2a;
        }

        .chat-history {
            flex: 1;
            padding: 8px;
            overflow-y: auto;
        }

        .chat-item {
            padding: 12px;
            margin: 2px 0;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            color: #c5c5d2;
            transition: background 0.2s;
            position: relative;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .chat-item:hover {
            background: #2a2a2a;
        }

        .chat-item.active {
            background: #343541;
        }

        .chat-item-title {
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .chat-item-actions {
            display: flex;
            gap: 4px;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .chat-item:hover .chat-item-actions {
            opacity: 1;
        }

        .delete-btn, .edit-btn {
            background: transparent;
            border: none;
            color: #8e8ea0;
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
            font-size: 12px;
            transition: all 0.2s;
        }

        .delete-btn:hover {
            background: #565869;
            color: #ff6b6b;
        }

        .edit-btn:hover {
            background: #565869;
            color: #10a37f;
        }

        .sidebar-footer {
            padding: 14px;
            border-top: 1px solid #4d4d4f;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.2s;
            position: relative;
        }

        .user-menu:hover {
            background: #2a2a2a;
        }

        .user-avatar {
            width: 28px;
            height: 28px;
            background: #10a37f;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
        }

        .user-dropdown {
            position: absolute;
            bottom: 100%;
            left: 0;
            right: 0;
            background: #2a2a2a;
            border: 1px solid #4d4d4f;
            border-radius: 6px;
            margin-bottom: 8px;
            display: none;
            z-index: 1000;
        }

        .user-dropdown.show {
            display: block;
        }

        .user-dropdown-item {
            padding: 12px;
            cursor: pointer;
            transition: background 0.2s;
            border-bottom: 1px solid #4d4d4f;
            font-size: 14px;
        }

        .user-dropdown-item:last-child {
            border-bottom: none;
        }

        .user-dropdown-item:hover {
            background: #343541;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #212121;
        }

        .main-header {
            padding: 14px 20px;
            border-bottom: 1px solid #4d4d4f;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .model-selector {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        .dropdown-arrow {
            font-size: 12px;
            color: #8e8ea0;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-btn {
            background: transparent;
            border: none;
            color: #8e8ea0;
            cursor: pointer;
            padding: 8px;
            border-radius: 6px;
            transition: background 0.2s;
        }

        .header-btn:hover {
            background: #2a2a2a;
        }

        /* Chat Area */
        .chat-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 0;
        }

        .welcome-screen {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            text-align: center;
            padding: 20px;
        }

        .welcome-title {
            font-size: 32px;
            font-weight: 400;
            margin-bottom: 60px;
            color: #ececf1;
        }

        .message {
            display: flex;
            padding: 24px 0;
            border-bottom: 1px solid #4d4d4f3d;
        }

        .message.user {
            background: #212121;
        }

        .message.assistant {
            background: #444654;
        }

        .message-content-wrapper {
            max-width: 800px;
            margin: 0 auto;
            width: 100%;
            display: flex;
            gap: 16px;
            padding: 0 20px;
        }

        .message-avatar {
            width: 30px;
            height: 30px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 16px;
        }

        .message.user .message-avatar {
            background: #10a37f;
            color: white;
        }

        .message.assistant .message-avatar {
            background: #19c37d;
            color: white;
        }

        .message-text {
            flex: 1;
            line-height: 1.6;
            color: #ececf1;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        /* Input Area */
        .input-area {
            padding: 20px;
            background: #212121;
        }

        .input-container {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
        }

        .input-wrapper {
            background: #40414f;
            border-radius: 12px;
            border: 1px solid #565869;
            position: relative;
            display: flex;
            align-items: flex-end;
            min-height: 52px;
        }

        .input-wrapper:focus-within {
            border-color: #10a37f;
            box-shadow: 0 0 0 2px rgba(16, 163, 127, 0.1);
        }

        .message-input {
            flex: 1;
            background: transparent;
            border: none;
            color: #ececf1;
            font-size: 16px;
            line-height: 1.5;
            padding: 12px 50px 12px 16px;
            resize: none;
            outline: none;
            max-height: 200px;
            overflow-y: auto;
        }

        .message-input::placeholder {
            color: #8e8ea0;
        }

        .tools-btn {
            position: absolute;
            left: 16px;
            bottom: 12px;
            background: transparent;
            border: none;
            color: #8e8ea0;
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            transition: background 0.2s;
        }

        .tools-btn:hover {
            background: #565869;
        }

        .voice-actions {
            position: absolute;
            right: 12px;
            bottom: 12px;
            display: flex;
            gap: 8px;
        }

        .voice-btn, .send-btn {
            background: transparent;
            border: none;
            color: #8e8ea0;
            cursor: pointer;
            padding: 6px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .voice-btn:hover, .send-btn:hover {
            background: #565869;
        }

        .send-btn {
            background: #10a37f;
            color: white;
            opacity: 0.4;
            pointer-events: none;
        }

        .send-btn.active {
            opacity: 1;
            pointer-events: auto;
        }

        .send-btn.active:hover {
            background: #0d8a6b;
        }

        /* Typing Indicator */
        .typing-indicator {
            display: none;
            padding: 24px 0;
            background: #444654;
            border-bottom: 1px solid #4d4d4f3d;
        }

        .typing-indicator.show {
            display: block;
        }

        .typing-content {
            max-width: 800px;
            margin: 0 auto;
            width: 100%;
            display: flex;
            gap: 16px;
            padding: 0 20px;
        }

        .typing-dots {
            display: flex;
            gap: 4px;
            align-items: center;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            background: #8e8ea0;
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing {
            0%, 60%, 100% {
                opacity: 0.4;
                transform: scale(1);
            }
            30% {
                opacity: 1;
                transform: scale(1.2);
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #565869;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #6f7080;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 240px;
            }
            
            .message-content-wrapper {
                padding: 0 16px;
            }
            
            .input-area {
                padding: 16px;
            }
        }

        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <!-- Main App -->
    <div class="app-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <button class="new-chat-btn" onclick="newChat()">
                    <span>+</span>
                    New chat
                </button>
            </div>
            
            <div class="chat-history" id="chatHistory">
                <!-- Chat history items will be added dynamically -->
            </div>
            
            <div class="sidebar-footer">
                <div class="user-menu" onclick="toggleUserDropdown()">
                    <div class="user-avatar" id="userAvatar"><?= strtoupper(substr($currentUser['username'], 0, 1)) ?></div>
                    <span id="usernameDisplay"><?= htmlspecialchars($currentUser['username']) ?></span>
                    <div class="user-dropdown" id="userDropdown">
                        <div class="user-dropdown-item" onclick="logout()">Logout</div>
                        <div class="user-dropdown-item" onclick="clearAllChats()">Clear all chats</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="main-header">
                <div class="model-selector">
                    <span>ChatGPT</span>
                    <span class="dropdown-arrow">▼</span>
                </div>
                <div class="header-actions">
                    <button class="header-btn">⋯</button>
                </div>
            </div>

            <div class="chat-area">
                <div class="messages-container" id="messagesContainer">
                    <div class="welcome-screen" id="welcomeScreen">
                        <h1 class="welcome-title">What can I help with?</h1>
                    </div>
                </div>

                <div class="typing-indicator" id="typingIndicator">
                    <div class="typing-content">
                        <div class="message-avatar">
                            <span>🤖</span>
                        </div>
                        <div class="typing-dots">
                            <div class="typing-dot"></div>
                            <div class="typing-dot"></div>
                            <div class="typing-dot"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="input-area">
                <div class="input-container">
                    <div class="input-wrapper">
                        <button class="tools-btn">
                            <span>⚡</span>
                            <span>Tools</span>
                        </button>
                        <textarea 
                            class="message-input" 
                            id="messageInput" 
                            placeholder="Ask anything" 
                            rows="1"
                        ></textarea>
                        <div class="voice-actions">
                            <button class="voice-btn">🎤</button>
                            <button class="voice-btn">🎵</button>
                            <button class="send-btn" id="sendBtn">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const GEMINI_API_KEY = 'AIzaSyCqYX93aN6q-eDu1i3I1GTt_vr2AQjV1uw';
        const GEMINI_API_URL = `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=${GEMINI_API_KEY}`;

        // App state
        let currentChatId = null;
        let isLoading = false;

        // DOM elements
        const messageInput = document.getElementById('messageInput');
        const sendBtn = document.getElementById('sendBtn');
        const messagesContainer = document.getElementById('messagesContainer');
        const welcomeScreen = document.getElementById('welcomeScreen');
        const typingIndicator = document.getElementById('typingIndicator');
        const chatHistoryEl = document.getElementById('chatHistory');

        // Initialize app
        document.addEventListener('DOMContentLoaded', function() {
            loadUserChats();
            newChat();
            messageInput.focus();
        });

        function logout() {
            window.location.href = 'login.php?logout=1';
        }

        // Chat management functions
        function loadUserChats() {
            fetch('get_chat_history.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Display chat history
                        chatHistoryEl.innerHTML = '';
                        data.conversations.forEach(chat => {
                            addToChatHistory(chat.title, chat.id);
                        });
                    } else {
                        console.error('Failed to load chat history:', data.error);
                    }
                })
                .catch(error => {
                    console.error('Error loading chat history:', error);
                });
        }

        function newChat() {
            currentChatId = null;
            messagesContainer.innerHTML = '';
            welcomeScreen.classList.remove('hidden');
            messageInput.value = '';
            messageInput.style.height = 'auto';
            sendBtn.classList.remove('active');
            
            // Remove active class from all chat items
            document.querySelectorAll('.chat-item').forEach(item => {
                item.classList.remove('active');
            });
        }

        function addToChatHistory(title, chatId) {
            const chatItem = document.createElement('div');
            chatItem.className = 'chat-item';
            chatItem.setAttribute('data-chat-id', chatId);
            
            chatItem.innerHTML = `
                <div class="chat-item-title">${escapeHtml(title)}</div>
                <div class="chat-item-actions">
                    <button class="edit-btn" onclick="editChatTitle('${chatId}', event)" title="Edit">✏️</button>
                    <button class="delete-btn" onclick="deleteChat('${chatId}', event)" title="Delete">🗑️</button>
                </div>
            `;
            
            chatItem.onclick = (e) => {
                if (!e.target.classList.contains('delete-btn') && !e.target.classList.contains('edit-btn')) {
                    loadChat(chatId);
                }
            };
            
            chatHistoryEl.insertBefore(chatItem, chatHistoryEl.firstChild);
        }

        function loadChat(chatId) {
            fetch(`get_chat.php?conversation_id=${chatId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        currentChatId = chatId;
                        
                        // Clear messages container
                        messagesContainer.innerHTML = '';
                        welcomeScreen.classList.add('hidden');
                        
                        // Display messages
                        data.messages.forEach(msg => {
                            const messageDiv = createMessage(msg.content, msg.role === 'user');
                            messagesContainer.appendChild(messageDiv);
                        });
                        
                        // Update active chat in sidebar
                        document.querySelectorAll('.chat-item').forEach(item => {
                            item.classList.remove('active');
                        });
                        document.querySelector(`[data-chat-id="${chatId}"]`)?.classList.add('active');
                        
                        messagesContainer.scrollTop = messagesContainer.scrollHeight;
                    } else {
                        console.error('Failed to load chat:', data.error);
                    }
                })
                .catch(error => {
                    console.error('Error loading chat:', error);
                });
        }

        function deleteChat(chatId, event) {
            event.stopPropagation();
            
            if (confirm('Are you sure you want to delete this chat?')) {
                fetch('delete_chat.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ conversation_id: chatId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove from sidebar
                        const chatItem = document.querySelector(`[data-chat-id="${chatId}"]`);
                        if (chatItem) {
                            chatItem.remove();
                        }
                        
                        // If this was the current chat, start a new one
                        if (currentChatId === chatId) {
                            newChat();
                        }
                    } else {
                        console.error('Failed to delete chat:', data.error);
                    }
                })
                .catch(error => {
                    console.error('Error deleting chat:', error);
                });
            }
        }

        function editChatTitle(chatId, event) {
            event.stopPropagation();
            
            const newTitle = prompt('Enter new title:');
            
            if (newTitle && newTitle.trim()) {
                // You can implement an API endpoint to update chat title
                // For now, we'll just update the UI
                const titleEl = document.querySelector(`[data-chat-id="${chatId}"] .chat-item-title`);
                if (titleEl) {
                    titleEl.textContent = newTitle.trim();
                }
            }
        }

        function clearAllChats() {
            if (confirm('Are you sure you want to delete all chats? This cannot be undone.')) {
                // You can implement an API endpoint to clear all chats
                chatHistoryEl.innerHTML = '';
                newChat();
            }
        }

        function toggleUserDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('show');
        }

        // Message handling functions
        function createMessage(text, isUser) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${isUser ? 'user' : 'assistant'}`;
            
            messageDiv.innerHTML = `
                <div class="message-content-wrapper">
                    <div class="message-avatar">
                        ${isUser ? '<span><?= strtoupper(substr($currentUser['username'], 0, 1)) ?></span>' : '<span>🤖</span>'}
                    </div>
                    <div class="message-text">${escapeHtml(text)}</div>
                </div>
            `;
            
            return messageDiv;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML.replace(/\n/g, '<br>');
        }

        function showTyping() {
            typingIndicator.classList.add('show');
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        function hideTyping() {
            typingIndicator.classList.remove('show');
        }

        // Input handling
        messageInput.addEventListener('input', function() {
            const hasText = this.value.trim().length > 0;
            sendBtn.classList.toggle('active', hasText);
            
            // Auto-resize textarea
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 200) + 'px';
        });

        messageInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                if (this.value.trim() && !isLoading) {
                    sendMessage();
                }
            }
        });

        sendBtn.addEventListener('click', function() {
            if (messageInput.value.trim() && !isLoading) {
                sendMessage();
            }
        });

        async function sendMessage() {
            const message = messageInput.value.trim();
            if (!message || isLoading) return;

            isLoading = true;
            messageInput.value = '';
            messageInput.style.height = 'auto';
            sendBtn.classList.remove('active');

            // Hide welcome screen
            welcomeScreen.classList.add('hidden');

            // Add user message
            const userMessageDiv = createMessage(message, true);
            messagesContainer.appendChild(userMessageDiv);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;

            // Show typing indicator
            showTyping();

            try {
                // Call Gemini API directly
                const response = await fetch(GEMINI_API_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        contents: [{
                            parts: [{
                                text: message
                            }]
                        }],
                        generationConfig: {
                            temperature: 0.9,
                            topK: 1,
                            topP: 1,
                            maxOutputTokens: 2048,
                        }
                    })
                });

                const data = await response.json();
                hideTyping();

                if (response.ok && data.candidates && data.candidates[0]) {
                    const aiResponse = data.candidates[0].content.parts[0].text;
                    
                    // Add assistant message
                    const assistantMessageDiv = createMessage(aiResponse, false);
                    messagesContainer.appendChild(assistantMessageDiv);
                    
                    // Save conversation to database (if needed)
                    await saveConversationToDatabase(message, aiResponse);
                    
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                } else {
                    console.error('Gemini API Error:', data);
                    // Show error message
                    const errorMessageDiv = createMessage('Sorry, I encountered an error. Please try again.', false);
                    messagesContainer.appendChild(errorMessageDiv);
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                }
            } catch (error) {
                hideTyping();
                console.error('Error sending message:', error);
                
                // Show error message
                const errorMessageDiv = createMessage('Sorry, I encountered an error. Please try again.', false);
                messagesContainer.appendChild(errorMessageDiv);
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }

            isLoading = false;
        }

        // Add this helper function to save conversations (optional)
        async function saveConversationToDatabase(userMessage, aiResponse) {
            try {
                const response = await fetch('save_conversation.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        user_message: userMessage,
                        ai_response: aiResponse,
                        conversation_id: currentChatId
                    })
                });
                
                const data = await response.json();
                
                if (data.success && !currentChatId) {
                    currentChatId = data.conversation_id;
                    addToChatHistory(userMessage.substring(0, 50) + '...', data.conversation_id);
                }
            } catch (error) {
                console.error('Error saving conversation:', error);
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.user-menu')) {
                document.getElementById('userDropdown').classList.remove('show');
            }
        });
    </script>
</body>
</html>