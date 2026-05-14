<?php
    session_start();
    require_once '../config.php';

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $message = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['join_family'])) {
        $familyName = trim($_POST['family_name']);

        if (!empty($familyName)) {
            try {
                $stmt = $conn->prepare("SELECT id FROM families WHERE name = ?");
                $stmt->execute([$familyName]);
                $family = $stmt->fetch();

                if ($family) {
                    $new_family_id = $family['id'];

                    $stmt = $conn->prepare("SELECT family_id FROM user_families WHERE user_id = ? AND family_id = ?");
                    $stmt->execute([$user_id, $new_family_id]);
                    $already_in = $stmt->fetch();

                    if ($already_in) {
                        $message = "You are already a member of '$familyName'!";
                    } else {
                        $conn->beginTransaction();

                        $stmt = $conn->prepare("DELETE FROM user_families WHERE user_id = ?");
                        $stmt->execute([$user_id]);

                        $stmt = $conn->prepare("INSERT INTO user_families (user_id, family_id) VALUES (?, ?)");
                        $stmt->execute([$user_id, $new_family_id]);

                        $conn->commit();
                        $message = "Success! You have joined '$familyName'.";
                    }
                } else {
                    $message = "Error: Family '$familyName' does not exist.";
                }
            } catch (PDOException $e) {
                if ($conn->inTransaction()) { $conn->rollBack(); }
                $message = "Error: " . $e->getMessage();
            }
        } else {
            $message = "Please enter a family name.";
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

        <h1>Join an Existing Family</h1>

        <div class="familyForm">
            <?php if ($message): ?>
                <p class="msg" style="color: <?php echo strpos($message, 'Success') !== false ? 'green' : 'red'; ?>;">
                    <?php echo $message; ?>
                </p>
            <?php endif; ?>

            <form action="" method="POST">
                <input type="text" name="family_name" placeholder="Enter Exact Family Name" required>
                <input type="submit" name="join_family" value="Join Family">
            </form>
        </div>


        <script src="../js/main.js"></script>
    </body>
</html>