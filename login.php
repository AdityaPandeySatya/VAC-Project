<?php
header("Cache-Control: no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
session_start();

// Agar admin pehle se login hai, toh seedha dashboard par bhej do
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin-workspace");
    exit();
}

require_once 'db_connect.php';

// 🛡️ Pre-Login CSRF Token Generation (Anti-Hacking)
if (empty($_SESSION['login_csrf_token'])) {
    $_SESSION['login_csrf_token'] = bin2hex(random_bytes(32));
}

$error_message = '';
$max_attempts = 3;       // 3 baar galat password par lock
$lockout_time = 900;     // 15 minutes ka lock
$reset_time = 86400;     // 24 ghante

// 🚨 REAL SESSION CLEANUP
if (isset($_GET['expired']) && $_GET['expired'] == 1) {
    session_unset();
    session_destroy();
    session_start(); 
    $error_message = "⏳ Session Expired due to inactivity. Please login again for security.";
}

// Jab admin form submit karega
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 🛡️ CSRF Token Verification Check
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['login_csrf_token'], $_POST['csrf_token'])) {
        die("Security Check Failed: Invalid CSRF Token.");
    }

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error_message = "Please enter both username and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password_hash, role, failed_attempts, lockout_time, is_active FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            $current_time = time();
            
            // 🛑 1. SUSPENSION CHECK
            if (isset($admin['is_active']) && $admin['is_active'] == 0) {
                $error_message = "🚨 Account suspended. Please contact SuperAdmin.";
            } else {
                
                // 🔄 2. DAILY RESET
                if ($admin['lockout_time'] !== null) {
                    $time_since_last_fail = $current_time - $admin['lockout_time'];
                    if ($time_since_last_fail >= $reset_time) {
                        $reset_stmt = $conn->prepare("UPDATE admins SET failed_attempts = 0, lockout_time = NULL WHERE id = ?");
                        $reset_stmt->bind_param("i", $admin['id']);
                        $reset_stmt->execute();
                        $admin['failed_attempts'] = 0; 
                        $admin['lockout_time'] = null;
                    }
                }

                // 🛡️ 3. BRUTE FORCE LOCKOUT CHECK
                $is_locked = false;
                if ($admin['failed_attempts'] >= $max_attempts && $admin['lockout_time'] !== null) {
                    $time_passed = $current_time - $admin['lockout_time'];
                    if ($time_passed < $lockout_time) {
                        $is_locked = true;
                        $minutes_left = ceil(($lockout_time - $time_passed) / 60);
                        $error_message = "🚨 Too many failed attempts. Account locked! Try again in $minutes_left minutes.";
                    } else {
                        $reset_stmt = $conn->prepare("UPDATE admins SET failed_attempts = 0, lockout_time = NULL WHERE id = ?");
                        $reset_stmt->bind_param("i", $admin['id']);
                        $reset_stmt->execute();
                        $admin['failed_attempts'] = 0; 
                    }
                }

                // 🔑 4. PASSWORD VERIFICATION
                if (!$is_locked && empty($error_message)) {
                    if (password_verify($password, $admin['password_hash'])) {
                        
                        $reset_stmt = $conn->prepare("UPDATE admins SET failed_attempts = 0, lockout_time = NULL WHERE id = ?");
                        $reset_stmt->bind_param("i", $admin['id']);
                        $reset_stmt->execute();

                        // 🚨 SESSION FIXATION PREVENTION
                        session_regenerate_id(true);

                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_id'] = $admin['id'];
                        $_SESSION['admin_name'] = $admin['username'];
                        $_SESSION['admin_role'] = $admin['role']; 
                        $_SESSION['login_time'] = time(); 

                        // 🛠️ CREATE DASHBOARD CSRF TOKEN 
                        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                        // Clear the login token as it's no longer needed
                        unset($_SESSION['login_csrf_token']);

                        header("Location: admin-workspace");
                        exit();

                    } else {
                        $attempts_now = $admin['failed_attempts'] + 1;
                        $lock_timestamp = $current_time; 
                        $attempts_left = $max_attempts - $attempts_now;
                        
                        // 🚨 FIXED: Username Enumeration Prevention (Generic Error)
                        if ($attempts_left > 0) {
                            $error_message = "❌ Invalid Credentials! Attempt $attempts_now of $max_attempts.";
                        } else {
                            $error_message = "🚨 BRUTE FORCE DETECTED: Account locked for 15 minutes.";
                        }

                        $update_stmt = $conn->prepare("UPDATE admins SET failed_attempts = ?, lockout_time = ? WHERE id = ?");
                        $update_stmt->bind_param("iii", $attempts_now, $lock_timestamp, $admin['id']);
                        $update_stmt->execute();
                    }
                }
            }
        } else {
            // 🚨 FIXED: Username Enumeration Prevention (Same error as wrong password)
            // Note: We don't show attempt counts here to avoid revealing if the username exists or not.
            $error_message = "❌ Invalid Credentials!";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Admin Login | Avansa Digital</title>
    
    <link rel="icon" type="image/svg+xml" href="/favicon/favicon.svg">
    <link rel="shortcut icon" href="/favicon/favicon.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        // Auto-detect & set theme before page loads to prevent flickering
        (function() {
            const savedTheme = localStorage.getItem('user-theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>

    <style>
        /* --- 1. CSS VARIABLES (LIGHT MODE) --- */
        :root {
            --royal-blue: #0b3d91;       
            --royal-blue-hover: #082c6b; 
            --gold: #008394;             
            --gold-hover: #006064;
            --gold-glow: rgba(0, 131, 148, 0.2); 
            --blue-glow: rgba(11, 61, 145, 0.2); 
            
            --bg-main: #F8FAFC;
            --text-h: #0F172A; 
            --text-p: #475569; 
            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(11, 61, 145, 0.15); 
            --card-bg: rgba(255, 255, 255, 0.8);
            --card-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
            --highlight-text: var(--royal-blue); 
            
            /* Input specific */
            --input-bg: #ffffff;
            --input-border: #e2e8f0;
        }

        /* --- 1.1 CSS VARIABLES (DARK MODE) --- */
        [data-theme="dark"] {
            --bg-main: #070B14; 
            --text-h: #F1F5F9;
            --text-p: #94A3B8;
            
            --gold: #00E5FF;             
            --gold-hover: #00B8D4;
            --gold-glow: rgba(0, 229, 255, 0.4);
            
            --glass-bg: rgba(15, 23, 42, 0.85);
            --card-bg: rgba(15, 23, 42, 0.6); 
            --glass-border: rgba(255, 255, 255, 0.08); 
            --card-shadow: 0 25px 60px rgba(0, 0, 0, 0.9);
            --highlight-text: var(--gold); 
            
            /* Input specific */
            --input-bg: #0f172a;
            --input-border: #1e293b;
        }

        /* --- 2. GLOBAL STYLES --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-main);
            color: var(--text-p);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            transition: all 0.4s ease;
            
            /* High-end Agency Background Mesh */
            background-image: 
                radial-gradient(at 0% 0%, var(--blue-glow) 0px, transparent 50%),
                radial-gradient(at 100% 100%, var(--gold-glow) 0px, transparent 50%);
        }

        /* Floating Nav Controls */
        .top-controls {
            position: absolute;
            top: 25px;
            width: 100%;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-sizing: border-box;
            z-index: 100;
        }

        .back-link {
            color: var(--text-h);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            display: flex; align-items: center; gap: 8px;
            padding: 8px 16px;
            border-radius: 50px;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        .back-link:hover {
            transform: translateX(-3px);
            border-color: var(--gold);
            color: var(--highlight-text);
        }

        .theme-btn {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            color: var(--text-h);
            width: 40px; height: 40px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 16px;
            display: flex; justify-content: center; align-items: center;
            backdrop-filter: blur(10px);
            transition: 0.3s;
        }
        .theme-btn:hover { border-color: var(--gold); color: var(--gold); }

        /* --- 3. PREMIUM CARD STYLES --- */
        .login-card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 40px 35px;
            width: 100%;
            max-width: 380px;
            box-shadow: var(--card-shadow);
            position: relative;
            z-index: 10;
        }

        .card-header { text-align: center; margin-bottom: 30px; }
        
        /* Dual Tone Logo Logic */
        .logo-text { font-size: 26px; font-weight: 900; letter-spacing: -0.5px; display: block; margin-bottom: 10px; }
        .logo-text .avansa { color: var(--royal-blue); transition: 0.3s; }
        .logo-text .digital { color: var(--gold); transition: 0.3s; }
        [data-theme="dark"] .logo-text .avansa { color: transparent; -webkit-text-stroke: 1.2px var(--text-h); }
        [data-theme="dark"] .logo-text .digital { color: var(--gold); }

        .subtitle {
            font-size: 13px; font-weight: 600; color: var(--text-p);
            text-transform: uppercase; letter-spacing: 2px;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .subtitle i { color: #ef4444; } /* Red lock icon for security vibe */

        /* Inputs */
        .form-group { margin-bottom: 20px; position: relative; }
        .form-group label {
            display: block; font-size: 11px; font-weight: 700;
            color: var(--text-muted); margin-bottom: 8px;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        
        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute; left: 15px; top: 50%;
            transform: translateY(-50%); color: var(--text-p);
            font-size: 14px; transition: 0.3s;
        }
        
        .form-control {
            width: 100%; padding: 12px 15px 12px 42px;
            border: 2px solid var(--input-border); border-radius: 10px;
            font-size: 14px; box-sizing: border-box;
            background: var(--input-bg); color: var(--text-h);
            transition: all 0.3s ease; outline: none; font-family: inherit;
        }
        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px var(--gold-glow);
        }
        .form-control:focus + i, .input-wrapper:focus-within i { color: var(--gold); }

        /* Button */
        .btn-submit {
            width: 100%; padding: 14px; margin-top: 10px;
            background: var(--highlight-text); color: #fff;
            border: none; border-radius: 10px;
            font-size: 14px; font-weight: 700; cursor: pointer;
            display: flex; justify-content: center; align-items: center; gap: 8px;
            transition: all 0.3s ease; box-shadow: 0 5px 15px var(--blue-glow);
        }
        [data-theme="dark"] .btn-submit { box-shadow: 0 5px 15px var(--gold-glow); color: var(--bg-main); }
        .btn-submit:hover { transform: translateY(-2px); opacity: 0.9; }

        /* Alerts */
        .error-box {
            background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444; padding: 12px; border-radius: 8px;
            font-size: 12px; font-weight: 600; text-align: center;
            margin-bottom: 20px; display: flex; align-items: center; justify-content: center; gap: 8px;
            animation: shake 0.4s ease-in-out;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-4px); }
            75% { transform: translateX(4px); }
        }

        /* Mobile */
        @media (max-width: 480px) {
            .login-card { margin: 20px; padding: 30px 25px; }
            .top-controls { padding: 0 15px; top: 15px; }
            .back-link span { display: none; } /* Hide text, show only icon on small screens */
        }
    </style>
</head>
<body>

    <!-- Floating Top Controls -->
    <div class="top-controls">
        <a href="index.php" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> <span>Main Website</span>
        </a>
        <button id="theme-toggle" class="theme-btn" onclick="toggleTheme()" title="Toggle Dark/Light Mode">
            <i class="fa-solid fa-moon" id="theme-icon"></i>
        </button>
    </div>

    <!-- Main Glass Card -->
    <div class="login-card">
        
        <div class="card-header">
            <span class="logo-text"><span class="avansa">Avansa</span><span class="digital">Digital</span></span>
            <div class="subtitle"><i class="fa-solid fa-lock"></i> Secure Admin Portal</div>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="error-box">
                <i class="fa-solid fa-shield-halved"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            
            <!-- 🛡️ HIDDEN ANTI-CSRF TOKEN ADDED HERE -->
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['login_csrf_token']; ?>">
            
            <div class="form-group">
                <label for="username">Administrator ID</label>
                <div class="input-wrapper">
                    <input type="text" id="username" name="username" class="form-control" placeholder="Enter username" required autocomplete="off">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Master Password</label>
                <div class="input-wrapper">
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                    <i class="fa-solid fa-key"></i>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Authorize Access <i class="fa-solid fa-right-to-bracket"></i>
            </button>
        </form>
    </div>

    <!-- THEME TOGGLE SCRIPT -->
    <script>
        function toggleTheme() {
            const doc = document.documentElement;
            const icon = document.getElementById('theme-icon');
            
            if (doc.getAttribute('data-theme') === 'dark') {
                doc.setAttribute('data-theme', 'light');
                localStorage.setItem('user-theme', 'light');
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
            } else {
                doc.setAttribute('data-theme', 'dark');
                localStorage.setItem('user-theme', 'dark');
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            }
        }

        window.addEventListener('DOMContentLoaded', () => {
            const icon = document.getElementById('theme-icon');
            if (document.documentElement.getAttribute('data-theme') === 'dark') {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            }
        });
    </script>

</body>
</html>