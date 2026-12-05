<?php
require "config.php"; require_moderator();
$id=(int)($_GET['id']??$_POST['id']??0);
$stmt=$pdo->prepare("SELECT r.*,u.full_name,rm.room_type,rm.room_number FROM reservations r JOIN users u ON u.id=r.user_id JOIN rooms rm ON rm.id=r.room_id WHERE r.id=?");
$stmt->execute([$id]); $r=$stmt->fetch();
if (!$r) { set_flash("Reservation not found."); header("Location: admin.php"); exit; }
$error="";
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $date=$_POST['check_date']??''; $time=$_POST['check_time']??''; $duration=(int)($_POST['duration']??0);
    $start=DateTime::createFromFormat('Y-m-d H:i',"$date $time");
    if (!$start || !in_array($duration,[3,10,22],true)) $error="Enter a valid date, time, and duration.";
    else {
        $end=clone $start; $end->modify("+$duration hours");
        $check=$pdo->prepare("SELECT COUNT(*) FROM reservations WHERE room_id=? AND id<>? AND status IN ('Pending','Approved') AND check_in < ? AND check_out > ?");
        $check->execute([$r['room_id'],$id,$end->format('Y-m-d H:i:s'),$start->format('Y-m-d H:i:s')]);
        if ($check->fetchColumn()>0) $error="That room is already booked during the selected time.";
        else {
            $priceQ=$pdo->prepare("SELECT * FROM prices WHERE room_type=?"); $priceQ->execute([$r['room_type']]); $p=$priceQ->fetch();
            $total=$p["price_{$duration}_hours"];
            $up=$pdo->prepare("UPDATE reservations SET check_in=?,check_out=?,duration_hours=?,total_price=? WHERE id=?");
            $up->execute([$start->format('Y-m-d H:i:s'),$end->format('Y-m-d H:i:s'),$duration,$total,$id]);
            set_flash("Reservation details updated."); header("Location: admin.php"); exit;
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Edit reservation</title><link rel="stylesheet" href="style.css"></head><body><main class="auth-card wide"><a href="admin.php">← Back to dashboard</a><h1>Edit reservation</h1><p><?=h($r['full_name'])?> · <?=h($r['room_number'])?> · <?=h($r['room_type'])?></p><?php if($error):?><p class="error"><?=h($error)?></p><?php endif;?><form method="post"><input type="hidden" name="id" value="<?=$id?>"><label>Check-in date<input type="date" name="check_date" value="<?=h(substr($r['check_in'],0,10))?>" required></label><label>Check-in time<input type="time" name="check_time" value="<?=h(substr($r['check_in'],11,5))?>" required></label><label>Duration<select name="duration"><?php foreach([3,10,22] as $d):?><option value="<?=$d?>" <?=($r['duration_hours']==$d?'selected':'')?>><?=$d?> hours</option><?php endforeach;?></select></label><button>Save changes</button></form></main></body></html>
