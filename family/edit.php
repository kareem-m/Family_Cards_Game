<?php
    session_start();
    require_once '../config.php';

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $message = "";

    $stmt = $conn->prepare("
        SELECT f.id, f.name 
        FROM families f 
        JOIN user_families uf ON f.id = uf.family_id 
        WHERE uf.user_id = ?
    ");
    $stmt->execute([$user_id]);
    $currentFamily = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($_SERVER["REQUEST_METHOD"] == "POST" && $currentFamily) {
        
        if (isset($_POST['add_member'])) {
            $targetUsername = trim($_POST['target_username']);
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$targetUsername]);
            $targetUser = $stmt->fetch();

            if ($targetUser) {
                $target_id = $targetUser['id'];
                $conn->beginTransaction();
                $stmt = $conn->prepare("DELETE FROM user_families WHERE user_id = ?");
                $stmt->execute([$target_id]);
                $stmt = $conn->prepare("INSERT INTO user_families (user_id, family_id) VALUES (?, ?)");
                $stmt->execute([$target_id, $currentFamily['id']]);
                $conn->commit();
                $message = "Member added successfully!";
            } else {
                $message = "Error: Username not found.";
            }
        }

        if (isset($_POST['remove_member'])) {
            $member_id = $_POST['member_id'];
            if ($member_id != $user_id) {
                $stmt = $conn->prepare("DELETE FROM user_families WHERE user_id = ? AND family_id = ?");
                $stmt->execute([$member_id, $currentFamily['id']]);
                $message = "Member has been removed.";
            }
        }

        if (isset($_POST['leave_family'])) {
            $stmt = $conn->prepare("DELETE FROM user_families WHERE user_id = ? AND family_id = ?");
            $stmt->execute([$user_id, $currentFamily['id']]);
            header("Location: ../family.php");
            exit;
        }
    }

    $members = [];
    if ($currentFamily) {
        $stmt = $conn->prepare("
            SELECT u.id, u.name, u.rank 
            FROM users u 
            JOIN user_families uf ON u.id = uf.user_id 
            WHERE uf.family_id = ?
            ORDER BY u.rank DESC
        ");
        $stmt->execute([$currentFamily['id']]);
        $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

        <h1>Edit Family Member</h1>

        <?php if (!$currentFamily): ?>
            <div class="no-family">
                <h2>You are not in a family!</h2>
                <a href="join.php" class="pointButton active" style="display:inline-block; text-decoration:none;">Join/Create One</a>
            </div>
        <?php else: ?>

            <div class="familyDetails">
                <h2>Family: <?php echo htmlspecialchars($currentFamily['name']); ?></h2>
                <form action="" method="POST" onsubmit="return confirm('Are you sure you want to leave this family?');">
                    <input type="submit" name="leave_family" value="Leave Family">
                </form>
            </div>

            <div class="member-list">
                <h3>Members</h3>
                <?php foreach ($members as $m): ?>
                    <div class="member-item">
                        <span><?php echo htmlspecialchars($m['name']); ?> (<?php echo $m['rank']; ?>)</span>
                        
                        <?php if ($m['id'] != $user_id): ?>
                            <form action="" method="POST" onsubmit="return confirm('Remove this member?');">
                                <input type="hidden" name="member_id" value="<?php echo $m['id']; ?>">
                                <input type="submit" name="remove_member" value="Remove">
                            </form>
                        <?php else: ?>
                            <span class="you">(You)</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="familyForm">
                <h3>Add Member</h3>
                <?php if ($message): ?> <p class="msg"><?php echo $message; ?></p> <?php endif; ?>
                <form action="" method="POST">
                    <input type="text" name="target_username" placeholder="Username to add" required>
                    <input type="submit" name="add_member" value="Add Member" class="pointButton active">
                </form>
            </div>
        <?php endif; ?>


        <script src="../js/main.js"></script>
    </body>
</html>