<!DOCTYPE html>
<html>
<head>
  <title>SQL Injection Lab | codewithnyapu1010</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
    body { background: linear-gradient(135deg, #1a2980, #26d0ce); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    .container { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); width: 400px; }
    h2 { color: #1a2980; text-align: center; margin-bottom: 25px; font-size: 28px; }
    .form-group { margin-bottom: 20px; }
    label { display: block; color: #333; margin-bottom: 8px; font-weight: 500; }
    input { width: 100%; padding: 12px 15px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px; transition: 0.3s; }
    input:focus { outline: none; border-color: #26d0ce; box-shadow: 0 0 0 3px rgba(38, 208, 206, 0.2); }
    button { width: 100%; padding: 14px; background: linear-gradient(135deg, #1a2980, #26d0ce); color: white; border: none; border-radius: 8px; font-size: 18px; font-weight: 600; cursor: pointer; transition: 0.3s; margin-top: 10px; }
    button:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(26, 41, 128, 0.3); }
    .watermark { text-align: center; margin-top: 25px; color: #888; font-size: 14px; font-style: italic; border-top: 1px solid #eee; padding-top: 15px; }
    .codewithnyapu1010 { position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.9); padding: 8px 15px; border-radius: 20px; font-weight: bold; color: #1a2980; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
  </style>
</head>
<body>
  <div class="codewithnyapu1010">codewithnyapu1010</div>
  
  <div class="container">
    <h2>SQL Injection Lab</h2>
    <form method="POST" action="login.php">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>
      </div>
      <button type="submit">Login</button>
    </form>
    <div class="watermark">Security Lab by codewithnyapu1010</div>
  </div>
</body>
</html>
