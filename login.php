<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

// If already logged in, go to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = Database::getInstance()->getConnection();
    $username = $db->real_escape_string($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $res = $db->query("SELECT * FROM users WHERE username = '$username' LIMIT 1");
    if ($res && $res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password_hash'])) {
            // Login success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            $db->query("UPDATE users SET last_login = NOW() WHERE id = " . $user['id']);
            
            header('Location: index.php');
            exit;
        }
    }
    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Back | <?= SITE_NAME ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Style -->
    <link rel="stylesheet" href="assets/css/style.css?v=1.1.2">
    <!-- Immersive UI Stack -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/0.160.0/three.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --bg-dark: #0f172a;
            --text-muted: #64748b;
            --grid-color: rgba(255, 255, 255, 0.03);
        }
        
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            overflow: hidden;
            background-color: white;
        }

        /* Left Split - Dark Grid */
        .split-left {
            flex: 1;
            background-color: var(--bg-dark);
            background-image: 
                linear-gradient(var(--grid-color) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid-color) 1px, transparent 1px);
            background-size: 40px 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: white;
            padding: 4rem;
            position: relative;
        }

        .split-left::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 50% 50%, transparent 20%, rgba(15, 23, 42, 0.8) 100%);
            pointer-events: none;
        }

        .hero-content {
            text-align: center;
            max-width: 500px;
            z-index: 10;
        }

        .hero-logo {
            margin-bottom: 2rem;
        }

        .hero-logo i {
            font-size: 3.5rem;
            color: white;
            opacity: 0.9;
        }

        .hero-title {
            font-size: 2.25rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            letter-spacing: -0.02em;
        }

        .hero-title span {
            color: #93c5fd;
        }

        .hero-description {
            color: #94a3b8;
            font-size: 1rem;
            line-height: 1.6;
            font-weight: 400;
        }

        /* Right Split - Login Form */
        .split-right {
            width: 480px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: white;
            z-index: 20;
            box-shadow: -10px 0 30px rgba(0,0,0,0.05);
        }

        .form-container {
            width: 100%;
            max-width: 360px;
        }

        .welcome-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }

        .welcome-subtitle {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-bottom: 2.5rem;
        }

        .form-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-wrapper i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.1rem;
        }

        .form-control-custom {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.8rem;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            color: #0f172a;
            transition: all 0.2s;
            background-color: #f8fafc;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--primary);
            background-color: white;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .btn-signin {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 0.85rem;
            border-radius: 10px;
            font-weight: 700;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.2s;
            font-size: 0.95rem;
            margin-top: 2rem;
        }

        .btn-signin:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);
        }

        .footer-links {
            display: flex;
            justify-content: space-between;
            margin-top: 1.5rem;
            font-size: 0.8rem;
        }

        .footer-links a {
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        .secured-badge {
            margin-top: 3rem;
            text-align: center;
            font-size: 0.75rem;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .secured-badge i {
            color: #10b981;
        }

        @media (max-width: 992px) {
            .split-left { display: none; }
            .split-right { width: 100%; }
        }
    </style>
</head>
<body>
    <div id="three-bg" style="z-index: 0; opacity: 0.6;"></div>

    <div class="split-left" style="background: transparent;">
        <div class="hero-content">
            <div class="hero-logo">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <h1 class="hero-title">Your <span>SEO ranking</span> command centre</h1>
            <p class="hero-description">
                Monitor backlinks, manage outreach, and track performance metrics — all in one unified platform.
            </p>
        </div>
    </div>

    <div class="split-right">
        <div class="form-container">
            <h2 class="welcome-title">Welcome back</h2>
            <p class="welcome-subtitle">Sign in to your admin account</p>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 px-3 small mb-4" style="border-radius: 8px;">
                    <i class="bi bi-exclamation-circle me-2"></i><?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-wrapper">
                        <i class="bi bi-person"></i>
                        <input type="text" name="username" class="form-control-custom" placeholder="Enter your username" required autocomplete="off">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-wrapper">
                        <i class="bi bi-shield-lock"></i>
                        <input type="password" name="password" class="form-control-custom" placeholder="Enter your password" required>
                    </div>
                </div>

                <button type="submit" class="btn-signin">
                    <i class="bi bi-box-arrow-in-right"></i> Sign In
                </button>
            </form>

            <div class="footer-links">
                <a href="#"><i class="bi bi-arrow-left me-1"></i> Back to Website</a>
                <a href="#">Need help?</a>
            </div>

            <div class="secured-badge">
                <i class="bi bi-shield-check"></i> Secured admin area
            </div>
        </div>
    </div>
    <script src="assets/js/visuals.js"></script>
    <script>
        // Specific Login Animations
        document.addEventListener('DOMContentLoaded', function() {
            gsap.from('.hero-content > *', {
                duration: 1.2,
                y: 50,
                opacity: 0,
                stagger: 0.2,
                ease: "expo.out"
            });
            
            gsap.from('.split-right', {
                duration: 1,
                x: 100,
                opacity: 0,
                ease: "power3.out",
                delay: 0.5
            });
            
            gsap.from('.form-container > *', {
                duration: 0.8,
                y: 20,
                opacity: 0,
                stagger: 0.1,
                ease: "power2.out",
                delay: 0.8
            });
        });
    </script>
</body>
</html>
