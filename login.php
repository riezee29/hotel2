<?php
require "config.php";
if (logged_in()) { header("Location: ".($_SESSION['role']==='moderator'?'admin.php':'customer.php')); exit; }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([trim($_POST["username"] ?? "")]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST["password"] ?? "", $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["full_name"] = $user["full_name"];
        $_SESSION["role"] = $user["role"];
        header("Location: ".($user["role"]==="moderator"?"admin.php":"customer.php")); exit;
    } else $error = "Incorrect username or password.";
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login</title><link rel="stylesheet" href="style.css"></head><body><main class="auth-card"><a href="index.php" class="brand">24/7 HOTEL</a><h1>Welcome back</h1><?php show_flash(); ?><?php if($error):?><p class="error"><?=h($error)?></p><?php endif;?><form method="post"><label>Username<input name="username" required></label><label>Password<input type="password" name="password" required></label><button>Log in</button></form><p>New customer? <a href="register.php">Create an account</a></p></main></body></html>
