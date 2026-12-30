<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

if (sff_is_logged_in()) {
    header('Location: admin.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = (string)($_POST['csrf'] ?? '');
    if (!sff_verify_csrf($csrf)) {
        $error = 'Invalid security token. Please refresh and try again.';
    } else {
        $user = trim((string)($_POST['username'] ?? ''));
        $pass = (string)($_POST['password'] ?? '');
        $cfg = sff_get_admin_config();

        if ($user === ($cfg['username'] ?? 'admin') && password_verify($pass, (string)($cfg['password_hash'] ?? ''))) {
            session_regenerate_id(true);
            $_SESSION['sff_admin_logged_in'] = true;
            $_SESSION['sff_admin_user'] = $user;
            header('Location: admin.php');
            exit;
        }
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Safe Future Foundation</title>
    <link rel="icon" type="image/png" href="assets/logonew.png">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 1.5rem;
            background: linear-gradient(145deg, var(--forest-950) 0%, var(--forest-800) 55%, var(--emerald-600) 100%);
        }
        .login-card {
            width: min(100%, 440px);
            background: var(--surface);
            border-radius: var(--radius-lg);
            padding: 2.5rem 2.2rem;
            box-shadow: var(--shadow-lg);
            position: relative;
            z-index: 2;
        }
        .login-logo {
            width: 74px;
            height: 74px;
            border-radius: 20px;
            margin: 0 auto 1.1rem;
            padding: 6px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-xs);
        }
        .login-logo img { width: 100%; height: 100%; object-fit: contain; }
        .login-card h1 {
            font-family: 'Fraunces', serif;
            text-align: center;
            font-size: 1.65rem;
            color: var(--forest-900);
        }
        .login-sub {
            text-align: center;
            color: var(--ink-soft);
            font-size: 0.88rem;
            margin: 0.3rem 0 1.6rem;
        }
        .login-error {
            background: var(--danger-soft);
            color: var(--danger);
            border: 1px solid rgba(220, 38, 38, 0.25);
            border-radius: 11px;
            padding: 0.7rem 0.9rem;
            font-size: 0.86rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .login-hint {
            margin-top: 1.3rem;
            padding: 0.75rem 0.95rem;
            border-radius: 12px;
            background: var(--emerald-50);
            border: 1px solid var(--border);
            font-size: 0.8rem;
            color: var(--ink-muted);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-logo">
            <img src="assets/logonew.png" alt="SL Waldren Logo">
        </div>
        <h1>Admin Portal</h1>
        <p class="login-sub">Safe Future Foundation — Surakshitha Hetak</p>

        <?php if ($error !== ''): ?>
            <div class="login-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post" action="login.php" style="display:flex;flex-direction:column;gap:1rem;">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(sff_csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
            <div class="form-field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" class="form-input" value="admin" required autocomplete="username">
            </div>
            <div class="form-field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" class="form-input" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-emerald" style="width:100%;margin-top:0.35rem;">Sign In</button>
        </form>

        <div class="login-hint">
            <strong>Default login:</strong> <code>admin</code> / <code>pipu123</code><br>
            You can change this password inside <strong>Admin → Security</strong> after signing in.
        </div>

        <div style="text-align:center;margin-top:1.1rem;">
            <a href="index.php" style="font-size:0.86rem;font-weight:700;color:var(--forest-700);">← Back to Website</a>
        </div>
    </div>
</body>
</html>
