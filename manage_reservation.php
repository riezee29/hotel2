<?php
require "config.php"; require_moderator();
$id=(int)($_POST['id']??0); $status=$_POST['status']??'';
$allowed=['Pending','Approved','Cancelled','Completed'];
if (!$id || !in_array($status,$allowed,true)) { set_flash("Invalid reservation update."); header("Location: admin.php"); exit; }
$stmt=$pdo->prepare("UPDATE reservations SET status=? WHERE id=?"); $stmt->execute([$status,$id]);
set_flash("Reservation status updated."); header("Location: admin.php"); exit;
