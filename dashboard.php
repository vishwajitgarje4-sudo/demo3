<?php
// dashboard.php
require_once 'config.php';
require_once 'language.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];

// Get all users for messaging
$stmt = $pdo->prepare("SELECT id, full_name, role FROM users WHERE id != ? ORDER BY full_name");
$stmt->execute([$user_id]);
$other_users = $stmt->fetchAll();

// Get products if farmer
$products = [];
if ($user_role === 'farmer') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $products = $stmt->fetchAll();
}

// Get orders
$orders = [];
if ($user_role === 'farmer') {
    $stmt = $pdo->prepare("
        SELECT o.*, p.product_name, u.full_name as buyer_name, u.contact_number
        FROM orders o
        JOIN products p ON o.product_id = p.id
        JOIN users u ON o.buyer_id = u.id
        WHERE p.user_id = ?
        ORDER BY o.created_at DESC
    ");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare("
        SELECT o.*, p.product_name, u.full_name as seller_name, u.contact_number
        FROM orders o
        JOIN products p ON o.product_id = p.id
        JOIN users u ON p.user_id = u.id
        WHERE o.buyer_id = ?
        ORDER BY o.created_at DESC
    ");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KisanVyapaar · Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    body {
      background: #e5f0e5;
      min-height: 100vh;
      padding: 1.5rem;
    }

    .dashboard-container {
      max-width: 1400px;
      margin: 0 auto;
    }

    /* Top Bar */
    .top-bar {
      background: #ffffff;
      border-radius: 40px;
      padding: 1rem 2rem;
      margin-bottom: 2rem;
      box-shadow: 0 8px 16px rgba(30, 60, 30, 0.15);
      border: 1px solid #c8e0c8;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .logo-area {
      display: flex;
      align-items: center;
      gap: 0.8rem;
    }

    .logo-icon {
      background: #1e6e3b;
      color: white;
      width: 48px;
      height: 48px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.6rem;
    }

    .logo-text h2 {
      font-size: 1.6rem;
      color: #1a4f2a;
    }

    .welcome-text {
      font-size: 0.95rem;
      color: #4b7a58;
    }

    .role-badge {
      background: #def0de;
      padding: 0.5rem 1.5rem;
      border-radius: 40px;
      border: 2px solid #aad0aa;
      font-weight: 600;
      font-size: 1rem;
      color: #1d4f2a;
    }

    .logout-btn {
      background: #fff2f0;
      border: 2px solid #dbb2b2;
      color: #a14343;
      padding: 0.5rem 1.5rem;
      border-radius: 40px;
      font-weight: 600;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .logout-btn:hover {
      background: #ffe5e5;
    }

    /* Language Selector */
    .language-selector {
      display: flex;
      gap: 0.5rem;
      background: #ecf9ec;
      padding: 0.3rem;
      border-radius: 40px;
      border: 2px solid #b2dbb2;
    }

    .lang-btn {
      padding: 0.3rem 1rem;
      border-radius: 30px;
      border: none;
      background: transparent;
      color: #174d26;
      font-weight: 600;
      text-decoration: none;
      font-size: 0.85rem;
    }

    .lang-btn.active {
      background: #22693c;
      color: white;
    }

    /* Dashboard Grid - Two Columns */
    .dashboard-grid {
      display: grid;
      grid-template-columns: 280px 1fr;
      gap: 1.8rem;
      margin-bottom: 1.5rem;
    }

    /* Sidebar */
    .sidebar {
      background: #ffffff;
      border-radius: 32px;
      padding: 1.8rem 1.2rem;
      border: 1px solid #c0ddc0;
      height: fit-content;
    }

    .sidebar h3 {
      font-size: 1.6rem;
      color: #1b542b;
      margin-bottom: 1.5rem;
      border-bottom: 3px solid #c5e5c5;
      padding-bottom: 0.8rem;
    }

    .sidebar-menu {
      list-style: none;
    }

    .sidebar-menu li {
      margin-bottom: 0.8rem;
      padding: 0.8rem 1rem;
      border-radius: 40px;
      background: #f0faf0;
      border: 2px solid #c2e0c2;
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 600;
      color: #1c4828;
      cursor: pointer;
      transition: 0.2s;
    }

    .sidebar-menu li:hover {
      background: #e0f0e0;
      border-color: #8fc98f;
      transform: translateX(5px);
    }

    .sidebar-menu li i {
      color: #2c8844;
      width: 20px;
    }

    /* Main Content */
    .main-card {
      background: #ffffff;
      border-radius: 32px;
      padding: 1.8rem;
      border: 1px solid #c0ddc0;
    }

    .section-title {
      font-size: 1.8rem;
      font-weight: 700;
      color: #1b542b;
      margin-bottom: 1.5rem;
      border-bottom: 3px solid #cef0ce;
      padding-bottom: 0.8rem;
    }

    /* Horizontal Product Grid */
    .products-container {
      width: 100%;
      overflow-x: auto;
      padding: 0.5rem 0 1rem 0;
      margin-top: 0.5rem;
    }

    .product-grid-horizontal {
      display: flex;
      flex-direction: row;
      gap: 1.2rem;
      padding: 0.5rem;
    }

    .product-card-horizontal {
      flex: 0 0 260px;
      background: #f8fff8;
      border-radius: 24px;
      padding: 1.2rem;
      border: 2px solid #c0ddc0;
      transition: all 0.2s ease;
      display: flex;
      flex-direction: column;
    }

    .product-card-horizontal:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 20px rgba(31, 109, 57, 0.15);
      border-color: #1f6d39;
    }

    .product-image-container {
      width: 100%;
      height: 160px;
      border-radius: 18px;
      overflow: hidden;
      background: #e8f5e8;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
      border: 2px solid #d0e8d0;
    }

    .product-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .product-image-placeholder {
      color: #7baa7b;
      font-size: 3rem;
    }

    .product-card-horizontal h4 {
      font-size: 1.3rem;
      color: #1b542b;
      margin-bottom: 0.3rem;
      font-weight: 700;
    }

    .product-price {
      font-size: 1.5rem;
      font-weight: 700;
      color: #1f6d39;
      margin-bottom: 0.5rem;
    }

    .product-price small {
      font-size: 0.85rem;
      color: #688f73;
      font-weight: 400;
    }

    .product-meta {
      color: #3d5e48;
      font-size: 0.9rem;
      display: flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 0.3rem;
    }

    .product-meta i {
      color: #2c8844;
      width: 16px;
    }

    .btn-order {
      background: #1f6d39;
      color: white;
      border: none;
      padding: 0.7rem;
      border-radius: 40px;
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      box-shadow: 0 4px 0 #0c421c;
      transition: 0.1s;
      margin-top: 0.8rem;
      width: 100%;
    }

    .btn-order:active {
      transform: translateY(4px);
      box-shadow: 0 2px 0 #0c421c;
    }

    /* Messaging Panel - Moved Below */
    .messaging-section {
      background: #ffffff;
      border-radius: 32px;
      padding: 1.5rem;
      border: 1px solid #c0ddc0;
      margin-top: 1.5rem;
    }

    .messaging-header {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 1.2rem;
      border-bottom: 3px solid #cef0ce;
      padding-bottom: 0.8rem;
    }

    .messaging-header i {
      font-size: 1.8rem;
      color: #1f6d39;
    }

    .messaging-header h3 {
      font-size: 1.6rem;
      color: #1b542b;
    }

    .messaging-grid {
      display: grid;
      grid-template-columns: 300px 1fr;
      gap: 1.5rem;
    }

    .user-list {
      background: #f8fff8;
      border-radius: 24px;
      padding: 1rem;
      border: 2px solid #d0e8d0;
      max-height: 350px;
      overflow-y: auto;
    }

    .user-item {
      padding: 0.8rem 1rem;
      border-radius: 40px;
      margin-bottom: 0.5rem;
      background: #ffffff;
      border: 2px solid #e0f0e0;
      cursor: pointer;
      transition: 0.2s;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .user-item:hover {
      background: #f0faf0;
      border-color: #8fc98f;
    }

    .user-item.selected {
      background: #1f6d39;
      border-color: #0c421c;
    }

    .user-item.selected span {
      color: white;
    }

    .user-avatar {
      width: 36px;
      height: 36px;
      background: #e8f5e8;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      color: #1f6d39;
    }

    .user-item.selected .user-avatar {
      background: rgba(255,255,255,0.2);
      color: white;
    }

    .user-info {
      flex: 1;
    }

    .user-name {
      font-weight: 600;
      color: #1c4828;
    }

    .user-role {
      font-size: 0.8rem;
      color: #688f73;
    }

    .user-item.selected .user-name,
    .user-item.selected .user-role {
      color: white;
    }

    .message-area {
      background: #f8fff8;
      border-radius: 24px;
      padding: 1rem;
      border: 2px solid #d0e8d0;
      display: flex;
      flex-direction: column;
      height: 350px;
    }

    .message-list {
      flex: 1;
      overflow-y: auto;
      padding-right: 0.5rem;
      margin-bottom: 1rem;
    }

    .message-bubble {
      margin-bottom: 1rem;
      padding: 0.8rem 1rem;
      border-radius: 18px;
      max-width: 80%;
      animation: fadeIn 0.2s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(5px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .message-bubble.sent {
      background: #1f6d39;
      color: white;
      margin-left: auto;
      border-bottom-right-radius: 4px;
    }

    .message-bubble.received {
      background: #ffffff;
      border: 2px solid #d0e8d0;
      margin-right: auto;
      border-bottom-left-radius: 4px;
    }

    .message-header {
      font-size: 0.8rem;
      font-weight: 600;
      margin-bottom: 0.2rem;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .message-bubble.sent .message-header {
      color: rgba(255,255,255,0.8);
    }

    .message-bubble.received .message-header {
      color: #1f6d39;
    }

    .message-time {
      font-size: 0.65rem;
      margin-top: 0.2rem;
      text-align: right;
      opacity: 0.7;
    }

    .message-input-area {
      display: flex;
      gap: 0.5rem;
    }

    .message-input-area input {
      flex: 1;
      padding: 0.8rem 1rem;
      border: 2px solid #d0e8d0;
      border-radius: 40px;
      outline: none;
      font-size: 0.95rem;
    }

    .message-input-area input:focus {
      border-color: #1f6d39;
    }

    .message-send-btn {
      background: #1f6d39;
      color: white;
      border: none;
      width: 45px;
      height: 45px;
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
    }

    .message-send-btn:active {
      transform: scale(0.95);
    }

    .no-messages {
      text-align: center;
      padding: 2rem;
      color: #a8c9a8;
      font-style: italic;
    }

    /* Chatbot Section */
    .chatbot-section {
      background: #ffffff;
      border-radius: 32px;
      padding: 1.5rem;
      border: 1px solid #c0ddc0;
      margin-top: 1.5rem;
    }

    .chatbot-header {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 1rem;
    }

    .chatbot-header i {
      color: #1f6d39;
      font-size: 1.8rem;
    }

    .chatbot-header h3 {
      color: #1b542b;
      font-size: 1.4rem;
    }

    .chat-messages {
      max-height: 150px;
      overflow-y: auto;
      margin-bottom: 1rem;
      padding: 0.8rem;
      background: #f8fff8;
      border-radius: 20px;
      border: 2px solid #d0e8d0;
    }

    .chat-message {
      margin-bottom: 0.8rem;
      padding: 0.6rem 1rem;
      border-radius: 18px;
      max-width: 85%;
    }

    .user-message {
      background: #1f6d39;
      color: white;
      margin-left: auto;
      border-bottom-right-radius: 4px;
    }

    .bot-message {
      background: #ffffff;
      border: 2px solid #d0e8d0;
      margin-right: auto;
      border-bottom-left-radius: 4px;
    }

    .chat-input-area {
      display: flex;
      gap: 0.5rem;
    }

    .chat-input-area input {
      flex: 1;
      padding: 0.7rem 1rem;
      border: 2px solid #d0e8d0;
      border-radius: 40px;
      outline: none;
    }

    .chat-send-btn {
      background: #1f6d39;
      color: white;
      border: none;
      width: 45px;
      height: 45px;
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* Loading States */
    .loading {
      text-align: center;
      padding: 2rem;
      color: #688f73;
    }

    .error-message {
      text-align: center;
      padding: 2rem;
      color: #dc3545;
      background: #ffe6e6;
      border-radius: 20px;
    }

    .no-products {
      text-align: center;
      padding: 2rem;
      color: #688f73;
      background: #f0faf0;
      border-radius: 20px;
      width: 100%;
    }

    /* Search Footer */
    .search-footer {
      margin: 1.5rem 0 1rem;
      background: white;
      border-radius: 60px;
      padding: 0.7rem 1.5rem;
      display: flex;
      align-items: center;
      border: 2px solid #b8dcb8;
      max-width: 400px;
    }

    .search-footer i {
      color: #36804b;
      font-size: 1.3rem;
      margin-right: 12px;
    }

    .search-footer input {
      border: none;
      background: transparent;
      font-size: 1rem;
      width: 100%;
      outline: none;
    }

    /* Status Bar */
    .status-bar {
      display: flex;
      justify-content: space-between;
      background: #1f3c29;
      color: #e0ffd6;
      padding: 0.7rem 1.5rem;
      border-radius: 60px;
      margin-top: 1rem;
      font-weight: 500;
      font-size: 0.9rem;
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    ::-webkit-scrollbar-track {
      background: #f0f9f0;
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
      background: #7baa7b;
      border-radius: 10px;
    }

    /* Responsive */
    @media (max-width: 1000px) {
      .dashboard-grid {
        grid-template-columns: 1fr;
      }
      .messaging-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <!-- Top Bar -->
    <div class="top-bar">
      <div class="logo-area">
        <div class="logo-icon">🌾</div>
        <div>
          <h2>KisanVyapaar</h2>
          <span class="welcome-text"><?php echo t('welcome'); ?>, <?php echo htmlspecialchars($user_name); ?>!</span>
        </div>
      </div>

      <div class="language-selector">
        <a href="?lang=en" class="lang-btn <?php echo $lang == 'en' ? 'active' : ''; ?>">English</a>
        <a href="?lang=hi" class="lang-btn <?php echo $lang == 'hi' ? 'active' : ''; ?>">हिन्दी</a>
        <a href="?lang=mr" class="lang-btn <?php echo $lang == 'mr' ? 'active' : ''; ?>">मराठी</a>
      </div>

      <div class="role-badge">
        <i class="fas <?php echo $user_role === 'farmer' ? 'fa-tractor' : 'fa-store'; ?>"></i>
        <?php echo $user_role === 'farmer' ? t('im_farmer') : t('im_merchant'); ?>
      </div>

      <a href="logout.php" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i> <?php echo t('logout'); ?>
      </a>
    </div>

    <!-- Main Grid - Two Columns -->
    <div class="dashboard-grid">
      <!-- Sidebar -->
      <div class="sidebar">
        <h3><?php echo $user_role === 'farmer' ? t('farmer_dashboard') : t('merchant_dashboard'); ?></h3>
        <ul class="sidebar-menu">
          <?php if ($user_role === 'farmer'): ?>
            <li onclick="showSection('upload')"><i class="fas fa-cloud-upload-alt"></i> <?php echo t('upload_products'); ?></li>
            <li onclick="showSection('products')"><i class="fas fa-box"></i> <?php echo t('my_products'); ?></li>
          <?php else: ?>
            <li onclick="showSection('browse')"><i class="fas fa-search"></i> <?php echo t('browse_products'); ?></li>
          <?php endif; ?>
          <li onclick="showSection('orders')"><i class="fas fa-truck"></i> <?php echo t('orders'); ?></li>
          <li onclick="showSection('profile')"><i class="fas fa-user"></i> <?php echo t('profile'); ?></li>
        </ul>
      </div>

      <!-- Main Content -->
      <div class="main-card" id="mainContent">
        <!-- Upload Section (Farmer) -->
        <div id="uploadSection" style="display: <?php echo $user_role === 'farmer' ? 'block' : 'none'; ?>">
          <div class="section-title"><?php echo t('upload_products'); ?></div>
          <!-- Upload form content - keep as is -->
          <p>Upload products form here...</p>
        </div>

        <!-- Products Section (Farmer) -->
        <div id="productsSection" style="display: none;">
          <div class="section-title"><?php echo t('my_products'); ?></div>
          <div class="products-container">
            <div class="product-grid-horizontal" id="productList">
              <?php foreach ($products as $product): ?>
              <div class="product-card-horizontal">
                <div class="product-image-container">
                  <?php if (!empty($product['image_path']) && file_exists($product['image_path'])): ?>
                    <img src="<?php echo htmlspecialchars($product['image_path']); ?>" class="product-image" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                  <?php else: ?>
                    <i class="fas fa-image product-image-placeholder"></i>
                  <?php endif; ?>
                </div>
                <h4><?php echo htmlspecialchars($product['product_name']); ?></h4>
                <div class="product-price">₹<?php echo htmlspecialchars($product['price']); ?><small>/<?php echo htmlspecialchars($product['unit']); ?></small></div>
                <div class="product-meta"><i class="fas fa-weight"></i> <?php echo htmlspecialchars($product['quantity']); ?></div>
                <div class="product-meta"><i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($product['created_at'])); ?></div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Browse Section (Merchant) -->
        <div id="browseSection" style="display: <?php echo $user_role === 'merchant' ? 'block' : 'none'; ?>">
          <div class="section-title"><?php echo t('available_products'); ?></div>
          <div class="products-container" id="marketProductsContainer">
            <div class="product-grid-horizontal" id="marketProducts"></div>
          </div>
        </div>

        <!-- Orders Section -->
        <div id="ordersSection" style="display: none;">
          <div class="section-title"><?php echo $user_role === 'farmer' ? t('orders_received') : t('my_orders'); ?></div>
          <div class="orders-list" id="ordersList">
            <?php if (empty($orders)): ?>
              <p><?php echo t('no_orders'); ?></p>
            <?php else: ?>
              <!-- Order cards here -->
            <?php endif; ?>
          </div>
        </div>

        <!-- Profile Section -->
        <div id="profileSection" style="display: none;">
          <div class="section-title"><?php echo t('profile'); ?></div>
          <!-- Profile content here -->
        </div>
      </div>
    </div>

    <!-- Messaging Section - Moved Below the Main Grid -->
    <div class="messaging-section">
      <div class="messaging-header">
        <i class="fas fa-comments"></i>
        <h3><?php echo t('messages'); ?></h3>
      </div>
      
      <div class="messaging-grid">
        <!-- User List -->
        <div class="user-list" id="userList">
          <?php foreach ($other_users as $index => $user): ?>
          <div class="user-item <?php echo $index === 0 ? 'selected' : ''; ?>" onclick="selectUser(<?php echo $user['id']; ?>, this)">
            <div class="user-avatar">
              <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
            </div>
            <div class="user-info">
              <div class="user-name"><?php echo htmlspecialchars($user['full_name']); ?></div>
              <div class="user-role"><?php echo $user['role'] === 'farmer' ? '🌾 Farmer' : '🏪 Merchant'; ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Message Area -->
        <div class="message-area">
          <div class="message-list" id="messageList">
            <div class="no-messages">
              <i class="fas fa-comment-dots" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
              <p>Select a user to start chatting</p>
            </div>
          </div>
          <div class="message-input-area">
            <input type="text" id="messageInput" placeholder="<?php echo t('type_message'); ?>" onkeypress="if(event.key==='Enter') sendMessage()">
            <button class="message-send-btn" onclick="sendMessage()">
              <i class="fas fa-paper-plane"></i>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Chatbot Assistant -->
    <div class="chatbot-section">
      <div class="chatbot-header">
        <i class="fas fa-robot"></i>
        <h3><?php echo t('ask_assistant'); ?></h3>
      </div>
      <div class="chat-messages" id="chatMessages">
        <div class="chat-message bot-message">
          <strong>🌾 AI Assistant</strong><br>
          <?php 
            if ($lang == 'hi') {
              echo "नमस्ते! मैं आपकी कैसे मदद कर सकता हूं?";
            } elseif ($lang == 'mr') {
              echo "नमस्कार! मी तुमची कशी मदत करू शकतो?";
            } else {
              echo "Hello! How can I help you today?";
            }
          ?>
        </div>
      </div>
      <div class="chat-input-area">
        <input type="text" id="chatQuestion" placeholder="<?php echo t('assistant_placeholder'); ?>" onkeypress="if(event.key==='Enter') askAssistant()">
        <button class="chat-send-btn" onclick="askAssistant()"><i class="fas fa-paper-plane"></i></button>
      </div>
    </div>

    <!-- Search Footer -->
    <div class="search-footer">
      <i class="fas fa-search"></i>
      <input type="text" id="searchInput" placeholder="<?php echo t('search'); ?>..." onkeyup="searchProducts(this.value)">
    </div>

    <!-- Status Bar -->
    <div class="status-bar">
      <span>🇮🇳 <?php echo strtoupper($lang); ?></span>
      <span id="currentTime"></span>
      <span id="currentDate"></span>
    </div>
  </div>

  <script>
    // Global variables
    let currentReceiverId = <?php echo !empty($other_users) ? $other_users[0]['id'] : 'null'; ?>;
    let currentRole = '<?php echo $user_role; ?>';

    // Date/Time update
    function updateDateTime() {
      const now = new Date();
      document.getElementById('currentTime').textContent = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
      document.getElementById('currentDate').textContent = now.toLocaleDateString('en-US', { month: '2-digit', day: '2-digit', year: 'numeric' });
    }
    updateDateTime();
    setInterval(updateDateTime, 1000);

    // Section navigation
    function showSection(section) {
      document.getElementById('uploadSection').style.display = 'none';
      document.getElementById('productsSection').style.display = 'none';
      document.getElementById('browseSection').style.display = 'none';
      document.getElementById('ordersSection').style.display = 'none';
      document.getElementById('profileSection').style.display = 'none';
      
      if (section === 'upload') document.getElementById('uploadSection').style.display = 'block';
      if (section === 'products') document.getElementById('productsSection').style.display = 'block';
      if (section === 'browse') {
        document.getElementById('browseSection').style.display = 'block';
        loadMarketProducts();
      }
      if (section === 'orders') document.getElementById('ordersSection').style.display = 'block';
      if (section === 'profile') document.getElementById('profileSection').style.display = 'block';
    }

    // User selection
    function selectUser(userId, element) {
      currentReceiverId = userId;
      
      // Update selected class
      document.querySelectorAll('.user-item').forEach(item => {
        item.classList.remove('selected');
      });
      element.classList.add('selected');
      
      // Load messages
      loadMessages();
    }

    // Load market products
    async function loadMarketProducts() {
      const container = document.getElementById('marketProducts');
      const containerDiv = document.getElementById('marketProductsContainer');
      
      if (!container) return;
      
      containerDiv.innerHTML = '<div class="loading">Loading products...</div>';
      
      try {
        const response = await fetch('get_products.php');
        const data = await response.json();
        
        let products = [];
        if (Array.isArray(data)) products = data;
        else if (data.data && Array.isArray(data.data)) products = data.data;
        
        containerDiv.innerHTML = '<div class="product-grid-horizontal" id="marketProducts"></div>';
        const newContainer = document.getElementById('marketProducts');
        
        if (!products || products.length === 0) {
          containerDiv.innerHTML = '<div class="no-products">No products available</div>';
          return;
        }
        
        products.forEach(product => {
          const card = document.createElement('div');
          card.className = 'product-card-horizontal';
          card.innerHTML = `
            <div class="product-image-container">
              <i class="fas fa-image product-image-placeholder"></i>
            </div>
            <h4>${product.product_name || 'Product'}</h4>
            <div class="product-price">₹${product.price || '0'}<small>/${product.unit || 'kg'}</small></div>
            <div class="product-meta"><i class="fas fa-weight"></i> ${product.quantity || 'N/A'}</div>
            <div class="product-meta"><i class="fas fa-user"></i> ${product.farmer_name || 'Unknown'}</div>
            <button class="btn-order" onclick="placeOrder(${product.id || 0})">Place Order</button>
          `;
          newContainer.appendChild(card);
        });
      } catch (error) {
        containerDiv.innerHTML = '<div class="error-message">Error loading products</div>';
      }
    }

    // Load messages
    async function loadMessages() {
      if (!currentReceiverId) return;
      
      try {
        const response = await fetch(`get_messages.php?receiver_id=${currentReceiverId}`);
        const messages = await response.json();
        
        const messageList = document.getElementById('messageList');
        messageList.innerHTML = '';
        
        if (!messages || messages.length === 0) {
          messageList.innerHTML = '<div class="no-messages">No messages yet. Say hello! 👋</div>';
          return;
        }
        
        messages.forEach(msg => {
          const isSent = msg.sender_id == <?php echo $user_id; ?>;
          const div = document.createElement('div');
          div.className = `message-bubble ${isSent ? 'sent' : 'received'}`;
          div.innerHTML = `
            <div class="message-header">${msg.sender_name || 'User'}</div>
            <div>${msg.message || ''}</div>
            <div class="message-time">${msg.time || ''}</div>
          `;
          messageList.appendChild(div);
        });
        
        messageList.scrollTop = messageList.scrollHeight;
      } catch (error) {
        console.error('Error loading messages:', error);
      }
    }

    // Send message
    async function sendMessage() {
      if (!currentReceiverId) {
        alert('Please select a user');
        return;
      }
      
      const input = document.getElementById('messageInput');
      const message = input.value.trim();
      if (!message) return;
      
      try {
        const response = await fetch('send_message.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `receiver_id=${currentReceiverId}&message=${encodeURIComponent(message)}`
        });
        
        const result = await response.json();
        
        if (result.success) {
          input.value = '';
          loadMessages();
        }
      } catch (error) {
        console.error('Error sending message:', error);
      }
    }

    // Place order
    async function placeOrder(productId) {
      const quantity = prompt('Enter quantity:', '10 kg');
      if (!quantity) return;
      
      alert('Order placed successfully! (Demo)');
    }

    // Ask assistant
    async function askAssistant() {
      const question = document.getElementById('chatQuestion').value.trim();
      if (!question) return;
      
      const chatMessages = document.getElementById('chatMessages');
      
      chatMessages.innerHTML += `
        <div class="chat-message user-message">
          <strong>You</strong><br>
          ${question}
        </div>
      `;
      
      document.getElementById('chatQuestion').value = '';
      
      // Simulate response
      setTimeout(() => {
        chatMessages.innerHTML += `
          <div class="chat-message bot-message">
            <strong>🌾 AI Assistant</strong><br>
            Thanks for your question! I'm here to help with farming queries.
          </div>
        `;
        chatMessages.scrollTop = chatMessages.scrollHeight;
      }, 1000);
      
      chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Search products
    function searchProducts(query) {
      const products = document.querySelectorAll('.product-card-horizontal');
      query = query.toLowerCase();
      
      products.forEach(product => {
        const text = product.textContent.toLowerCase();
        product.style.display = text.includes(query) ? 'flex' : 'none';
      });
    }

    // Initial load
    window.onload = function() {
      updateDateTime();
      if (currentReceiverId) loadMessages();
      setInterval(() => {
        if (currentReceiverId) loadMessages();
      }, 5000);
      
      <?php if ($user_role === 'merchant'): ?>
      showSection('browse');
      <?php endif; ?>
    };
  </script>
</body>
</html>