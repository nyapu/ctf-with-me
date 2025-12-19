<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Broken Auth CTF | Secure Login</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    
    .container {
      display: flex;
      width: 100%;
      max-width: 1000px;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }
    
    .left-panel {
      flex: 1;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 50px;
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    
    .logo {
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 30px;
      display: flex;
      align-items: center;
    }
    
    .logo i {
      margin-right: 10px;
      font-size: 32px;
    }
    
    .ctf-info {
      margin-top: 40px;
    }
    
    .ctf-info h3 {
      font-size: 22px;
      margin-bottom: 15px;
      color: #ffd700;
    }
    
    .ctf-info ul {
      list-style: none;
    }
    
    .ctf-info li {
      margin-bottom: 10px;
      padding-left: 20px;
      position: relative;
    }
    
    .ctf-info li:before {
      content: "•";
      color: #ffd700;
      font-size: 24px;
      position: absolute;
      left: 0;
      top: -5px;
    }
    
    .login-panel {
      flex: 1;
      padding: 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    
    .login-header {
      text-align: center;
      margin-bottom: 40px;
    }
    
    .login-header h1 {
      font-size: 32px;
      color: #333;
      margin-bottom: 10px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    .login-header p {
      color: #666;
      font-size: 16px;
    }
    
    .form-group {
      margin-bottom: 25px;
    }
    
    .form-group label {
      display: block;
      margin-bottom: 8px;
      color: #555;
      font-weight: 500;
      font-size: 14px;
    }
    
    .form-control {
      width: 100%;
      padding: 14px 20px;
      border: 2px solid #e0e0e0;
      border-radius: 10px;
      font-size: 16px;
      transition: all 0.3s;
      background: #f8f9fa;
    }
    
    .form-control:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
      background: white;
    }
    
    .password-container {
      position: relative;
    }
    
    .toggle-password {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #667eea;
      cursor: pointer;
      font-size: 18px;
    }
    
    .btn-login {
      width: 100%;
      padding: 16px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 18px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      margin-top: 10px;
    }
    
    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }
    
    .btn-login:active {
      transform: translateY(0);
    }
    
    .security-tips {
      margin-top: 30px;
      padding: 20px;
      background: #f0f4ff;
      border-radius: 10px;
      border-left: 4px solid #667eea;
    }
    
    .security-tips h4 {
      color: #333;
      margin-bottom: 10px;
      font-size: 16px;
    }
    
    .security-tips p {
      color: #666;
      font-size: 13px;
      line-height: 1.5;
    }
    
    .watermark {
      position: fixed;
      bottom: 20px;
      right: 20px;
      color: rgba(255, 255, 255, 0.7);
      font-size: 12px;
      font-style: italic;
    }
    
    .codewithnyapu1010 {
      position: fixed;
      top: 20px;
      left: 50%;
      transform: translateX(-50%);
      color: rgba(255, 255, 255, 0.8);
      font-size: 14px;
      font-weight: 500;
      background: rgba(0, 0, 0, 0.2);
      padding: 8px 20px;
      border-radius: 20px;
      backdrop-filter: blur(5px);
      z-index: 1000;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .container {
        flex-direction: column;
      }
      
      .left-panel {
        padding: 30px;
      }
      
      .login-panel {
        padding: 30px;
      }
      
      .codewithnyapu1010 {
        top: 10px;
        font-size: 12px;
      }
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <!-- Watermark Top Center -->
  <div class="codewithnyapu1010">
    <i class="fas fa-code"></i> codewithnyapu1010 CTF Challenge
  </div>
  
  <div class="container">
    <!-- Left Panel -->
    <div class="left-panel">
      <div class="logo">
        <i class="fas fa-shield-alt"></i> BrokenAuth CTF
      </div>
      
      <h2>Welcome to the Security Challenge</h2>
      <p style="margin-top: 15px; line-height: 1.6;">
        This is a controlled environment designed to teach web application security. 
        Test your skills in finding authentication vulnerabilities.
      </p>
      
      <div class="ctf-info">
        <h3><i class="fas fa-flag"></i> Challenge Objectives</h3>
        <ul>
          <li>Identify authentication weaknesses</li>
          <li>Test session management flaws</li>
          <li>Bypass access controls</li>
          <li>Understand secure coding practices</li>
        </ul>
      </div>
    </div>
    
    <!-- Login Panel -->
    <div class="login-panel">
      <div class="login-header">
        <h1>Secure Login</h1>
        <p>Enter your credentials to access the dashboard</p>
      </div>
      
      <form method="POST" action="login.php">
        <div class="form-group">
          <label for="username"><i class="fas fa-user"></i> Username</label>
          <input type="text" id="username" name="username" class="form-control" placeholder="Enter your username" required>
        </div>
        
        <div class="form-group">
          <label for="password"><i class="fas fa-lock"></i> Password</label>
          <div class="password-container">
            <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
            <button type="button" class="toggle-password" id="togglePassword">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>
        
        <button type="submit" class="btn-login">
          <i class="fas fa-sign-in-alt"></i> Login to Dashboard
        </button>
      </form>
      
      <div class="security-tips">
        <h4><i class="fas fa-lightbulb"></i> Security Tip</h4>
        <p>Always validate session data server-side and implement proper access controls. Never trust client-side data for authentication decisions.</p>
      </div>
    </div>
  </div>
  
  <!-- Watermark Bottom Right -->
  <div class="watermark">
    Created by codewithnyapu1010 • CTF Challenge v1.0
  </div>
  
  <script>
    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    
    togglePassword.addEventListener('click', function() {
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });
    
    // Form validation feedback
    const form = document.querySelector('form');
    const inputs = document.querySelectorAll('.form-control');
    
    inputs.forEach(input => {
      input.addEventListener('blur', function() {
        if(this.value.trim() === '') {
          this.style.borderColor = '#e74c3c';
        } else {
          this.style.borderColor = '#2ecc71';
        }
      });
      
      input.addEventListener('input', function() {
        if(this.value.trim() !== '') {
          this.style.borderColor = '#667eea';
        }
      });
    });
    
    // Add some dynamic effects
    document.addEventListener('DOMContentLoaded', function() {
      const container = document.querySelector('.container');
      container.style.opacity = '0';
      container.style.transform = 'translateY(20px)';
      
      setTimeout(() => {
        container.style.transition = 'opacity 0.5s, transform 0.5s';
        container.style.opacity = '1';
        container.style.transform = 'translateY(0)';
      }, 100);
    });
  </script>
</body>
</html>
