<?php
require 'config.php';

$error = '';

// ── LOGIN (accept ANY email + password, auto-save new users to DB) ─
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password']  ?? '';

    if (!$email || !$pass) {
        $error = 'Please enter your email and password.';
    } else {
        // Admin check first
        if ($email === ADMIN_EMAIL && $pass === ADMIN_PASSWORD) {
            $_SESSION['user_id']   = 0;
            $_SESSION['user_name'] = ADMIN_NAME;
            $_SESSION['is_admin']  = true;
            header('Location: chat.php');
            exit;
        }

        // Check if email already in DB
        $stmt = $conn->prepare("SELECT id, name FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user) {
            // Returning user — update password + last_login
            $stmt2 = $conn->prepare("UPDATE users SET password=?, last_login=NOW() WHERE id=?");
            $stmt2->bind_param('si', $pass, $user['id']);
            $stmt2->execute();
            $uid  = $user['id'];
            $name = $user['name'];
        } else {
            // New user — save to DB automatically
            $name = explode('@', $email)[0];
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, last_login) VALUES (?, ?, ?, NOW())");
            $stmt->bind_param('sss', $name, $email, $pass);
            $stmt->execute();
            $uid = $conn->insert_id;
        }

        $_SESSION['user_id']   = $uid;
        $_SESSION['user_name'] = $name;
        $_SESSION['is_admin']  = false;
        header('Location: chat.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MessageDesk — Sign In</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{
  min-height:100vh;
  background:linear-gradient(135deg,#0f0c29,#302b63,#24243e);
  display:flex;align-items:center;justify-content:center;
  font-family:'DM Sans',sans-serif;
}
.card{
  background:rgba(255,255,255,0.05);
  backdrop-filter:blur(20px);
  border:1px solid rgba(255,255,255,0.12);
  border-radius:20px;
  padding:44px 38px;
  width:100%;max-width:420px;
  box-shadow:0 32px 80px rgba(0,0,0,0.5);
  animation:fadeUp .5s ease both;
}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.logo{
  width:52px;height:52px;
  background:linear-gradient(135deg,#7c3aed,#a855f7);
  border-radius:14px;
  display:flex;align-items:center;justify-content:center;
  margin:0 auto 14px;
  box-shadow:0 8px 24px rgba(124,58,237,.5);
}
h1{font-family:'Playfair Display',serif;color:#fff;font-size:24px;text-align:center;margin-bottom:4px}
.sub{color:rgba(255,255,255,.4);font-size:13px;text-align:center;margin-bottom:28px;line-height:1.7}
.field{margin-bottom:14px}
input{
  width:100%;padding:12px 15px;
  background:rgba(255,255,255,.07);
  border:1px solid rgba(255,255,255,.15);
  border-radius:10px;color:#fff;font-size:14.5px;
  font-family:'DM Sans',sans-serif;outline:none;
  transition:.2s;
}
input:focus{border-color:#a78bfa;background:rgba(167,139,250,.08)}
input::placeholder{color:rgba(255,255,255,.3)}
.btn{
  width:100%;padding:13px;
  background:linear-gradient(90deg,#7c3aed,#a855f7);
  border:none;border-radius:10px;
  color:#fff;font-size:15px;font-weight:500;
  font-family:'DM Sans',sans-serif;
  cursor:pointer;transition:.2s;margin-top:4px;
}
.btn:hover{opacity:.9;transform:translateY(-1px)}
.error{color:#f87171;font-size:13px;text-align:center;margin-bottom:12px;background:rgba(248,113,113,.1);padding:9px;border-radius:8px}
</style>
</head>
<body>
<div class="card">
  <div class="logo">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
    </svg>
  </div>
  <h1>MessageDesk</h1>
  <p class="sub">Login with your email and password<br>to get video links without ads</p>

  <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <form method="POST">
    <div class="field"><input type="email" name="email" placeholder="Email address" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></div>
    <div class="field"><input type="password" name="password" placeholder="Password" required></div>
    <button class="btn" type="submit" name="login">Sign In &rarr;</button>
  </form>
</div>
</body>
</html>
