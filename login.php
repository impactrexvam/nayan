<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header("Location: admin/dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password_hash, role, badge_number FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['badge_number'] = $user['badge_number'];
            header("Location: admin/dashboard.php");
            exit();
        } else {
            $error = "Invalid credentials. Unauthorized access will be logged.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NAYAN AI - Authorized Personnel Only</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/style.css">
    <!-- GSAP for animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
</head>
<body class="flex items-center justify-center min-h-screen relative overflow-hidden">
    
    <div class="cyber-grid"></div>

    <!-- Glowing Background Elements -->
    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-cyan-500/10 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="login-box glass-panel p-10 w-full max-w-md relative z-10 border border-cyan-500/30">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-black cyber-font neon-text-blue tracking-wider mb-2">NAYAN<span class="text-purple-500 neon-text-purple">AI</span></h1>
            <p class="text-slate-400 text-sm tracking-[0.2em] uppercase">Nepal Police Cyber Intelligence</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-500/20 border border-red-500/50 text-red-400 px-4 py-3 rounded mb-6 text-sm flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="space-y-6">
            <div>
                <label class="block text-cyan-400 text-xs font-bold mb-2 uppercase tracking-wider cyber-font">Agent ID / Username</label>
                <input type="text" name="username" class="cyber-input" placeholder="e.g., admin_nayan" required>
            </div>
            
            <div>
                <label class="block text-cyan-400 text-xs font-bold mb-2 uppercase tracking-wider cyber-font">Passcode</label>
                <input type="password" name="password" class="cyber-input" placeholder="••••••••" required>
            </div>

            <div class="pt-4">
                <button type="submit" class="cyber-btn w-full">INITIALIZE CONNECTION</button>
            </div>
        </form>

        <div class="mt-8 text-center border-t border-slate-800 pt-4">
            <p class="text-xs text-slate-500">SYSTEM V.2083 | ENCRYPTED CONNECTION</p>
        </div>
    </div>

    <script>
        // Entry animation
        gsap.from(".login-box", {
            duration: 1, 
            y: 50, 
            opacity: 0, 
            ease: "power3.out"
        });
        
        // Glitch effect on title occasionally
        setInterval(() => {
            if(Math.random() > 0.8) {
                gsap.to("h1", {
                    x: () => Math.random() * 4 - 2,
                    duration: 0.1,
                    yoyo: true,
                    repeat: 3
                });
            }
        }, 3000);
    </script>
</body>
</html>
