<?php
    session_start();
    require_once '../config.php';

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $message = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_family'])) {
        $familyName = trim($_POST['family_name']);

        if (!empty($familyName)) {
            try {
                $conn->beginTransaction();

                $stmt = $conn->prepare("INSERT INTO families (name) VALUES (?)");
                $stmt->execute([$familyName]);
                
                $family_id = $conn->lastInsertId();

                $stmt = $conn->prepare("INSERT INTO user_families (user_id, family_id) VALUES (?, ?)");
                $stmt->execute([$user_id, $family_id]);

                $conn->commit();
                $message = "Family created successfully!";
            } catch (PDOException $e) {
                $conn->rollBack();
                if ($e->getCode() == 23000) {
                    $message = "Name already taken. Please choose another.";
                } else {
                    $message = "Error: " . $e->getMessage();
                }
            }
        } else {
            $message = "Please enter a valid family name.";
        }
    }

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
        <link rel="stylesheet" href="../css/main.css">
        <link rel="stylesheet" href="../css/family.css">
        <link rel="shortcut icon" href="../img/icon.png" type="image/x-icon">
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
                <a href="../home.php">Home Page</a>
                <a href="../familyChat.php">Family Chat</a>
                <a href="../leaderboard.php">Leaderboard</a>
                <a href="../family.php">Manage Family</a>
                <a href="../memories.php">Memories</a>
                <a href="../logout.php">Log Out</a>
            </div>
        </nav>

        <h1>Create a New Family</h1>

        <div class="familyForm">
            <?php if ($message): ?>
                <p class="msg"><?php echo $message; ?></p>
            <?php endif; ?>

            <form action="" method="POST">
                <input type="text" name="family_name" placeholder="Enter Family Name" required>
                <input type="submit" value="Create Family" name="create_family">
            </form>
        </div>


        <script src="../js/main.js"></script>
    </body>
</html>