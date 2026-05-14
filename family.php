<?php
    session_start();
    require_once 'config.php';

    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT rank FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    $current_rank = $user ? $user['rank'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Game</title>
        <link rel="stylesheet" href="css/main.css">
        <link rel="stylesheet" href="css/family.css">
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

        <h1>Manage Your Family</h1>

        <div class="familyLinks">
            <a href="family/join.php">Join a Family</a>
            <a href="family/create.php">Create a New Family</a>
            <a href="family/edit.php">Edit Family Members</a>
        </div>

        <script src="js/main.js"></script>
    </body>
</html>