<?php
// PHP includes assumed to be available:
require __DIR__ . '/config_mysqli.php';
require __DIR__ . '/csrf.php';

// Start the session if not already started (required for flash messages and CSRF)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minecraft Registration</title>
    <!-- Using Google Font for a blocky/pixel feel -->
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Minecraft Color Palette */
        :root {
            --color-dirt: #966b4d;
            --color-grass: #72a73b;
            --color-wood: #a18a59;
            --color-stone: #9e9e9e;
            --color-border: #444;
        }

        /* Base Blocky Styles */
        body {
            font-family: 'Press Start 2P', monospace;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            /* Background: Simple dirt/grass gradient */
            background: linear-gradient(to bottom, var(--color-grass) 0%, var(--color-dirt) 50%, var(--color-dirt) 100%);
            padding: 20px 0;
            color: #fff; /* White text for contrast */
            text-shadow: 2px 2px 0 var(--color-border);
        }
        
        /* The main dialog box (The crafting table / wood sign) */
        .block-container {
            background-color: var(--color-wood);
            padding: 30px;
            border-radius: 0; /* Must be square */
            box-shadow: 
                -6px -6px 0 0 #000, /* Top-left shadow/bevel */
                6px 6px 0 0 #000; /* Bottom-right shadow/bevel */
            border: 4px solid var(--color-border);
            text-align: center;
            width: 100%;
            max-width: 450px;
        }

        .block-container h2 {
            margin-bottom: 25px;
            font-size: 16px;
            color: #fff;
            text-shadow: 3px 3px 0 #3b3b3b;
            letter-spacing: -2px;
        }
        
        /* Input Field Styling */
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            font-size: 10px;
            color: #fff;
            text-shadow: 1px 1px 0 var(--color-border);
            text-transform: uppercase;
            letter-spacing: 0;
            margin-bottom: 5px;
            display: block;
        }

        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid var(--color-border);
            background-color: #fff; /* White paper/text block */
            border-radius: 0;
            font-size: 14px;
            color: #333;
            box-shadow: 2px 2px 0 0 #555; /* Inner recessed shadow */
            font-family: Arial, sans-serif; /* Readable font for typing */
        }
        
        .form-group input:focus {
            outline: none;
            border-color: var(--color-grass);
            box-shadow: 2px 2px 0 0 var(--color-grass);
        }

        /* Minecraft Button */
        .block-btn {
            background-color: var(--color-stone);
            border: 4px solid var(--color-border);
            border-radius: 0;
            width: 80px;
            height: 80px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 25px auto;
            cursor: pointer;
            transition: all 0.1s ease;
            text-shadow: none;
            box-shadow: 
                -4px -4px 0 0 #000, 
                4px 4px 0 0 #000;
        }
        
        /* Button Pressed/Hover Effect */
        .block-btn:hover {
            background-color: var(--color-grass);
            transform: translate(2px, 2px);
            box-shadow: 
                -2px -2px 0 0 #000, 
                2px 2px 0 0 #000;
        }
        
        .block-btn i {
            color: #fff;
            font-size: 32px;
            text-shadow: 2px 2px 0 var(--color-border);
        }

        /* Link Styling */
        .links {
            font-size: 10px;
            color: #fff;
            margin-top: 10px;
            text-shadow: 1px 1px 0 var(--color-border);
        }
        .links a {
            color: #fff;
            text-decoration: none;
            margin: 0 5px;
            border-bottom: 2px solid var(--color-grass);
            padding-bottom: 2px;
            transition: color 0.2s ease;
        }
        .links a:hover { 
            color: var(--color-grass); 
            border-color: #fff;
        }
        
        /* Flash Message - Keep it Bootstrap but blend colors */
        .alert.alert-danger {
            border-radius: 0;
            border: 2px solid red;
            background-color: #ffcccc;
            color: #cc0000;
            font-family: Arial, sans-serif;
            font-size: 14px;
            text-shadow: none;
        }
        
        /* Password Strength Bar - Blocky look */
        .progress {
            height: 10px;
            border-radius: 0;
            border: 1px solid var(--color-border);
            background-color: #ccc;
            box-shadow: 1px 1px 0 #555 inset;
        }
        .progress-bar {
            border-radius: 0;
        }
        
        #password-strength-text {
            font-family: 'Press Start 2P', monospace;
            font-size: 8px;
            text-shadow: none;
            margin-top: 5px !important;
        }

        .demo-text {
            margin-top: 25px;
            font-size: 10px;
            color: #fff;
            text-shadow: 2px 2px 0 var(--color-border);
            text-align: center;
            letter-spacing: -1px;
        }
    </style>
</head>
<body>
    <div class="block-container">
        <h2>REGISTER NEW MINER</h2> 

        <?php if (!empty($_SESSION['flash'])): ?>
          <div class="alert alert-danger py-2">
            <?php echo htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?>
          </div>
        <?php endif; ?>
        
        <form method="post" action="register_process.php" novalidate>
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
            
            <div class="form-group">
                <label for="fullname">Explorer Name</label> 
                <input class="form-control" type="text" id="fullname" name="fullname" placeholder="Steve or Alex" required>
            </div>

            <div class="form-group">
                <label for="email">Spawn Location (Email)</label> 
                <input class="form-control" type="email" id="email" name="email" placeholder="block_id@world.net" required> 
            </div>
            
            <div class="form-group">
                <label for="password">Security Code (Password)</label>
                <input class="form-control" type="password" id="password" name="password" placeholder="Must be strong!" required> 
            </div>

            <!-- Password Strength Indicator -->
            <div class="mb-2" style="margin-top: -10px;"> 
                <div class="progress">
                    <div id="password-strength-bar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small id="password-strength-text" class="form-text float-end mt-1"></small>
            </div>
            
            <div class="form-group" style="margin-top: 20px;"> 
                <label for="confirm_password">Confirm Security Code</label>
                <input class="form-control" type="password" id="confirm_password" name="confirm_password" placeholder="" required> 
            </div>

            <button class="block-btn" type="submit">
                <i class="fas fa-arrow-right"></i>
            </button>
        </form>

        <div class="links">
            <a href="login.php">ALREADY HAVE A WORLD? SIGN IN</a>
        </div>
    </div>

    <div class="demo-text">
        Crafting Account GUI ⛏️
    </div>
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// JavaScript for Password Strength Check (same logic, updated text/colors)
document.getElementById('password').addEventListener('keyup', function() {
    var password = this.value;
    var strengthBar = document.getElementById('password-strength-bar');
    var strengthText = document.getElementById('password-strength-text');

    // 1. Reset bar and text
    strengthBar.style.width = '0%';
    strengthBar.classList.remove('bg-danger', 'bg-warning', 'bg-success');
    strengthText.innerHTML = '';
    strengthText.className = 'form-text float-end mt-1'; // Reset class

    if (password.length === 0) {
        return; // Exit if empty
    }

    // 2. Calculate score
    var score = 0;
    if (password.length >= 8) score++;      // Length 8+
    if (password.match(/[a-z]/)) score++;  // Lowercase
    if (password.match(/[A-Z]/)) score++;  // Uppercase
    if (password.match(/[0-9]/)) score++;  // Number
    if (password.match(/[^a-zA-Z0-9]/)) score++; // Special char

    // 3. Update UI based on score
    switch (score) {
        case 0:
        case 1:
        case 2:
            strengthBar.style.width = '33%';
            strengthBar.classList.add('bg-danger');
            strengthText.innerHTML = 'WEAK';
            strengthText.classList.add('text-danger');
            break;
        case 3:
        case 4:
            strengthBar.style.width = '66%';
            strengthBar.classList.add('bg-warning');
            strengthText.innerHTML = 'MEDIUM';
            strengthText.classList.add('text-warning');
            break;
        case 5:
            strengthBar.style.width = '100%';
            strengthBar.classList.add('bg-success');
            strengthText.innerHTML = 'STRONG';
            strengthText.classList.add('text-success');
            break;
    }
});
</script>
</body>
</html>
<?php
// PHP includes assumed to be available:
require __DIR__ . '/config_mysqli.php';
require __DIR__ . '/csrf.php';

// Start the session if not already started (required for flash messages and CSRF)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minecraft Registration</title>
    <!-- Using Google Font for a blocky/pixel feel -->
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Minecraft Color Palette */
        :root {
            --color-dirt: #966b4d;
            --color-grass: #72a73b;
            --color-wood: #a18a59;
            --color-stone: #9e9e9e;
            --color-border: #444;
        }

        /* Base Blocky Styles */
        body {
            font-family: 'Press Start 2P', monospace;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            /* Background: Simple dirt/grass gradient */
            background: linear-gradient(to bottom, var(--color-grass) 0%, var(--color-dirt) 50%, var(--color-dirt) 100%);
            padding: 20px 0;
            color: #fff; /* White text for contrast */
            text-shadow: 2px 2px 0 var(--color-border);
        }
        
        /* The main dialog box (The crafting table / wood sign) */
        .block-container {
            background-color: var(--color-wood);
            padding: 30px;
            border-radius: 0; /* Must be square */
            box-shadow: 
                -6px -6px 0 0 #000, /* Top-left shadow/bevel */
                6px 6px 0 0 #000; /* Bottom-right shadow/bevel */
            border: 4px solid var(--color-border);
            text-align: center;
            width: 100%;
            max-width: 450px;
        }

        .block-container h2 {
            margin-bottom: 25px;
            font-size: 16px;
            color: #fff;
            text-shadow: 3px 3px 0 #3b3b3b;
            letter-spacing: -2px;
        }
        
        /* Input Field Styling */
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            font-size: 10px;
            color: #fff;
            text-shadow: 1px 1px 0 var(--color-border);
            text-transform: uppercase;
            letter-spacing: 0;
            margin-bottom: 5px;
            display: block;
        }

        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid var(--color-border);
            background-color: #fff; /* White paper/text block */
            border-radius: 0;
            font-size: 14px;
            color: #333;
            box-shadow: 2px 2px 0 0 #555; /* Inner recessed shadow */
            font-family: Arial, sans-serif; /* Readable font for typing */
        }
        
        .form-group input:focus {
            outline: none;
            border-color: var(--color-grass);
            box-shadow: 2px 2px 0 0 var(--color-grass);
        }

        /* Minecraft Button */
        .block-btn {
            background-color: var(--color-stone);
            border: 4px solid var(--color-border);
            border-radius: 0;
            width: 80px;
            height: 80px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 25px auto;
            cursor: pointer;
            transition: all 0.1s ease;
            text-shadow: none;
            box-shadow: 
                -4px -4px 0 0 #000, 
                4px 4px 0 0 #000;
        }
        
        /* Button Pressed/Hover Effect */
        .block-btn:hover {
            background-color: var(--color-grass);
            transform: translate(2px, 2px);
            box-shadow: 
                -2px -2px 0 0 #000, 
                2px 2px 0 0 #000;
        }
        
        .block-btn i {
            color: #fff;
            font-size: 32px;
            text-shadow: 2px 2px 0 var(--color-border);
        }

        /* Link Styling */
        .links {
            font-size: 10px;
            color: #fff;
            margin-top: 10px;
            text-shadow: 1px 1px 0 var(--color-border);
        }
        .links a {
            color: #fff;
            text-decoration: none;
            margin: 0 5px;
            border-bottom: 2px solid var(--color-grass);
            padding-bottom: 2px;
            transition: color 0.2s ease;
        }
        .links a:hover { 
            color: var(--color-grass); 
            border-color: #fff;
        }
        
        /* Flash Message - Keep it Bootstrap but blend colors */
        .alert.alert-danger {
            border-radius: 0;
            border: 2px solid red;
            background-color: #ffcccc;
            color: #cc0000;
            font-family: Arial, sans-serif;
            font-size: 14px;
            text-shadow: none;
        }
        
        /* Password Strength Bar - Blocky look */
        .progress {
            height: 10px;
            border-radius: 0;
            border: 1px solid var(--color-border);
            background-color: #ccc;
            box-shadow: 1px 1px 0 #555 inset;
        }
        .progress-bar {
            border-radius: 0;
        }
        
        #password-strength-text {
            font-family: 'Press Start 2P', monospace;
            font-size: 8px;
            text-shadow: none;
            margin-top: 5px !important;
        }

        .demo-text {
            margin-top: 25px;
            font-size: 10px;
            color: #fff;
            text-shadow: 2px 2px 0 var(--color-border);
            text-align: center;
            letter-spacing: -1px;
        }
    </style>
</head>
<body>
    <div class="block-container">
        <h2>REGISTER NEW MINER</h2> 

        <?php if (!empty($_SESSION['flash'])): ?>
          <div class="alert alert-danger py-2">
            <?php echo htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?>
          </div>
        <?php endif; ?>
        
        <form method="post" action="register_process.php" novalidate>
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
            
            <div class="form-group">
                <label for="fullname">Explorer Name</label> 
                <input class="form-control" type="text" id="fullname" name="fullname" placeholder="Steve or Alex" required>
            </div>

            <div class="form-group">
                <label for="email">Spawn Location (Email)</label> 
                <input class="form-control" type="email" id="email" name="email" placeholder="block_id@world.net" required> 
            </div>
            
            <div class="form-group">
                <label for="password">Security Code (Password)</label>
                <input class="form-control" type="password" id="password" name="password" placeholder="Must be strong!" required> 
            </div>

            <!-- Password Strength Indicator -->
            <div class="mb-2" style="margin-top: -10px;"> 
                <div class="progress">
                    <div id="password-strength-bar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small id="password-strength-text" class="form-text float-end mt-1"></small>
            </div>
            
            <div class="form-group" style="margin-top: 20px;"> 
                <label for="confirm_password">Confirm Security Code</label>
                <input class="form-control" type="password" id="confirm_password" name="confirm_password" placeholder="" required> 
            </div>

            <button class="block-btn" type="submit">
                <i class="fas fa-arrow-right"></i>
            </button>
        </form>

        <div class="links">
            <a href="login.php">ALREADY HAVE A WORLD? SIGN IN</a>
        </div>
    </div>

    <div class="demo-text">
        Crafting Account GUI ⛏️
    </div>
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// JavaScript for Password Strength Check (same logic, updated text/colors)
document.getElementById('password').addEventListener('keyup', function() {
    var password = this.value;
    var strengthBar = document.getElementById('password-strength-bar');
    var strengthText = document.getElementById('password-strength-text');

    // 1. Reset bar and text
    strengthBar.style.width = '0%';
    strengthBar.classList.remove('bg-danger', 'bg-warning', 'bg-success');
    strengthText.innerHTML = '';
    strengthText.className = 'form-text float-end mt-1'; // Reset class

    if (password.length === 0) {
        return; // Exit if empty
    }

    // 2. Calculate score
    var score = 0;
    if (password.length >= 8) score++;      // Length 8+
    if (password.match(/[a-z]/)) score++;  // Lowercase
    if (password.match(/[A-Z]/)) score++;  // Uppercase
    if (password.match(/[0-9]/)) score++;  // Number
    if (password.match(/[^a-zA-Z0-9]/)) score++; // Special char

    // 3. Update UI based on score
    switch (score) {
        case 0:
        case 1:
        case 2:
            strengthBar.style.width = '33%';
            strengthBar.classList.add('bg-danger');
            strengthText.innerHTML = 'WEAK';
            strengthText.classList.add('text-danger');
            break;
        case 3:
        case 4:
            strengthBar.style.width = '66%';
            strengthBar.classList.add('bg-warning');
            strengthText.innerHTML = 'MEDIUM';
            strengthText.classList.add('text-warning');
            break;
        case 5:
            strengthBar.style.width = '100%';
            strengthBar.classList.add('bg-success');
            strengthText.innerHTML = 'STRONG';
            strengthText.classList.add('text-success');
            break;
    }
});
</script>
</body>
</html>
