<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require "config.php";

$stmt = $conn->prepare("SELECT name, rank FROM users WHERE id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$userName     = $user['name'] ?? "User";
$current_rank = $user['rank'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Game</title>
        <link rel="stylesheet" href="css/main.css">
        <link rel="stylesheet" href="css/home.css">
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

        <h1>جاهز يا نجم ؟</h1>
        <img src="img/start.png" class="start">
        <h1>Hello <?php echo htmlspecialchars($userName); ?></h1>

        <a href="card.php"><img src="img/arow.png"></a>

        <script src="js/main.js"></script>
    </body>
</html>