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

$sql = "
    SELECT 
        f.name AS family_name, 
        SUM(u.rank) AS total_family_rank,
        COUNT(uf.user_id) AS members_count
    FROM families f
    JOIN user_families uf ON f.id = uf.family_id
    JOIN users u ON uf.user_id = u.id
    GROUP BY f.id
    ORDER BY total_family_rank DESC
";
$stmt_leaderboard = $conn->query($sql);
$leaderboard = $stmt_leaderboard->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Game</title>
        <link rel="stylesheet" href="css/main.css">
        <link rel="stylesheet" href="css/leaderboard.css">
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


        <h1>Families Leaderboard</h1>
        <div class="leaderboard-container">
            <table>
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Family Name</th>
                        <th>Members</th>
                        <th>Total Score</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($leaderboard) > 0): ?>
                        <?php foreach ($leaderboard as $index => $row): ?>
                            <?php $rank = $index + 1; ?>
                            <tr class="rank-<?php echo $rank; ?>">
                                <td>#<?php echo $rank; ?></td>
                                <td><?php echo htmlspecialchars($row['family_name']); ?></td>
                                <td><?php echo $row['members_count']; ?></td>
                                <td><?php echo number_format($row['total_family_rank']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">No families found yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>


        <script src="js/main.js"></script>
    </body>
</html>