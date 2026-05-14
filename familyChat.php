<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT f.id, f.name 
    FROM families f 
    JOIN user_families uf ON f.id = uf.family_id 
    WHERE uf.user_id = ?
");
$stmt->execute([$user_id]);
$currentFamily = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_GET['action'])) {
    if ($_GET['action'] == 'send' && $_SERVER['REQUEST_METHOD'] == 'POST' && $currentFamily) {
        $msg = trim($_POST['message']);
        if (!empty($msg)) {
            $stmt = $conn->prepare("INSERT INTO family_messages (family_id, user_id, message) VALUES (?, ?, ?)");
            $stmt->execute([$currentFamily['id'], $user_id, $msg]);
            echo "success";
        }
        exit;
    }

    if ($_GET['action'] == 'fetch' && $currentFamily) {
        $stmt = $conn->prepare("
            SELECT m.message, m.created_at, u.name, u.id as sender_id
            FROM family_messages m
            JOIN users u ON m.user_id = u.id
            WHERE m.family_id = ?
            ORDER BY m.created_at ASC
            LIMIT 50
        ");
        $stmt->execute([$currentFamily['id']]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($messages as $m) {
            $isMe = ($m['sender_id'] == $user_id) ? 'sent' : 'received';
            echo '<div class="message ' . $isMe . '">';
            echo '<strong>' . htmlspecialchars($m['name']) . ':</strong> ';
            echo '<span>' . htmlspecialchars($m['message']) . '</span>';
            echo '<small>' . date('H:i', strtotime($m['created_at'])) . '</small>';
            echo '</div>';
        }
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Game</title>
            <link rel="stylesheet" href="css/main.css">
            <link rel="stylesheet" href="css/familyChat.css">
            <link rel="shortcut icon" href="img/icon.png" type="image/x-icon">
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Lemonada:wght@300..700&family=Pacifico&display=swap" rel="stylesheet">
    </head>
    <body>
        <nav>
            <div class="score">Score: <?php echo isset($current_rank) ? $current_rank : 0; ?></div>

            <div class="menuButton">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>

            <div class="menuBox">
                <a href="home.php">Home Page</a>
                <a href="familyChat.php">Family Chat</a>
                <a href="leaderboard.php">Leaderboard</a>
                <a href="family.php">Manage Family</a>
                <a href="memories.php">Memories</a>
                <a href="logout.php">Log Out</a>
            </div>
        </nav>

        <div class="chat-container">
            <?php if ($currentFamily): ?>
                <h2 style="text-align: center;">Chat: <?php echo htmlspecialchars($currentFamily['name']); ?></h2>
                
                <div id="chat-window">
                    </div>

                <form id="chat-form" class="chat-form">
                    <input type="text" id="msg-input" placeholder="Write a message..." autocomplete="off">
                    <button type="submit">Send</button>
                </form>
            <?php else: ?>
                <p style="text-align: center;">You must join a family to use the chat.</p>
            <?php endif; ?>
        </div>

        <script src="js/main.js"></script>
        <script src="js/familyChat.js"></script>
    </body>
</html>