<?php
require 'config.php';
if (!isset($_SESSION['user_id']) && !isset($_SESSION['is_admin'])) {
    header('Location: index.php'); exit;
}
$myId     = (int)$_SESSION['user_id'];
$myName   = htmlspecialchars($_SESSION['user_name']);
$isAdmin  = $_SESSION['is_admin'] ?? false;

// Admin: pick which client to chat with (default first)
$chatWithId = 0; // admin talks TO client id X; client always talks to 0 (admin)
if ($isAdmin) {
    $chatWithId = isset($_GET['client']) ? (int)$_GET['client'] : 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MessageDesk — Chat</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{height:100vh;display:flex;flex-direction:column;background:#0d0d14;font-family:'DM Sans',sans-serif;color:#fff}
/* Header */
.header{
  display:flex;align-items:center;justify-content:space-between;
  padding:14px 20px;
  background:rgba(255,255,255,.03);
  border-bottom:1px solid rgba(255,255,255,.07);
  flex-shrink:0;
}
.header-left{display:flex;align-items:center;gap:12px}
.logo-icon{
  width:38px;height:38px;border-radius:11px;
  background:linear-gradient(135deg,#7c3aed,#a855f7);
  display:flex;align-items:center;justify-content:center;
  box-shadow:0 4px 16px rgba(124,58,237,.4);
}
.site-title{font-family:'Playfair Display',serif;font-size:17px}
.chat-with{font-size:12px;color:rgba(255,255,255,.4)}
.chat-with span{color:#a78bfa}
.badge{
  padding:5px 13px;border-radius:20px;font-size:12px;
  background:rgba(124,58,237,.15);border:1px solid rgba(124,58,237,.3);color:#a78bfa;
}
.logout-btn{
  padding:5px 13px;border-radius:20px;font-size:12px;
  background:rgba(248,113,113,.08);border:1px solid rgba(248,113,113,.2);color:#f87171;
  cursor:pointer;text-decoration:none;
}
/* Layout */
.layout{display:flex;flex:1;overflow:hidden}
/* Sidebar (admin only) */
.sidebar{
  width:230px;flex-shrink:0;
  background:rgba(255,255,255,.02);
  border-right:1px solid rgba(255,255,255,.07);
  overflow-y:auto;padding:16px 12px;
  display:flex;flex-direction:column;gap:6px;
}
.sidebar-title{font-size:11px;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:.08em;padding:0 6px;margin-bottom:4px}
.client-item{
  padding:9px 12px;border-radius:10px;cursor:pointer;
  display:flex;flex-direction:column;gap:2px;
  border:1px solid transparent;transition:.15s;text-decoration:none;
}
.client-item:hover{background:rgba(255,255,255,.05)}
.client-item.active{background:rgba(124,58,237,.15);border-color:rgba(124,58,237,.3)}
.client-name{font-size:14px;color:#fff}
.client-email{font-size:11px;color:rgba(255,255,255,.35)}
/* Messages */
.chat-area{flex:1;display:flex;flex-direction:column;overflow:hidden}
.messages{flex:1;overflow-y:auto;padding:20px 20px 8px;display:flex;flex-direction:column;gap:14px}
.msg{display:flex;flex-direction:column}
.msg.me{align-items:flex-end}
.msg.them{align-items:flex-start}
.msg-meta{font-size:11px;color:rgba(255,255,255,.3);margin-bottom:3px;padding:0 4px}
.bubble{
  max-width:70%;padding:10px 15px;border-radius:18px;font-size:14.5px;line-height:1.55;word-break:break-word;
}
.me .bubble{
  background:linear-gradient(135deg,#6d28d9,#9333ea);
  border-radius:18px 18px 4px 18px;
  box-shadow:0 4px 20px rgba(109,40,217,.35);
}
.them .bubble{
  background:rgba(255,255,255,.07);
  border:1px solid rgba(255,255,255,.08);
  border-radius:18px 18px 18px 4px;
}
.bubble a{color:#93c5fd;text-decoration:underline;word-break:break-all}
/* Input */
.input-bar{
  padding:14px 20px 18px;
  border-top:1px solid rgba(255,255,255,.07);
  flex-shrink:0;
}
.input-row{display:flex;gap:10px;align-items:flex-end}
textarea{
  flex:1;padding:11px 15px;
  background:rgba(255,255,255,.06);
  border:1px solid rgba(255,255,255,.1);
  border-radius:12px;color:#fff;font-size:14.5px;
  font-family:'DM Sans',sans-serif;outline:none;resize:none;
  line-height:1.5;min-height:44px;max-height:110px;
  transition:border .2s;
}
textarea:focus{border-color:#a78bfa}
textarea::placeholder{color:rgba(255,255,255,.25)}
.send-btn{
  width:44px;height:44px;flex-shrink:0;
  background:#6d28d9;border:none;border-radius:12px;
  cursor:pointer;display:flex;align-items:center;justify-content:center;
  transition:.2s;
}
.send-btn:hover{background:#7c3aed;transform:scale(1.05)}
.hint{font-size:11px;color:rgba(255,255,255,.2);text-align:center;margin-top:7px}
::-webkit-scrollbar{width:4px}
::-webkit-scrollbar-thumb{background:rgba(255,255,255,.1);border-radius:4px}
@keyframes bounce{0%,80%,100%{transform:translateY(0);opacity:.4}40%{transform:translateY(-5px);opacity:1}}
.typing-dots span{
  display:inline-block;width:7px;height:7px;border-radius:50%;
  background:rgba(255,255,255,.4);margin:0 2px;
}
.typing-dots span:nth-child(1){animation:bounce 1.2s 0s infinite}
.typing-dots span:nth-child(2){animation:bounce 1.2s .2s infinite}
.typing-dots span:nth-child(3){animation:bounce 1.2s .4s infinite}
</style>
</head>
<body>

<div class="header">
  <div class="header-left">
    <div class="logo-icon">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
      </svg>
    </div>
    <div>
      <div class="site-title">MessageDesk</div>
      <div class="chat-with">
        <?php if ($isAdmin): ?>
          <?php if ($chatWithId > 0):
            $cr = $conn->query("SELECT name,email FROM users WHERE id=$chatWithId")->fetch_assoc();
            echo "Chatting with <span>" . htmlspecialchars($cr['name']) . "</span>";
          else: echo "Select a client"; endif; ?>
        <?php else: ?>
          Chatting with <span>Admin</span>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div style="display:flex;gap:8px;align-items:center">
    <div class="badge"><?= $myName ?></div>
    <a href="logout.php" class="logout-btn">Sign Out</a>
  </div>
</div>

<div class="layout">

<?php if ($isAdmin): ?>
<!-- SIDEBAR: list of clients -->
<div class="sidebar">
  <div class="sidebar-title">Clients</div>
  <?php
  $clients = $conn->query("SELECT id,name,email FROM users ORDER BY created_at DESC");
  while ($c = $clients->fetch_assoc()):
    $active = ($chatWithId == $c['id']) ? 'active' : '';
  ?>
  <a href="chat.php?client=<?= $c['id'] ?>" class="client-item <?= $active ?>">
    <span class="client-name"><?= htmlspecialchars($c['name']) ?></span>
    <span class="client-email"><?= htmlspecialchars($c['email']) ?></span>
  </a>
  <?php endwhile; ?>
</div>
<?php endif; ?>

<div class="chat-area">
  <div class="messages" id="messages">
    <!-- loaded by JS -->
    <div id="typing" style="display:none">
      <div class="msg them">
        <div class="msg-meta">Typing…</div>
        <div class="bubble"><span class="typing-dots"><span></span><span></span><span></span></span></div>
      </div>
    </div>
  </div>

  <div class="input-bar">
    <div class="input-row">
      <textarea id="msgInput" placeholder="Type a message or paste a link…" rows="1"
        oninput="autoResize(this)" onkeydown="handleKey(event)"></textarea>
      <button class="send-btn" onclick="sendMessage()">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
        </svg>
      </button>
    </div>
    <div class="hint">Enter to send · Shift+Enter for new line · Links are clickable</div>
  </div>
</div>

</div><!-- layout -->

<script>
const MY_ID      = <?= $myId ?>;
const IS_ADMIN   = <?= $isAdmin ? 'true' : 'false' ?>;
const CHAT_WITH  = <?= $isAdmin ? $chatWithId : 0 ?>;
let lastId = 0;

function autoResize(el) {
  el.style.height = 'auto';
  el.style.height = Math.min(el.scrollHeight, 110) + 'px';
}

function handleKey(e) {
  if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
}

function formatMsg(text) {
  return text.replace(/https?:\/\/[^\s]+/g, url => `<a href="${url}" target="_blank" rel="noopener">${url}</a>`)
             .replace(/\n/g, '<br>');
}

function renderMessage(m) {
  const isMe = parseInt(m.sender_id) === MY_ID;
  const time  = new Date(m.sent_at).toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
  return `<div class="msg ${isMe?'me':'them'}">
    <div class="msg-meta">${m.sender_name} · ${time}</div>
    <div class="bubble">${formatMsg(m.message)}</div>
  </div>`;
}

function loadMessages() {
  // For admin, only load if a client is selected
  if (IS_ADMIN && CHAT_WITH === 0) return;

  fetch(`api.php?action=get_messages&last_id=${lastId}&chat_with=${CHAT_WITH}`)
    .then(r => r.json())
    .then(data => {
      if (data.messages && data.messages.length > 0) {
        const box  = document.getElementById('messages');
        const typo = document.getElementById('typing');
        data.messages.forEach(m => {
          const el = document.createElement('div');
          el.innerHTML = renderMessage(m);
          box.insertBefore(el.firstChild, typo);
          lastId = Math.max(lastId, parseInt(m.id));
        });
        box.scrollTop = box.scrollHeight;
      }
    });
}

function sendMessage() {
  const input = document.getElementById('msgInput');
  const text  = input.value.trim();
  if (!text) return;
  if (IS_ADMIN && CHAT_WITH === 0) { alert('Select a client first.'); return; }

  fetch('api.php', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: `action=send&message=${encodeURIComponent(text)}&chat_with=${CHAT_WITH}`
  })
  .then(r => r.json())
  .then(() => { input.value = ''; input.style.height = '44px'; loadMessages(); });
}

// Poll every 2 seconds
loadMessages();
setInterval(loadMessages, 2000);
</script>
</body>
</html>
