<?php
require 'config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) && !isset($_SESSION['is_admin'])) {
    echo json_encode(['error' => 'not logged in']); exit;
}

$myId    = (int)$_SESSION['user_id'];
$isAdmin = $_SESSION['is_admin'] ?? false;
$action  = $_GET['action'] ?? $_POST['action'] ?? '';

// ── GET MESSAGES ──────────────────────────────────────────────
if ($action === 'get_messages') {
    $lastId   = (int)($_GET['last_id']   ?? 0);
    $chatWith = (int)($_GET['chat_with'] ?? 0);

    // Determine the two parties
    if ($isAdmin) {
        // Admin reads conversation between admin(0) and client($chatWith)
        $partyA = 0;
        $partyB = $chatWith;
    } else {
        // Client reads their conversation with admin(0)
        $partyA = $myId;
        $partyB = 0;
    }

    $stmt = $conn->prepare("
        SELECT id, sender_id, sender_name, message, sent_at
        FROM messages
        WHERE id > ?
          AND (
            (sender_id = ? AND receiver_id = ?)
            OR
            (sender_id = ? AND receiver_id = ?)
          )
        ORDER BY sent_at ASC
        LIMIT 50
    ");
    $stmt->bind_param('iiiii', $lastId, $partyA, $partyB, $partyB, $partyA);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    echo json_encode(['messages' => $rows]);
    exit;
}

// ── SEND MESSAGE ──────────────────────────────────────────────
if ($action === 'send') {
    $message  = trim($_POST['message']   ?? '');
    $chatWith = (int)($_POST['chat_with'] ?? 0);

    if (!$message) { echo json_encode(['error' => 'empty']); exit; }

    $senderName = $_SESSION['user_name'];
    $isLink     = (preg_match('/https?:\/\/[^\s]+/', $message)) ? 1 : 0;

    if ($isAdmin) {
        $senderId   = 0;
        $receiverId = $chatWith;
    } else {
        $senderId   = $myId;
        $receiverId = 0; // always to admin
    }

    $stmt = $conn->prepare("
        INSERT INTO messages (sender_id, sender_name, receiver_id, message, is_link)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param('isisi', $senderId, $senderName, $receiverId, $message, $isLink);
    $stmt->execute();
    echo json_encode(['ok' => true, 'id' => $conn->insert_id]);
    exit;
}

echo json_encode(['error' => 'unknown action']);
