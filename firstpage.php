<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mall Handling Software | Login</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* --- Reset & Base Styles --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0f172a, #1e3a8a, #2563eb);
            overflow: hidden;
            position: relative;
            padding: 20px;
        }

        /* --- Ambient Background Glow Orbs --- */
        body::before {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            background: #60a5fa;
            border-radius: 50%;
            top: -120px;
            left: -120px;
            opacity: 0.15;
            filter: blur(50px);
            z-index: 0;
        }

        body::after {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            background: #3b82f6;
            border-radius: 50%;
            bottom: -100px;
            right: -100px;
            opacity: 0.15;
            filter: blur(50px);
            z-index: 0;
        }

        /* --- Grid Animation Background --- */
        .background-animation {
            position: fixed;
            inset: 0;
            z-index: 0;
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            grid-template-rows: repeat(4, 1fr);
            place-items: center;
            opacity: 0.05;
            pointer-events: none;
        }

        /* --- Main Glassmorphism Card --- */
        .container {
            width: 100%;
            max-width: 550px;
            z-index: 1;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.11);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 20px;
            padding: 40px;
            color: #fff;
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        /* --- Logo Icon --- */
        .logo {
            width: 80px;
            height: 80px;
            background: #ffffff;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 34px;
            margin: 0 auto 20px auto;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .subtitle {
            color: #dbeafe;
            font-size: 14px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        /* --- Form Elements --- */
        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #f1f5f9;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 14px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            outline: none;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        /* Select Field Dropdown Specific Fixes */
        .input-group select option {
            background: #1e3a8a;
            color: #fff;
        }

        .input-group input:focus,
        .input-group select:focus {
            background: rgba(255, 255, 255, 0.22);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
        }

        .input-group input::placeholder {
            color: #cbd5e1;
            opacity: 0.8;
        }

        /* --- Remember Me & Forgot Password --- */
        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 13px;
        }

        .options label {
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }

        .options input[type="checkbox"] {
            accent-color: #3b82f6;
            cursor: pointer;
        }

        .options a {
            color: #fff;
            text-decoration: none;
            transition: opacity 0.2s;
        }

        .options a:hover {
            text-decoration: underline;
            opacity: 0.9;
        }

        /* --- Button --- */
        .login-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: #ffffff;
            color: #2563eb;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.25);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        /* --- Footer --- */
        .footer {
            margin-top: 30px;
            font-size: 13px;
            color: #dbeafe;
            opacity: 0.8;
        }

        .footer b {
            color: #ffffff;
        }

        .version {
            margin-top: 6px;
            font-size: 11px;
            color: #bfdbfe;
        }

        /* --- Responsive Viewports --- */
        @media(max-width: 450px) {
            .login-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

    <div class="background-animation">
        </div>

    <div class="container">
        <div class="login-card">
            
            <div class="logo">🏬</div>

            <h2>Mall Handling Software</h2>
            <p class="subtitle">Retail Management & POS System</p>

            <form action="login.php" method="POST">
                <div class="input-group">
                    <label for="role">Select Role</label>
                    <select id="role" name="role" required>
                        <option value="" disabled selected>Choose Role</option>
                        <option value="administrator">Administrator</option>
                        <option value="manager">Manager</option>
                        <option value="employee">Employee</option>
                        <option value="cashier">Cashier</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="username">Username / ID</label>
                    <input type="text" id="username" name="username" placeholder="Enter your ID or username" required autocomplete="username">
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
                </div>

                <div class="options">
                    <label>
                        <input type="checkbox" name="remember"> Remember Me
                    </label>
                    <a href="#">Forgot Password?</a>
                </div>

                <button type="submit" class="login-btn">Login</button>
            </form>

            <div class="footer">
                Developed by <b>Shivaraja J</b>
                <div class="version">Version 1.0</div>
            </div>

        </div>
    </div>

</body>
</html>