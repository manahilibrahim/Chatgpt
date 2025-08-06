# Manahil ChatGPT Application

A modern ChatGPT-like application built with PHP, MySQL, and JavaScript, featuring user authentication and chat history management.

## Features

### 🔐 User Authentication
- User registration and login system
- Secure password hashing
- Session-based authentication
- User-specific chat history

### 💬 Chat Functionality
- Real-time chat with Google Gemini AI
- Message history persistence
- Conversation management
- Modern ChatGPT-like interface

### 📱 User Interface
- Responsive design
- Dark theme
- Sidebar with chat history
- User dropdown menu
- Delete chat functionality

### 🗄️ Database Features
- User accounts storage
- Conversation management
- Message history
- Automatic database initialization

## File Structure

```
chatgptmanahil/
├── index.php          # Main chat interface (requires login)
├── login.php          # Login and registration page
├── config.php         # Database and API configuration
├── auth.php           # Authentication helper functions
├── chatgpt.php        # AI chat processing endpoint
├── get_chat_history.php # Fetch user's chat history
├── get_chat.php       # Fetch specific chat conversation
├── delete_chat.php    # Delete chat conversation
└── README.md          # This file
```

## Database Tables

### Users Table
- `id` - Primary key
- `username` - Unique username
- `email` - Unique email address
- `password_hash` - Hashed password
- `created_at` - Account creation timestamp

### Conversations Table
- `id` - Primary key
- `user_id` - Foreign key to users table
- `title` - Conversation title (first message preview)
- `created_at` - Conversation creation timestamp

### Messages Table
- `id` - Primary key
- `conversation_id` - Foreign key to conversations table
- `role` - 'user' or 'assistant'
- `content` - Message content
- `created_at` - Message timestamp

## Setup Instructions

1. **Database Configuration**
   - Update database credentials in `config.php`
   - The application will automatically create required tables

2. **API Configuration**
   - Add your Google Gemini API key in `config.php`
   - The API key is already configured in the current setup

3. **Web Server**
   - Upload files to your web server
   - Ensure PHP has MySQL/PDO extensions enabled
   - Make sure sessions are enabled

4. **Access**
   - Navigate to `login.php` to create an account
   - After login, you'll be redirected to `index.php`

## Usage

1. **Registration/Login**
   - Visit `login.php`
   - Create a new account or login with existing credentials

2. **Starting a Chat**
   - Click "New chat" button in the sidebar
   - Type your message and press Enter or click Send

3. **Managing Chats**
   - View all your conversations in the sidebar
   - Click on any conversation to load it
   - Hover over conversations to see delete button
   - Click the × button to delete a conversation

4. **User Menu**
   - Click on your username in the bottom-left
   - Select "Logout" to sign out

## Security Features

- Password hashing using PHP's `password_hash()`
- Session-based authentication
- SQL injection prevention with prepared statements
- User-specific data isolation
- Input validation and sanitization

## API Integration

The application uses Google Gemini AI API for chat responses. The API key is configured in `config.php` and the integration is handled in `chatgpt.php`.

## Browser Compatibility

- Modern browsers with ES6+ support
- Responsive design for mobile devices
- Dark theme optimized for readability

## Troubleshooting

1. **Database Connection Issues**
   - Check database credentials in `config.php`
   - Ensure MySQL server is running
   - Verify database exists

2. **API Errors**
   - Check Gemini API key in `config.php`
   - Verify API quota and limits
   - Check network connectivity

3. **Session Issues**
   - Ensure PHP sessions are enabled
   - Check file permissions for session storage
   - Verify cookie settings

## Support

For issues or questions, check the error logs and ensure all requirements are met. The application includes comprehensive error handling and debugging information. 