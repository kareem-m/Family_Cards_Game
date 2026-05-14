<?php
require "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $name = trim($_POST["name"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, name, password) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$username, $name, $password]);
        header("Location: login.php");
        exit;
    } catch (PDOException $e) {
        $error = "Username already exists";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sign Up</title>
        <link rel="stylesheet" href="css/main.css">
        <link rel="stylesheet" href="css/register.css">
        <link rel="shortcut icon" href="img/icon.png" type="image/x-icon">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lemonada:wght@300..700&family=Pacifico&display=swap" rel="stylesheet">
    </head>
    <body>
        <h1>عيلة</h1>
        <h1>On Cam</h1>

        <h2>Sign Up</h2>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="text" name="name" placeholder="Name" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="image" src="img/arow.png" alt="Submit" width="150">
        </form>
    
        <p>Have an account? <a href="login.php">Login</a></p>
    </body>
</html>

<?php if (isset($error)) echo $error; ?>
