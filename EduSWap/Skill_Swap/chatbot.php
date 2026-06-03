<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? $_SESSION['username'] : 'Guest';
// $email = $isLoggedIn ? $_SESSION['email'] : '';
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <title>AmtBot - Your Personal AI Assistant</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" href="./88bc6e9b5_logo.png" type="image/x-icon">
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <!-- Animate.css for animations -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  
  <style>
    :root {
      --primary-color: #0d6efd;
      --primary-hover: #0b5ed7;
      --sidebar-width: 280px;
      --chat-width: calc(100% - var(--sidebar-width));
      --user-msg-bg: #0d6efd;
      --user-msg-color: #fff;
      --bot-msg-bg: #f8f9fa;
      --bot-msg-color: #212529;
      --border-color: #dee2e6;
      --success-color: #198754;
      --warning-color: #ffc107;
    }
    
    [data-bs-theme="dark"] {
      --primary-color: #0d6efd;
      --primary-hover: #3d8bfd;
      --user-msg-bg: #0d6efd;
      --user-msg-color: #fff;
      --bot-msg-bg: #2d3748;
      --bot-msg-color: #e2e8f0;
      --border-color: #4a5568;
      --success-color: #198754;
      --warning-color: #ffc107;
    }
    
    body {
      min-height: 100vh;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      overflow-x: hidden;
      transition: all 0.3s ease;
    }
    
    .main-container {
      display: flex;
      height: 100vh;
      max-width: 1400px;
      margin: 0 auto;
      background: var(--bs-body-bg);
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      border-radius: 15px;
      overflow: hidden;
      margin-top: 20px;
      margin-bottom: 20px;
    }
    
    /* Sidebar Styles */
    .sidebar {
      width: var(--sidebar-width);
      background: linear-gradient(180deg, var(--primary-color), #4f46e5);
      color: white;
      padding: 20px;
      display: flex;
      flex-direction: column;
      position: relative;
      overflow-y: auto;
      z-index: 100;
    }
    
    .sidebar-header {
      text-align: center;
      padding-bottom: 20px;
      border-bottom: 2px solid rgba(255,255,255,0.2);
      margin-bottom: 20px;
    }
    
    .sidebar-header .logo {
      font-size: 2.5rem;
      margin-bottom: 10px;
      animation: bounce 2s infinite;
    }
    
    .sidebar-menu {
      flex: 1;
    }
    
    .menu-item {
      padding: 12px 15px;
      margin: 8px 0;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 0.95rem;
    }
    
    .menu-item:hover {
      background: rgba(255,255,255,0.15);
      transform: translateX(5px);
    }
    
    .menu-item.active {
      background: rgba(255,255,255,0.25);
      font-weight: 600;
    }
    
    .menu-item i {
      font-size: 1.2rem;
      width: 24px;
      text-align: center;
    }
    
    .sidebar-footer {
      padding-top: 20px;
      border-top: 2px solid rgba(255,255,255,0.2);
      font-size: 0.85rem;
      opacity: 0.8;
    }
    
    /* Chat Area Styles */
    .chat-area {
      flex: 1;
      display: flex;
      flex-direction: column;
      max-width: var(--chat-width);
    }
    
    .chat-header {
      padding: 15px 20px;
      background: var(--bs-body-bg);
      border-bottom: 1px solid var(--border-color);
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      z-index: 10;
    }
    
    .chat-icon {
      font-size: 1.8rem;
      margin-right: 10px;
      color: var(--primary-color);
    }
    
    .user-info-badge {
      background: linear-gradient(135deg, var(--primary-color), #6f42c1);
      color: white;
      padding: 8px 15px;
      border-radius: 50px;
      font-size: 0.85rem;
      display: flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .messages-container {
      flex: 1;
      overflow-y: auto;
      padding: 20px;
      background: var(--bs-body-bg);
      scroll-behavior: smooth;
    }
    
    .message {
      max-width: 70%;
      margin-bottom: 15px;
      padding: 12px 16px;
      border-radius: 15px;
      word-wrap: break-word;
      animation: fadeInUp 0.4s ease;
      font-size: 0.95rem;
      line-height: 1.5;
      position: relative;
    }
    
    .user-message {
      background-color: var(--user-msg-bg);
      color: var(--user-msg-color);
      margin-left: auto;
      border-bottom-right-radius: 5px;
      box-shadow: 0 3px 10px rgba(13, 110, 253, 0.2);
    }
    
    .bot-message {
      background-color: var(--bot-msg-bg);
      color: var(--bot-msg-color);
      margin-right: auto;
      border-bottom-left-radius: 5px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
    }
    
    .typing-indicator {
      display: inline-block;
      padding: 12px 16px;
      background-color: var(--bot-msg-bg);
      color: var(--bot-msg-color);
      border-radius: 15px;
      border-bottom-left-radius: 5px;
      margin-bottom: 15px;
      animation: pulse 1.5s infinite;
    }
    
    .typing-dots {
      display: inline-flex;
      align-items: center;
    }
    
    .typing-dots span {
      height: 8px;
      width: 8px;
      margin: 0 3px;
      background-color: #6c757d;
      border-radius: 50%;
      display: inline-block;
      animation: typing 1.4s infinite both;
    }
    
    .input-container {
      padding: 15px 20px;
      background: var(--bs-body-bg);
      border-top: 1px solid var(--border-color);
      box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
    }
    
    .input-group {
      border-radius: 12px;
      overflow: hidden;
      border: 1px solid var(--border-color);
      transition: all 0.3s ease;
    }
    
    .input-group:focus-within {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.25);
    }
    
    /* Animations */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    @keyframes typing {
      0%, 60%, 100% { transform: translateY(0); }
      30% { transform: translateY(-5px); }
    }
    
    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
      40% {transform: translateY(-10px);}
      60% {transform: translateY(-5px);}
    }
    
    @keyframes pulse {
      0% { opacity: 1; }
      50% { opacity: 0.7; }
      100% { opacity: 1; }
    }
    
    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(-20px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }
    
    /* Stats Cards */
    .stats-card {
      background: rgba(255,255,255,0.1);
      border-radius: 10px;
      padding: 15px;
      margin: 10px 0;
      animation: slideInRight 0.5s ease;
    }
    
    .stats-card i {
      font-size: 1.5rem;
      margin-bottom: 10px;
    }
    
    .stats-card h6 {
      font-size: 0.9rem;
      opacity: 0.9;
    }
    
    .stats-card .number {
      font-size: 1.5rem;
      font-weight: bold;
    }
    
    /* Responsive Design */
    @media (max-width: 992px) {
      :root {
        --sidebar-width: 250px;
      }
      
      .main-container {
        margin: 10px;
        height: calc(100vh - 20px);
      }
    }
    
    @media (max-width: 768px) {
      .main-container {
        flex-direction: column;
        height: 100vh;
        margin: 0;
        border-radius: 0;
      }
      
      .sidebar {
        width: 100%;
        height: 250px;
        flex-direction: row;
        overflow-x: auto;
        padding: 15px;
      }
      
      .sidebar-header {
        display: none;
      }
      
      .sidebar-menu {
        display: flex;
        gap: 10px;
        flex-wrap: nowrap;
      }
      
      .menu-item {
        flex-direction: column;
        min-width: 80px;
        text-align: center;
        padding: 10px;
      }
      
      .chat-area {
        max-width: 100%;
      }
      
      .message {
        max-width: 85%;
        font-size: 0.9rem;
      }
    }
    
    /* Custom Scrollbar */
    .messages-container::-webkit-scrollbar,
    .sidebar::-webkit-scrollbar {
      width: 6px;
    }
    
    .messages-container::-webkit-scrollbar-track,
    .sidebar::-webkit-scrollbar-track {
      background: green;
    }
    
    .messages-container::-webkit-scrollbar-thumb,
    .sidebar::-webkit-scrollbar-thumb {
      background: green;
      border-radius: 3px;
    }
    
    /* Theme Toggle */
    .theme-toggle {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--bs-tertiary-bg);
      border: none;
      transition: all 0.3s ease;
    }
    
    .theme-toggle:hover {
      transform: rotate(180deg);
    }
    
    /* Quick Actions */
    .quick-action-btn {
      border-radius: 8px;
      padding: 8px 12px;
      font-size: 0.85rem;
      transition: all 0.3s ease;
    }
    
    .quick-action-btn:hover {
      transform: translateY(-2px);
    }
    
    /* Status Badges */
    .status-badge {
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 0.75rem;
    }
  </style>
</head>
<body>
  <div class="container-fluid px-3">
    <div class="main-container animate__animated animate__fadeIn">
      <!-- Vertical Sidebar -->
      <div class="sidebar animate__animated animate__slideInLeft">
        <div class="sidebar-header">
          <div class="logo">
            <i class="bi bi-robot"></i>
          </div>
          <h4 class="fw-bold">EduBot</h4>
          <small>AI Assistant</small>
        </div>
        
        <div class="sidebar-menu">
          <div class="menu-item active" id="menu-chat">
            <i class="bi bi-chat-dots"></i>
            <span>Chat</span>
          </div>
          
          <div class="menu-item" id="menu-stats">
            <i class="bi bi-bar-chart"></i>
            <span>Statistics</span>
          </div>
          
          <div class="menu-item" id="menu-history">
            <i class="bi bi-clock-history"></i>
            <span>History</span>
          </div>
          
        
          <div class="menu-item" id="menu-help">
            <i class="bi bi-question-circle"></i>
            <span>Help</span>
          </div>
          
          <div class="menu-item" id="menu-about">
            <i class="bi bi-info-circle"></i>
            <span>About</span>
          </div>
        </div>
        
        <!-- Stats Section -->
        <div id="stats-section" style="display: none;">
          <div class="stats-card">
            <i class="bi bi-chat-text"></i>
            <div class="number" id="chat-count">0</div>
            <h6>Total Chats</h6>
          </div>
          
          <div class="stats-card">
            <i class="bi bi-clock"></i>
            <div class="number" id="active-time">0</div>
            <h6>Active Time</h6>
          </div>
          
          <div class="stats-card">
            <i class="bi bi-lightning"></i>
            <div class="number" id="response-speed">0.5s</div>
            <h6>Avg Response</h6>
          </div>
        </div>
        
        <!-- Info Section -->
        <div id="info-section" style="display: none;">
          <div class="stats-card">
            <h6><i class="bi bi-cpu me-2"></i>Powered by</h6>
            <p class="mb-0">Google Gemini AI</p>
          </div>
          
          <div class="stats-card">
            <h6><i class="bi bi-code-slash me-2"></i>Built with</h6>
            <p class="mb-0">PHP & JavaScript</p>
          </div>
          
          <div class="stats-card">
            <h6><i class="bi bi-shield-check me-2"></i>Security</h6>
            <p class="mb-0">End-to-End Secure</p>
          </div>
        </div>
        
        <div class="sidebar-footer">
          <div class="text-center">
            <small>EduBot v2.1</small><br>
            <small>© 2026 All rights reserved</small>
          </div>
        </div>
      </div>
      
      <!-- Chat Area -->
      <div class="chat-area">
        <!-- Chat Header -->
        <div class="chat-header">
          <div class="d-flex align-items-center">
            <i class="bi bi-robot chat-icon"></i>
            <div>
              <h5 class="mb-0 fw-bold">EduBot Assistant</h5>
              <small class="text-muted">Ready to help you!</small>
            </div>
          </div>
          
          <div class="d-flex align-items-center gap-3">
            <?php if ($isLoggedIn): ?>
              <div class="user-info-badge">
                <i class="bi bi-person-circle"></i>
                <span><?php echo htmlspecialchars($username); ?></span>
              </div>
              <a href="logout.php" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-box-arrow-right"></i>
              </a>
            <?php else: ?>
              <a href="login.php" class="btn btn-sm btn-primary">
                <i class="bi bi-box-arrow-in-right me-1"></i>
                Login
              </a>
            <?php endif; ?>
            
            <button id="themeToggle" class="btn theme-toggle" title="Toggle theme">
              <i id="sunIcon" class="bi bi-sun-fill text-warning" style="display: none;"></i>
              <i id="moonIcon" class="bi bi-moon-fill text-secondary"></i>
            </button>
          </div>
        </div>
        
        <!-- Messages Container -->
        <div class="messages-container" id="messages">
          <?php if ($isLoggedIn): ?>
            <div class="alert alert-success animate__animated animate__fadeInDown">
              <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div>
                  <strong>Welcome back, <?php echo htmlspecialchars($username); ?>!</strong>
                  <!-- <div class="small">Logged in as: <?php echo htmlspecialchars($email); ?></div> -->
                </div>
              </div>
            </div>
          <?php else: ?>
            <div class="alert alert-warning animate__animated animate__fadeInDown">
              <div class="d-flex align-items-center">
                <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                <div>
                  <strong>Welcome Guest!</strong>
                  <div class="small">
                    <a href="login.php" class="alert-link">Login</a> or 
                    <a href="register.php" class="alert-link">Register</a> for full features.
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>
          
          <!-- Main Welcome Message -->
          <div class="message bot-message animate__animated animate__fadeIn">
            <div class="d-flex align-items-center mb-2">
              <i class="bi bi-robot me-2"></i>
              <strong class="fs-6">EduBot</strong>
              <span class="status-badge bg-success ms-2">
                <i class="bi bi-circle-fill me-1" style="font-size: 6px;"></i>
                Online
              </span>
            </div>
            <div>
              Hello<?php echo $isLoggedIn ? ' ' . htmlspecialchars($username) : ''; ?>! I'm your AI assistant powered by Google's Gemini. How can I help you today?
            </div>
            <div class="mt-3">
              <small class="text-muted">
                <i class="bi bi-lightbulb me-1"></i>
                <strong>Try asking me:</strong>
              </small>
              <div class="d-flex flex-wrap gap-2 mt-2">
                <span class="badge bg-light text-dark quick-suggestion">Weather forecast</span>
                <span class="badge bg-light text-dark quick-suggestion">Programming help</span>
                <span class="badge bg-light text-dark quick-suggestion">Creative writing</span>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Input Area -->
        <div class="input-container">
          <div class="input-group">
            <input 
              type="text" 
              id="prompt" 
              class="form-control border-0 py-3 px-4" 
              placeholder="<?php echo $isLoggedIn ? 'Ask me anything, ' . htmlspecialchars($username) . '...' : 'Type your message here...'; ?>" 
              autocomplete="off"
              aria-label="Type your message"
            >
            <button id="send" class="btn btn-primary px-4">
              <i class="bi bi-send-fill"></i>
              <span class="d-none d-md-inline ms-2">Send</span>
            </button>
            <button id="clear" class="btn btn-outline-secondary px-3" title="Clear conversation">
              <i class="bi bi-trash"></i>
            </button>
          </div>
          
          <!-- Quick Actions -->
          <div class="mt-3 d-flex flex-wrap gap-2 justify-content-center">
            <button class="btn btn-sm btn-outline-primary quick-action-btn quick-action" data-text="Explain AI in simple terms">
              <i class="bi bi-question-circle me-1"></i>AI Basics
            </button>
            <button class="btn btn-sm btn-outline-primary quick-action-btn quick-action" data-text="Write a creative story">
              <i class="bi bi-pencil me-1"></i>Creative
            </button>
            <button class="btn btn-sm btn-outline-primary quick-action-btn quick-action" data-text="Help me with coding">
              <i class="bi bi-code-slash me-1"></i>Code Help
            </button>
            <button class="btn btn-sm btn-outline-primary quick-action-btn quick-action" data-text="Current tech news">
              <i class="bi bi-newspaper me-1"></i>Tech News
            </button>
          </div>
          
          <!-- User Status -->
          <?php if ($isLoggedIn): ?>
            <div class="mt-3 text-center">
              <small class="text-success">
                <i class="bi bi-shield-check me-1"></i>
                ✓ Secure session • <a href="logout.php" class="text-decoration-none">Logout</a>
              </small>
            </div>
          <?php else: ?>
            <div class="mt-3 text-center">
              <small class="text-muted">
                <i class="bi bi-exclamation-circle me-1"></i>
                Guest mode • <a href="login.php" class="text-decoration-none">Login</a> for better experience
              </small>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    
    <!-- Footer -->
    <div class="text-center mt-3 mb-3">
      <small class="text-white">
        <i class="bi bi-c-circle me-1"></i>EduBot AI Assistant • 
        <?php echo $isLoggedIn ? 'User: ' . htmlspecialchars($username) : 'Guest Mode'; ?>
      </small>
    </div>
  </div>

  <!-- Bootstrap JS Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    // DOM Elements
    const messagesEl = document.getElementById('messages');
    const promptEl = document.getElementById('prompt');
    const sendBtn = document.getElementById('send');
    const clearBtn = document.getElementById('clear');
    const themeToggle = document.getElementById('themeToggle');
    const sunIcon = document.getElementById('sunIcon');
    const moonIcon = document.getElementById('moonIcon');
    const htmlElement = document.documentElement;
    const quickActionButtons = document.querySelectorAll('.quick-action');
    const menuItems = document.querySelectorAll('.menu-item');
    const statsSection = document.getElementById('stats-section');
    const infoSection = document.getElementById('info-section');
    const quickSuggestions = document.querySelectorAll('.quick-suggestion');

    // Chat statistics
    let chatCount = 0;
    let startTime = new Date();

    // Initialize
    document.addEventListener('DOMContentLoaded', () => {
      initTheme();
      initSidebar();
      initStats();
      promptEl.focus();
      
      // Animate sidebar menu items
      menuItems.forEach((item, index) => {
        item.style.animationDelay = `${index * 0.1}s`;
      });
      
      // Quick suggestions click handler
      quickSuggestions.forEach(suggestion => {
        suggestion.addEventListener('click', () => {
          promptEl.value = suggestion.textContent + ' ';
          promptEl.focus();
        });
      });
    });

    // Theme Management
    function initTheme() {
      const savedTheme = localStorage.getItem('theme') || 'light';
      htmlElement.setAttribute('data-bs-theme', savedTheme);
      updateThemeIcons(savedTheme);
    }

    function toggleTheme() {
      const currentTheme = htmlElement.getAttribute('data-bs-theme');
      const newTheme = currentTheme === 'light' ? 'dark' : 'light';
      
      htmlElement.setAttribute('data-bs-theme', newTheme);
      localStorage.setItem('theme', newTheme);
      updateThemeIcons(newTheme);
      
      // Add animation
      themeToggle.classList.add('animate__animated', 'animate__rotateIn');
      setTimeout(() => {
        themeToggle.classList.remove('animate__animated', 'animate__rotateIn');
      }, 1000);
    }

    function updateThemeIcons(theme) {
      if (theme === 'dark') {
        sunIcon.style.display = 'inline-block';
        moonIcon.style.display = 'none';
        themeToggle.title = 'Switch to light theme';
      } else {
        sunIcon.style.display = 'none';
        moonIcon.style.display = 'inline-block';
        themeToggle.title = 'Switch to dark theme';
      }
    }

    // Sidebar Menu
    function initSidebar() {
      menuItems.forEach(item => {
        item.addEventListener('click', function() {
          // Remove active class from all items
          menuItems.forEach(i => i.classList.remove('active'));
          
          // Add active class to clicked item
          this.classList.add('active');
          
          // Add animation
          this.classList.add('animate__animated', 'animate__pulse');
          setTimeout(() => {
            this.classList.remove('animate__animated', 'animate__pulse');
          }, 1000);
          
          // Show/hide sections based on selection
          const menuId = this.id;
          statsSection.style.display = 'none';
          infoSection.style.display = 'none';
          
          if (menuId === 'menu-stats') {
            statsSection.style.display = 'block';
            statsSection.classList.add('animate__animated', 'animate__fadeIn');
          } else if (menuId === 'menu-about') {
            infoSection.style.display = 'block';
            infoSection.classList.add('animate__animated', 'animate__fadeIn');
          }
        });
      });
    }

    // Statistics
    function initStats() {
      updateActiveTime();
      setInterval(updateActiveTime, 60000); // Update every minute
    }

    function updateActiveTime() {
      const now = new Date();
      const diff = Math.floor((now - startTime) / 60000); // minutes
      document.getElementById('active-time').textContent = diff + ' min';
    }

    function incrementChatCount() {
      chatCount++;
      document.getElementById('chat-count').textContent = chatCount;
    }

    // Message Functions
    function appendMessage(text, type = 'bot') {
      const messageDiv = document.createElement('div');
      messageDiv.className = `message ${type === 'user' ? 'user-message' : 'bot-message'} animate__animated animate__fadeInUp`;
      
      if (type === 'bot') {
        messageDiv.innerHTML = `
          <div class="d-flex align-items-center mb-2">
            <i class="bi bi-robot me-2"></i>
            <strong class="fs-6">AmtBot</strong>
          </div>
          <div>${escapeHtml(text)}</div>
        `;
      } else {
        messageDiv.innerHTML = `
          <div class="d-flex align-items-center mb-2 justify-content-end">
            <strong class="fs-6 me-2">You</strong>
            <i class="bi bi-person-circle"></i>
          </div>
          <div class="text-end">${escapeHtml(text)}</div>
        `;
      }
      
      messagesEl.appendChild(messageDiv);
      scrollToBottom();
      incrementChatCount();
    }

    function showTypingIndicator() {
      const typingDiv = document.createElement('div');
      typingDiv.className = 'typing-indicator';
      typingDiv.id = 'typingIndicator';
      typingDiv.innerHTML = `
        <div class="d-flex align-items-center">
          <i class="bi bi-robot me-3"></i>
          <div class="typing-dots">
            <span></span>
            <span></span>
            <span></span>
          </div>
          <span class="ms-2">EduBot is typing...</span>
        </div>
      `;
      messagesEl.appendChild(typingDiv);
      scrollToBottom();
    }

    function removeTypingIndicator() {
      const typingIndicator = document.getElementById('typingIndicator');
      if (typingIndicator) {
        typingIndicator.remove();
      }
    }

    function escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML.replace(/\n/g, '<br>');
    }

    function scrollToBottom() {
      messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    // Send Message Function
    function sendMessage() {
      const text = promptEl.value.trim();
      if (!text) return;
      
      // Add user message
      appendMessage(text, 'user');
      promptEl.value = '';
      
      // Show typing indicator
      showTypingIndicator();
      
      // Send to server
      const startTime = Date.now();
      fetch('chat.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({message: text})
      })
      .then(response => {
        if (!response.ok) {
          throw new Error('Network response was not ok');
        }
        return response.json();
      })
      .then(data => {
        removeTypingIndicator();
        
        // Calculate response time
        const responseTime = (Date.now() - startTime) / 1000;
        document.getElementById('response-speed').textContent = responseTime.toFixed(1) + 's';
        
        if (data.error) {
          appendMessage(`Error: ${data.error}`, 'bot');
        } else {
          appendMessage(data.reply || 'No response received', 'bot');
        }
      })
      .catch(error => {
        removeTypingIndicator();
        appendMessage(`Sorry, I'm having trouble connecting. Please try again.`, 'bot');
        console.error('Error:', error);
      });
    }

    // Clear Chat Function
    function clearChat() {
      if (!confirm('Clear all messages?')) return;
      
      fetch('chat.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({clear: true})
      })
      .then(() => {
        // Keep only welcome messages
        const welcomeMessages = messagesEl.querySelectorAll('.alert, .bot-message:first-of-type');
        const messagesToRemove = Array.from(messagesEl.children).filter(child => {
          return !Array.from(welcomeMessages).includes(child);
        });
        
        messagesToRemove.forEach(child => child.remove());
        
        // Show success toast
        showToast('Chat cleared successfully!', 'success');
      })
      .catch(error => {
        console.error('Error:', error);
        showToast('Failed to clear chat', 'error');
      });
    }

    // Toast Notification
    function showToast(message, type = 'info') {
      const toast = document.createElement('div');
      toast.className = 'position-fixed bottom-0 end-0 p-3';
      toast.style.zIndex = '1050';
      
      const bgColor = type === 'success' ? 'bg-success' : 'bg-danger';
      
      toast.innerHTML = `
        <div class="toast show animate__animated animate__fadeInUp" role="alert">
          <div class="toast-header ${bgColor} text-white">
            <i class="bi ${type === 'success' ? 'bi-check-circle' : 'bi-exclamation-circle'} me-2"></i>
            <strong class="me-auto">AmtBot</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
          </div>
          <div class="toast-body">
            ${message}
          </div>
        </div>
      `;
      
      document.body.appendChild(toast);
      
      setTimeout(() => {
        toast.classList.add('animate__animated', 'animate__fadeOutDown');
        setTimeout(() => toast.remove(), 500);
      }, 3000);
    }

    // Quick Action Buttons
    quickActionButtons.forEach(button => {
      button.addEventListener('click', () => {
        const text = button.getAttribute('data-text');
        promptEl.value = text;
        promptEl.focus();
        promptEl.classList.add('animate__animated', 'animate__pulse');
        setTimeout(() => {
          promptEl.classList.remove('animate__animated', 'animate__pulse');
        }, 1000);
      });
    });

    // Event Listeners
    sendBtn.addEventListener('click', sendMessage);
    
    promptEl.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendMessage();
      }
    });
    
    clearBtn.addEventListener('click', clearChat);
    
    themeToggle.addEventListener('click', toggleTheme);
  </script>
</body>
</html>