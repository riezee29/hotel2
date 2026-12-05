<?php
require "config.php";
if (logged_in()) { header("Location: customer.php"); exit; }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["full_name"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    if (!$name || !$username || strlen($password) < 8) $error = "Fill in all fields. Password must be at least 8 characters.";
    else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users(full_name,username,password,role) VALUES(?,?,?,'customer')");
            $stmt->execute([$name,$username,password_hash($password,PASSWORD_DEFAULT)]);
            set_flash("Account created. You can now log in.");
            header("Location: login.php"); exit;
        } catch (PDOException $e) { $error = "That username is already taken."; }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create account</title><link rel="stylesheet" href="style.css"></head><body><main class="auth-card"><a href="index.php" class="brand">24/7 HOTEL</a><h1>Create customer account</h1><?php if($error):?><p class="error"><?=h($error)?></p><?php endif;?><form method="post"><label>Full name<input name="full_name" required></label><label>Username<input name="username" required></label><label>Password (at least 8 characters)<input type="password" name="password" minlength="8" required></label><button>Create account</button></form><p>Already registered? <a href="login.php">Log in</a></p></main></body></html>
