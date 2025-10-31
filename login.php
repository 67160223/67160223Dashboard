<?php
// --- START: Code from Block 2 ---
require __DIR__ . '/config_mysqli.php';
require __DIR__ . '/csrf.php';
// --- END: Code from Block 2 ---
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in | Blocky Data Console</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* --- Minecraft Color Variables --- */
        :root {
            --mc-grass: #6c8a4c; /* Background */
            --mc-wood: #8B7454; /* Card Background */
            --mc-stone: #A0A0A0; /* Input Background */
            --mc-dark-border: #3F2F18; /* Dark Wood / Dirt Border */
            --mc-dark-text: #222222; 
            --mc-light-text: #FFFFFF;
            --mc-shadow-dark: rgba(0, 0, 0, 0.4);
        }

        body {
            font-family: monospace; /* Retro/Blocky Font */
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: var(--mc-grass); 
            transition: background-color 0.3s;
        }
        
        /* Minecraft Container Style */
        .login-container {
            background-color: var(--mc-wood);
            padding: 30px;
            border-radius: 4px; /* Blocky corners */
            border: 3px solid var(--mc-dark-border); /* Dark wood border */
            box-shadow: 
                inset 0 0 0 2px var(--mc-wood), /* Inner frame */
                6px 6px 0 0 var(--mc-dark-border); /* 3D block shadow */
            text-align: center;
            width: 100%;
            max-width: 380px;
            color: var(--mc-light-text);
        }
        
        .login-container h2 {
            margin-bottom: 25px;
            font-size: 28px;
            color: var(--mc-light-text);
            font-weight: bold;
            text-shadow: 2px 2px var(--mc-dark-border); /* Blocky shadow on text */
            letter-spacing: 2px;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        /* Minecraft Input Style */
        .form-group input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid var(--mc-dark-border);
            background-color: var(--mc-stone); /* Stone Block color */
            border-radius: 2px;
            font-size: 16px;
            color: var(--mc-dark-text);
            box-shadow: inset 1px 1px 0 0 rgba(0, 0, 0, 0.1);
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 12px;
            color: var(--mc-light-text);
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 1px 1px var(--mc-dark-border);
        }
        
        /* Checkbox and Links */
        .remember-me { justify-content: flex-start; margin-bottom: 25px; }
        .remember-me input[type="checkbox"] { margin-right: 10px; width: auto; accent-color: var(--mc-dark-border); }
        .remember-me label { font-size: 14px; color: var(--mc-light-text); text-transform: none; letter-spacing: normal; text-shadow: none; }
        
        /* Minecraft Button Style (Blocky with 3D press effect) */
        .sign-in-arrow-btn {
            /* Base style */
            background-color: var(--mc-stone);
            border-radius: 4px; 
            width: 60px;
            height: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 20px auto 25px auto;
            cursor: pointer;
            border: 3px solid var(--mc-dark-border);
            box-shadow: 3px 3px 0 0 var(--mc-dark-border); /* 3D effect */
            transition: all 0.1s;
        }
        
        /* Press effect on hover/active */
        .sign-in-arrow-btn:hover {
            background-color: #6d5b43; /* Darker wood/stone on hover */
            box-shadow: 1px 1px 0 0 var(--mc-dark-border); /* Shadow shrinks */
            transform: translate(2px, 2px); /* Button moves down and right */
        }
        .sign-in-arrow-btn i { color: var(--mc-dark-text); font-size: 24px; text-shadow: 1px 1px var(--mc-shadow-dark); }
        
        /* Links */
        .links { font-size: 13px; color: var(--mc-light-text); margin-top: 15px; }
        .links a {
            color: #ffda6a; /* Gold/Yellow Link Color */
            text-decoration: none;
            margin: 0 5px;
            transition: color 0.3s ease;
            text-shadow: 1px 1px var(--mc-dark-border);
        }
        .links a:hover { color: #fff8e1; }

        /* Alerts - Make them Blocky */
        .alert { 
            border-radius: 2px; 
            border: 2px solid; 
            box-shadow: 2px 2px 0 0 var(--mc-dark-border);
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .alert-success { background-color: #4A6C47; border-color: #3F2F18; color: var(--mc-light-text); } /* Dark Grass Block for Success */
        .alert-danger { background-color: #8D2525; border-color: #5A1717; color: var(--mc-light-text); } /* Nether Brick / Redstone */

        /* Demo Text */
        .demo-text {
            margin-top: 20px; 
            font-size: 14px;
            color: var(--mc-light-text);
            text-align: center;
            text-shadow: 1px 1px var(--mc-dark-border);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>BLOCKY LOGIN</h2>

        <?php if (!empty($_SESSION['flash_success'])): ?>
          <div class="alert alert-success py-3">
            <?php echo htmlspecialchars($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash'])): ?>
          <div class="alert alert-danger py-2">
            <?php echo htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?>
          </div>
        <?php endif; ?>
        
        <form method="post" action="login_process.php" novalidate>
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
            
            <div class="form-group">
                <label for="email">Email</label> 
                <input type="email" id="email" name="email" placeholder="steve@minecraft.com" required> 
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="dirtblock123" required> 
            </div>

            <button class="sign-in-arrow-btn" type="submit">
                <!-- ใช้รูปขวาน/ดาบ หรือสัญลักษณ์ที่สื่อถึงการเข้าสู่ระบบ -->
                <i class="fas fa-hammer"></i> 
            </button>
        </form>
        <div class="links">
            <!-- เปลี่ยน alert() เป็น custom message box หรือลิงก์ไปยังหน้าเพจ -->
            <a href="#">CAN'T SIGN IN?</a>
            <br>
            <a href="register.php">CREATE ACCOUNT</a>
        </div>
    </div>

    <div class="demo-text">
        ⚒️ DATA CONSOLE ACCESS ⚒️
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
