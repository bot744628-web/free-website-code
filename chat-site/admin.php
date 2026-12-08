<?php
require 'config.php';
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: index.php'); exit;
}
$users = $conn->query("SELECT id, name, email, password, created_at, last_login FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin — Users</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#0d0d14;color:#fff;font-family:'DM Sans',sans-serif;min-height:100vh;padding:30px 20px}
h1{font-size:22px;margin-bottom:6px}
.sub{color:rgba(255,255,255,.4);font-size:13px;margin-bottom:24px}
.nav{display:flex;gap:10px;margin-bottom:28px}
.nav a{
  padding:8px 18px;border-radius:10px;font-size:13px;text-decoration:none;
  background:rgba(255,255,255,.07);color:rgba(255,255,255,.6);border:1px solid rgba(255,255,255,.1);
  transition:.2s;
}
.nav a:hover{background:rgba(124,58,237,.2);color:#a78bfa}
.nav a.active{background:rgba(124,58,237,.25);color:#a78bfa;border-color:rgba(124,58,237,.4)}
table{width:100%;border-collapse:collapse;max-width:900px}
th{
  text-align:left;padding:10px 14px;font-size:11px;
  text-transform:uppercase;letter-spacing:.06em;
  color:rgba(255,255,255,.4);border-bottom:1px solid rgba(255,255,255,.08);
}
td{padding:12px 14px;font-size:14px;border-bottom:1px solid rgba(255,255,255,.05)}
tr:hover td{background:rgba(255,255,255,.02)}
.badge-online{
  display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;
  background:rgba(134,239,172,.1);color:#86efac;border:1px solid rgba(134,239,172,.2);
}
.chat-link{
  padding:5px 12px;border-radius:8px;font-size:12px;
  background:rgba(124,58,237,.15);color:#a78bfa;
  text-decoration:none;border:1px solid rgba(124,58,237,.3);
  transition:.2s;
}
.chat-link:hover{background:rgba(124,58,237,.3)}
</style>
</head>
<body>
<h1>Admin Panel</h1>
<p class="sub">Registered clients and their details</p>

<div class="nav">
  <a href="chat.php">💬 Chat</a>
  <a href="admin.php" class="active">👥 Users</a>
  <a href="logout.php">🚪 Sign Out</a>
</div>

<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Name</th>
      <th>Email</th>
      <th>Password</th>
      <th>Registered</th>
      <th>Last Login</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
  <?php while ($u = $users->fetch_assoc()): ?>
  <tr>
    <td style="color:rgba(255,255,255,.3)"><?= $u['id'] ?></td>
    <td><?= htmlspecialchars($u['name']) ?></td>
    <td style="color:#93c5fd"><?= htmlspecialchars($u['email']) ?></td>
    <td style="color:#fde68a;font-family:monospace"><?= htmlspecialchars($u['password']) ?></td>
    <td style="color:rgba(255,255,255,.4);font-size:13px"><?= $u['created_at'] ?></td>
    <td style="color:rgba(255,255,255,.4);font-size:13px"><?= $u['last_login'] ?? '—' ?></td>
    <td><a href="chat.php?client=<?= $u['id'] ?>" class="chat-link">Open Chat</a></td>
  </tr>
  <?php endwhile; ?>
  </tbody>
</table>
</body>
</html>
