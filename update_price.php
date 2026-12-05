<?php
require "config.php"; require_moderator();
$id=(int)($_POST['id']??0); $p3=(float)($_POST['p3']??-1); $p10=(float)($_POST['p10']??-1); $p22=(float)($_POST['p22']??-1);
if (!$id || min($p3,$p10,$p22)<0) { set_flash("Enter valid prices."); header("Location: admin.php"); exit; }
$stmt=$pdo->prepare("UPDATE prices SET price_3_hours=?,price_10_hours=?,price_22_hours=? WHERE id=?"); $stmt->execute([$p3,$p10,$p22,$id]);
set_flash("Room prices updated."); header("Location: admin.php"); exit;
