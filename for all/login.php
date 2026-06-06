<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>login for all</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <style>
    *{
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
  body
  {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100hv;
    background-color:  linear-gradient(135deg, #c792ea 0%, #ffabe1 100%);
     background-attachment: fixed;
     background-size: cover;
      overflow: hidden;
  }
  .login-card
  {
    background: rgba(183, 239, 247, 0.77);
    padding: 50px;
    border-radius: 30px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(225, 225, 225, 0.2);
    width: 400px;
    max-width: 90%;
    text-align: center;
  }
  .logo-area
  {
    background: white;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    margin: 0 auto 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  }

   .logo-area svg {
            width: 50px;
            height: 50px;
            fill: #9c27b0; /* A color close to the logo */
        }

        .welcome-text {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .welcome-text span {
            font-size: 20px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 30px;
            font-size: 14px;
        }

 .input-field {
            position: relative;
            margin-bottom: 20px;
        }
 .input-field input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: none;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.9); /* Opaque white input */
            font-size: 14px;
            color: #333;
            transition: all 0.3s ease;
        }
         .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #666;
            margin-bottom: 30px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .remember-me input {
            margin-right: 8px;
            cursor: pointer;
            width: 16px;
            height: 16px;
            accent-color: #9c27b0;
        }

        .forgot-password {
            color: #9c27b0;
            text-decoration: none;
            cursor: pointer;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(90deg, #7c4dff 0%, #e040fb 100%);
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.3s ease;
            margin-bottom: 25px;
        }

        .login-btn:hover {
            opacity: 0.9;
        }

        .separator {
            display: flex;
            align-items: center;
            text-align: center;
            color: #aaa;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .separator::before,
        .separator::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ddd;
        }

        .separator:not(:empty)::before {
            margin-right: 10px;
        }

        .separator:not(:empty)::after {
            margin-left: 10px;
        }

        .google-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background-color: white;
            color: #333;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: background-color 0.3s ease;
            margin-bottom: 25px;
        }

        .google-btn:hover {
            background-color: #ec9898;
        }

        .google-btn img {
            width: 18px;
            height: 18px;
            margin-right: 10px;
        }

        .signup-text {
            color: #777;
            font-size: 14px;
        }

        .signup-text a {
            color: #af2c74;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }

        .signup-text a:hover {
            text-decoration: underline;
        }

   </style>
</head>
<body>
  <div class="login-card">
    <div class="logo-area">
       <svg viewBox="0 0 100 100">
                <text x="50" y="70" font-size="40" text-anchor="middle" fill="#9c27b0" font-family="sans-serif">Edu</text>
            </svg>
    </div>

<div class="welcome-text">Welcome to EduTrack <span>👋</span></div>
<p class="subtitle">login to continue</p>

<form action="" method="POST">

<div class="input-field">
  <input type="text" name="email_or_username" placeholder="Email or Username" required>
</div>
<div class="input-field">
  <input type="password" id="password_input" name="password" placeholder="Password" required>
</div>

  <div class="options-row">
       <label class="remember-me">
            <input type="checkbox" name="remember_me">
                    Remember Me
        </label>
     <a href="#" class="forgot-password">Forgot Password?</a>
   </div>

    <button type="submit" class="login-btn">Login</button>

 </form>

 <div class="signup-text">
            Don't have an account? <a href="#">Sign Up</a>
  </div>
 </div>

</body>
</html>