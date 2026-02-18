<?php
// registration.php
require_once 'config.php';
require_once 'language.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Pre-select role from URL if provided
$selected_role = isset($_GET['role']) && in_array($_GET['role'], ['farmer', 'merchant']) ? $_GET['role'] : 'farmer';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KisanVyapar · <?php echo t('register'); ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    body {
      background: linear-gradient(145deg, #daeedb 0%, #c3e0c7 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
    }

    .register-card {
      max-width: 800px;
      width: 100%;
      background: #ffffff;
      border-radius: 48px;
      box-shadow: 0 25px 45px -12px #1e4a2e66;
      padding: 2.5rem;
      border: 1px solid #c2dec2;
    }

    .language-selector {
      display: flex;
      justify-content: flex-end;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
    }

    .lang-btn {
      padding: 0.4rem 1rem;
      border-radius: 30px;
      border: 2px solid #b2dbb2;
      background: #ecf9ec;
      color: #174d26;
      font-weight: 600;
      font-size: 0.9rem;
      cursor: pointer;
      text-decoration: none;
      transition: 0.1s;
    }

    .lang-btn.active {
      background: #22693c;
      color: white;
      border-color: #0e4a1f;
    }

    .logo-section {
      text-align: center;
      margin-bottom: 1rem;
    }

    .logo-main {
      font-size: 2.5rem;
      font-weight: 700;
      color: #154f26;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .logo-main span {
      background: #2b7a4b;
      color: white;
      width: 60px;
      height: 60px;
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
    }

    .sub-head {
      color: #3b6a47;
      font-size: 1rem;
      margin-top: 0.3rem;
    }

    .error-messages {
      background: #ffebee;
      border: 2px solid #ef9a9a;
      border-radius: 28px;
      padding: 1rem;
      margin: 1rem 0;
      color: #c62828;
      display: none;
    }

    .error-messages.show {
      display: block;
    }

    .join-title {
      text-align: center;
      font-size: 2rem;
      font-weight: 700;
      color: #154523;
      margin: 1.5rem 0 1.5rem;
    }

    .role-toggles {
      display: flex;
      gap: 1.5rem;
      justify-content: center;
      margin-bottom: 2.5rem;
    }

    .role-btn {
      flex: 0 1 200px;
      text-align: center;
      padding: 1rem;
      border-radius: 50px;
      border: 3px solid #b9d8b9;
      background: #f1faf0;
      color: #1f4a2c;
      font-weight: 700;
      font-size: 1.3rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: 0.1s;
    }

    .role-btn.active {
      background: #22693c;
      color: white;
      border-color: #154f26;
    }

    .role-btn i {
      font-size: 1.3rem;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.5rem;
      margin-bottom: 1.5rem;
    }

    .field {
      display: flex;
      flex-direction: column;
    }

    .field.full-width {
      grid-column: 1 / -1;
    }

    .field-label {
      font-weight: 700;
      color: #1d4429;
      margin-bottom: 0.5rem;
      font-size: 1rem;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .field-label i {
      color: #3a8b55;
      width: 1.2rem;
    }

    .input-group {
      display: flex;
      align-items: center;
      background: #fafff8;
      border: 2px solid #c0d9c0;
      border-radius: 40px;
      padding: 0.3rem 1rem;
    }

    .input-group .dash {
      color: #386a42;
      font-weight: 700;
      font-size: 1.4rem;
      margin-right: 0.5rem;
    }

    .input-group .square {
      width: 24px;
      height: 24px;
      border: 2px solid #a5c3a5;
      border-radius: 8px;
      margin-right: 1rem;
      background: white;
    }

    .input-group input {
      border: none;
      background: transparent;
      padding: 0.7rem 0;
      font-size: 1rem;
      width: 100%;
      outline: none;
    }

    .input-group input::placeholder {
      color: #a1b9a6;
    }

    .create-btn {
      background: #22693c;
      color: white;
      border: none;
      width: 100%;
      padding: 1.2rem;
      font-size: 1.5rem;
      font-weight: 700;
      border-radius: 50px;
      margin: 1.5rem 0 1rem;
      box-shadow: 0 6px 0 #0e3a1f;
      cursor: pointer;
      transition: 0.1s;
    }

    .create-btn:active {
      transform: translateY(4px);
      box-shadow: 0 2px 0 #0e3a1f;
    }

    .create-btn:disabled {
      opacity: 0.7;
      cursor: not-allowed;
    }

    .login-link {
      text-align: center;
      font-size: 1rem;
      color: #2d4d34;
    }

    .login-link a {
      color: #1c753b;
      font-weight: 700;
      text-decoration: none;
      border-bottom: 2px solid #b1e0b1;
    }

    @media (max-width: 640px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
      .register-card {
        padding: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="register-card">
    <!-- Language Selector -->
    <div class="language-selector">
      <a href="?lang=en&role=<?php echo $selected_role; ?>" class="lang-btn <?php echo $lang == 'en' ? 'active' : ''; ?>">English</a>
      <a href="?lang=hi&role=<?php echo $selected_role; ?>" class="lang-btn <?php echo $lang == 'hi' ? 'active' : ''; ?>">हिन्दी</a>
      <a href="?lang=mr&role=<?php echo $selected_role; ?>" class="lang-btn <?php echo $lang == 'mr' ? 'active' : ''; ?>">मराठी</a>
    </div>

    <!-- Logo -->
    <div class="logo-section">
      <div class="logo-main">
        <span>🌾</span> KisanVyapar
      </div>
      <div class="sub-head"><?php echo t('farm_to_market'); ?> · <?php echo t('direct_from_farm'); ?></div>
    </div>

    <!-- Error Messages -->
    <div class="error-messages" id="errorMessages"></div>

    <!-- Join Title -->
    <div class="join-title" id="joinTitle">
      <?php echo t('join_as'); ?> <?php echo $selected_role === 'farmer' ? t('im_farmer') : t('im_merchant'); ?>
    </div>

    <!-- Role Toggles -->
    <div class="role-toggles">
      <div class="role-btn <?php echo $selected_role === 'farmer' ? 'active' : ''; ?>" id="farmerBtn" onclick="setRole('farmer')">
        <i class="fas fa-tractor"></i> <?php echo t('im_farmer'); ?>
      </div>
      <div class="role-btn <?php echo $selected_role === 'merchant' ? 'active' : ''; ?>" id="merchantBtn" onclick="setRole('merchant')">
        <i class="fas fa-store"></i> <?php echo t('im_merchant'); ?>
      </div>
    </div>

    <!-- Registration Form -->
    <form id="registrationForm" onsubmit="registerUser(event)">
      <div class="form-grid">
        <!-- Full Name -->
        <div class="field">
          <div class="field-label"><i class="fas fa-user"></i> <?php echo t('full_name'); ?></div>
          <div class="input-group">
            <span class="dash">–</span>
            <span class="square"></span>
            <input type="text" id="fullName" name="full_name" placeholder="<?php echo t('full_name'); ?>" required>
          </div>
        </div>

        <!-- Email -->
        <div class="field">
          <div class="field-label"><i class="fas fa-envelope"></i> <?php echo t('email_label'); ?></div>
          <div class="input-group">
            <span class="dash">–</span>
            <span class="square"></span>
            <input type="email" id="email" name="email" placeholder="<?php echo t('email_label'); ?>" required>
          </div>
        </div>

        <!-- Password -->
        <div class="field">
          <div class="field-label"><i class="fas fa-lock"></i> <?php echo t('password_label'); ?></div>
          <div class="input-group">
            <span class="dash">–</span>
            <span class="square"></span>
            <input type="password" id="password" name="password" placeholder="<?php echo t('password_label'); ?>" required minlength="6">
          </div>
        </div>

        <!-- Contact Number -->
        <div class="field">
          <div class="field-label"><i class="fas fa-phone-alt"></i> <?php echo t('contact_number'); ?></div>
          <div class="input-group">
            <span class="dash">–</span>
            <span class="square"></span>
            <input type="tel" id="contactNumber" name="contact_number" placeholder="<?php echo t('contact_number'); ?>" required>
          </div>
        </div>

        <!-- Location (Full Width) -->
        <div class="field full-width">
          <div class="field-label"><i class="fas fa-map-pin"></i> <?php echo t('location'); ?></div>
          <div class="input-group">
            <span class="dash">–</span>
            <span class="square"></span>
            <input type="text" id="location" name="location" placeholder="<?php echo t('location'); ?>" required>
          </div>
        </div>
      </div>

      <!-- Create Account Button -->
      <button type="submit" class="create-btn" id="registerBtn"><?php echo t('create_account'); ?></button>
    </form>

    <!-- Login Link -->
    <div class="login-link">
      <?php echo t('already_have_account'); ?> <a href="login.php"><?php echo t('login'); ?></a>
    </div>
  </div>

  <script>
    function setRole(role) {
      const farmerBtn = document.getElementById('farmerBtn');
      const merchantBtn = document.getElementById('merchantBtn');
      const joinTitle = document.getElementById('joinTitle');
      
      if (role === 'farmer') {
        farmerBtn.classList.add('active');
        merchantBtn.classList.remove('active');
        joinTitle.innerText = '<?php echo t('join_as'); ?> <?php echo t('im_farmer'); ?>';
      } else {
        merchantBtn.classList.add('active');
        farmerBtn.classList.remove('active');
        joinTitle.innerText = '<?php echo t('join_as'); ?> <?php echo t('im_merchant'); ?>';
      }
    }

    async function registerUser(event) {
      event.preventDefault();
      
      const fullName = document.getElementById('fullName').value.trim();
      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value;
      const contactNumber = document.getElementById('contactNumber').value.trim();
      const location = document.getElementById('location').value.trim();
      const role = document.getElementById('farmerBtn').classList.contains('active') ? 'farmer' : 'merchant';
      const errorDiv = document.getElementById('errorMessages');
      const registerBtn = document.getElementById('registerBtn');
      
      // Clear previous errors
      errorDiv.classList.remove('show');
      errorDiv.innerHTML = '';
      
      // Basic validation
      if (!fullName || !email || !password || !contactNumber || !location) {
        errorDiv.innerHTML = '<strong>Error:</strong> Please fill all fields';
        errorDiv.classList.add('show');
        return;
      }
      
      if (password.length < 6) {
        errorDiv.innerHTML = '<strong>Error:</strong> Password must be at least 6 characters';
        errorDiv.classList.add('show');
        return;
      }
      
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(email)) {
        errorDiv.innerHTML = '<strong>Error:</strong> Please enter a valid email address';
        errorDiv.classList.add('show');
        return;
      }
      
      registerBtn.disabled = true;
      registerBtn.textContent = 'Creating account...';
      
      const formData = new FormData();
      formData.append('full_name', fullName);
      formData.append('email', email);
      formData.append('password', password);
      formData.append('contact_number', contactNumber);
      formData.append('location', location);
      formData.append('role', role);
      
      try {
        const response = await fetch('register_handler.php', {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        
        const result = await response.json();
        
        if (result.success) {
          window.location.href = 'dashboard.php';
        } else {
          errorDiv.innerHTML = '<strong>Registration failed:</strong><br>' + 
            (result.errors ? result.errors.join('<br>') : 'Unknown error');
          errorDiv.classList.add('show');
        }
      } catch (error) {
        console.error('Error:', error);
        errorDiv.innerHTML = '<strong>Registration failed:</strong> Network error. Please try again.';
        errorDiv.classList.add('show');
      } finally {
        registerBtn.disabled = false;
        registerBtn.textContent = '<?php echo t('create_account'); ?>';
      }
    }
  </script>
</body>
</html>