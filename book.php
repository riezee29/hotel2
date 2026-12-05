<?php
require "config.php"; require_login();
if ($_SESSION['role'] !== 'customer') { header("Location: admin.php"); exit; }
$allowed = ['Single Bedroom','Double Bedroom','Triple Bedroom','Deluxe Room'];
$type = $_POST['room_type'] ?? '';
$date = $_POST['check_date'] ?? '';
$time = $_POST['check_time'] ?? '';
$duration = (int)($_POST['duration'] ?? 0);
if (!in_array($type,$allowed,true) || !in_array($duration,[3,10,22],true) || !$date || !$time) {
    set_flash("Please complete the booking form correctly."); header("Location: customer.php"); exit;
}
$checkIn = DateTime::createFromFormat('Y-m-d H:i', "$date $time");
$now = new DateTime();
if (!$checkIn || $checkIn->format('Y-m-d H:i') !== "$date $time" || $checkIn < $now) {
    set_flash("Please choose a valid future check-in date and time."); header("Location: customer.php"); exit;
}
$checkOut = clone $checkIn; $checkOut->modify("+$duration hours");
$priceStmt=$pdo->prepare("SELECT * FROM prices WHERE room_type=?"); $priceStmt->execute([$type]); $price=$priceStmt->fetch();
$priceColumn = "price_{$duration}_hours";
$total = (float)$price[$priceColumn];

try {
    $pdo->beginTransaction();
    $roomStmt=$pdo->prepare("SELECT rm.id,rm.room_number FROM rooms rm WHERE rm.room_type=? AND rm.is_active=1 AND NOT EXISTS (
        SELECT 1 FROM reservations r WHERE r.room_id=rm.id AND r.status IN ('Pending','Approved')
        AND r.check_in < ? AND r.check_out > ?
    ) ORDER BY rm.room_number LIMIT 1 FOR UPDATE");
    $roomStmt->execute([$type,$checkOut->format('Y-m-d H:i:s'),$checkIn->format('Y-m-d H:i:s')]);
    $room=$roomStmt->fetch();
    if (!$room) {
        $pdo->rollBack(); set_flash("Sorry, no $type is available for those dates and times."); header("Location: customer.php"); exit;
    }
    $insert=$pdo->prepare("INSERT INTO reservations(user_id,room_id,check_in,check_out,duration_hours,total_price,status) VALUES(?,?,?,?,?,?,'Pending')");
    $insert->execute([$_SESSION['user_id'],$room['id'],$checkIn->format('Y-m-d H:i:s'),$checkOut->format('Y-m-d H:i:s'),$duration,$total]);
    $pdo->commit();
    set_flash("Reservation submitted for room ".$room['room_number'].". Your booking is Pending moderator approval.");
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    set_flash("Unable to complete the reservation. Please try again.");
}
header("Location: customer.php"); exit;
