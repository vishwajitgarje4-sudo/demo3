<?php
// login.php
require_once 'config.php';
require_once 'language.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KisanVyapar · <?php echo t('login'); ?></title>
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

    .login-card {
      max-width: 450px;
      width: 100%;
      background: #ffffff;
      border-radius: 48px;
      box-shadow: 0 30px 50px -20px #1a4a2d99;
      padding: 2.5rem;
      border: 1px solid #bfdec0;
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
    }

    .lang-btn.active {
      background: #22693c;
      color: white;
      border-color: #0e4a1f;
    }

    .logo {
      text-align: center;
      margin-bottom: 0.5rem;
    }

    .logo h1 {
      font-size: 2.8rem;
      color: #1b4f2b;
    }

    .tagline {
      text-align: center;
      color: #356f45;
      font-size: 1rem;
      border-bottom: 2px solid #d1efd1;
      padding-bottom: 1.2rem;
      margin-bottom: 1.5rem;
    }

    .error-messages {
      background: #ffebee;
      border: 2px solid #ef9a9a;
      border-radius: 28px;
      padding: 1rem;
      margin-bottom: 1.5rem;
      color: #c62828;
      display: none;
    }

    .error-messages.show {
      display: block;
    }

    .role-row {
      display: flex;
      gap: 1rem;
      margin-bottom: 2rem;
    }

    .role-option {
      flex: 1;
      text-align: center;
      padding: 0.8rem;
      border-radius: 40px;
      border: 3px solid #b2dbb2;
      background: #ecf9ec;
      color: #174d26;
      font-weight: 700;
      font-size: 1.2rem;
      cursor: pointer;
      transition: 0.1s;
    }

    .role-option.active {
      background: #22693c;
      color: white;
      border-color: #0e4a1f;
    }

    .field {
      margin-bottom: 1.5rem;
    }

    .field-label {
      font-weight: 700;
      color: #1c4a2a;
      font-size: 1rem;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .input-wrapper {
      background: #f6fdf7;
      border: 2px solid #bcddbc;
      border-radius: 40px;
      padding: 0.2rem 1.2rem;
      display: flex;
      align-items: center;
    }

    .input-wrapper i {
      color: #458d5a;
      font-size: 1.2rem;
      margin-right: 10px;
    }

    .input-wrapper input {
      border: none;
      background: transparent;
      padding: 0.8rem 0;
      font-size: 1rem;
      width: 100%;
      outline: none;
    }

    .login-btn {
      background: #22693c;
      color: white;
      border: none;
      width: 100%;
      padding: 1rem;
      font-size: 1.5rem;
      font-weight: 700;
      border-radius: 50px;
      margin: 1.5rem 0 1rem;
      box-shadow: 0 6px 0 #0e3f1f;
      cursor: pointer;
      transition: 0.1s;
    }

    .login-btn:active {
      transform: translateY(4px);
      box-shadow: 0 2px 0 #0e3f1f;
    }

    .login-btn:disabled {
      opacity: 0.7;
      cursor: not-allowed;
    }

    .register-link {
      text-align: center;
      font-size: 1rem;
      color: #265b33;
      margin-bottom: 1.5rem;
    }

    .register-link a {
      color: #1a7539;
      font-weight: 700;
      text-decoration: none;
      border-bottom: 2px solid #b8e3b8;
    }

    .farm-quote {
      background: #ecf9ec;
      border-radius: 30px;
      padding: 1rem;
      border: 2px solid #b0d8b0;
      text-align: center;
      font-size: 0.95rem;
    }

    .farm-quote i {
      color: #267a41;
      margin-right: 5px;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <!-- Language Selector -->
    <div class="language-selector">
      <a href="?lang=en" class="lang-btn <?php echo $lang == 'en' ? 'active' : ''; ?>">English</a>
      <a href="?lang=hi" class="lang-btn <?php echo $lang == 'hi' ? 'active' : ''; ?>">हिन्दी</a>
      <a href="?lang=mr" class="lang-btn <?php echo $lang == 'mr' ? 'active' : ''; ?>">मराठी</a>
    </div>

    <!-- Logo -->
    <div class="logo">
      <h1>KisanVyapaar</h1>
    </div>
    <div class="tagline"><?php echo t('connecting_farmers_merchants'); ?></div>

    <!-- Error Messages -->
    <div class="error-messages" id="errorMessages"></div>

    <!-- Role Selection -->
    <div class="role-row">
      <div class="role-role-option active" id="farmerOption" onclick="setActiveRole('farmer')"><?php echo t('im_farmer'); ?></div>
      <div class="role-option" id="merchantOption" onclick="setActiveRole('merchant')"><?php echo t('im_merchant'); ?></div>
    </div>

    <!-- Login Form -->
    <form id="loginForm" onsubmit="handleLogin(event)">
      <div class="field">
        <div class="field-label"><i class="far fa-envelope"></i> <?php echo t('email_label'); ?></div>
        <div class="input-wrapper">
          <i class="far fa-envelope"></i>
          <input type="email" name="email" id="email" placeholder="<?php echo t('enter_email'); ?>" required>
        </div>
      </div>

      <div class="field">
        <div class="field-label"><i class="fas fa-lock"></i> <?php echo t('password_label'); ?></div>
        <div class="input-wrapper">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" id="password" placeholder="<?php echo t('enter_password'); ?>" required>
        </div>
      </div>

      <button type="submit" class="login-btn" id="loginBtn"><?php echo t('login'); ?></button>
    </form>

    <!-- Register Link -->
    <div class="register-link">
      <?php echo t('no_account'); ?> <a href="registration.php"><?php echo t('register'); ?></a>
    </div>

    <!-- Farm Quote -->
    <div class="farm-quote">
      <p><i class="fas fa-tractor"></i> <?php echo t('direct_from_farm'); ?><br><?php echo t('direct_from_farm_desc'); ?></p>
    </div>
  </div>

  <script>
    function setActiveRole(role) {
      const farmerEl = document.getElementById('farmerOption');
      const merchantEl = document.getElementById('merchantOption');
      
      if (role === 'farmer') {
        farmerEl.classList.add('active');
        merchantEl.classList.remove('active');
      } else {
        merchantEl.classList.add('active');
        farmerEl.classList.remove('active');
      }
    }

    async function handleLogin(event) {
      event.preventDefault();
      
      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value;
      const role = document.getElementById('farmerOption').classList.contains('active') ? 'farmer' : 'merchant';
      const errorDiv = document.getElementById('errorMessages');
      const loginBtn = document.getElementById('loginBtn');
      
      // Clear previous errors
      errorDiv.classList.remove('show');
      errorDiv.innerHTML = '';
      
      // Basic validation
      if (!email || !password) {
        errorDiv.innerHTML = '<strong>Error:</strong> Please fill all fields';
        errorDiv.classList.add('show');
        return;
      }
      
      loginBtn.disabled = true;
      loginBtn.textContent = 'Logging in...';
      
      const formData = new FormData();
      formData.append('email', email);
      formData.append('password', password);
      formData.append('role', role);
      
      try {
        const response = await fetch('login_handler.php', {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        
        const result = await response.json();
        
        if (result.success) {
          window.location.href = 'dashboard.php';
        } else {
          errorDiv.innerHTML = '<strong>Login failed:</strong><br>' + 
            (result.errors ? result.errors.join('<br>') : 'Invalid email or password');
          errorDiv.classList.add('show');
        }
      } catch (error) {
        console.error('Error:', error);
        errorDiv.innerHTML = '<strong>Login failed:</strong> Network error. Please try again.';
        errorDiv.classList.add('show');
      } finally {
        loginBtn.disabled = false;
        loginBtn.textContent = '<?php echo t('login'); ?>';
      }
    }
  </script>
</body>
</html>