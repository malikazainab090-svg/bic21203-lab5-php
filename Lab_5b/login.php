<?php
session_start();
require_once "db.php";

$loginFailed = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST["matric"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT matric, name, password, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row["password"])) {
            $_SESSION["user_matric"] = $row["matric"];
            $_SESSION["user_name"] = $row["name"];
            $_SESSION["user_role"] = $row["role"];
            $stmt->close();
            header("Location: users.php");
            exit();
        }
    }

    $loginFailed = true;
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <?php if ($loginFailed): ?>
        <p>Invalid username or password, try <a href="login.php">login</a> again.</p>
    <?php else: ?>
        <form method="POST" action="login.php">
            <label for="matric">Matric:</label>
            <input type="text" id="matric" name="matric" required><br><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br><br>

            <button type="submit">Login</button>
        </form>

        <p><a href="register.php">Register</a> here if you have not.</p>
    <?php endif; ?>
</body>
</html>