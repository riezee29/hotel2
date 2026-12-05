<?php
require "config.php";
require_login();

if ($_SESSION['role'] !== 'customer') {
    header("Location: admin.php");
    exit;
}

$types = $pdo->query("SELECT * FROM prices ORDER BY id")->fetchAll();

$my = $pdo->prepare("
    SELECT r.*, rm.room_number, rm.room_type
    FROM reservations r
    JOIN rooms rm ON rm.id = r.room_id
    WHERE r.user_id = ?
    ORDER BY r.check_in DESC
");
$my->execute([$_SESSION['user_id']]);
$reservations = $my->fetchAll();

$availability = $pdo->query("
    SELECT rm.room_type, rm.room_number,
        CASE WHEN EXISTS (
            SELECT 1 FROM reservations r
            WHERE r.room_id = rm.id
              AND r.status IN ('Pending','Approved')
              AND r.check_out > NOW()
        )
        THEN 'Currently reserved'
        ELSE 'Currently available'
        END AS current_status
    FROM rooms rm
    WHERE rm.is_active = 1
    ORDER BY rm.room_type, rm.room_number
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Customer dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topbar">
    <a class="brand" href="index.php">24/7 HOTEL</a>
    <nav>
        <a href="index.php">Home</a>
        <a href="customer.php">My dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="container">

    <div class="page-title">
        <div>
            <span class="eyebrow">CUSTOMER PORTAL</span>
            <h1>Hello, <?=h($_SESSION['full_name'])?></h1>
            <p>Choose your room type, date, time, and duration.</p>
        </div>
    </div>

    <?php show_flash(); ?>

    <section class="panel">
        <h2>My reservations</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Duration</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$reservations): ?>
                        <tr>
                            <td colspan="6">You have no reservations yet.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($reservations as $r): ?>
                        <tr>
                            <td><?=h($r['room_number'])?> · <?=h($r['room_type'])?></td>
                            <td><?=h($r['check_in'])?></td>
                            <td><?=h($r['check_out'])?></td>
                            <td><?=h($r['duration_hours'])?> hrs</td>
                            <td>₱<?=number_format($r['total_price'], 2)?></td>

                            <td><span class="status <?=h(strtolower($r['status']))?>"><?=h($r['status'])?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
  
    <section class="panel">
        <h2>Make a reservation</h2>

        <form action="book.php" method="post" class="booking-form">
            <label>Room type
                <select name="room_type" id="roomType" required>
                    <?php foreach ($types as $t): ?>
                        <option value="<?=h($t['room_type'])?>"><?=h($t['room_type'])?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>Check-in date
                <input type="date" name="check_date" id="checkDate" min="<?=date('Y-m-d')?>" required>
            </label>

            <label>Check-in time
                <input type="time" name="check_time" required>
            </label>

            <label>Duration
                <select name="duration" id="duration">
                    <option value="3">3 hours</option>
                    <option value="10">10 hours</option>
                    <option value="22">22 hours</option>
                </select>
            </label>

            <button type="submit">Check availability & book</button>
        </form>

        <p class="muted">Bookings are subject to availability. A reservation is marked Pending until approved by the moderator.</p>
    </section>

    <section class="panel">
        <h2>Room status</h2>
        <p class="muted">This shows whether a room is currently occupied by a pending or approved reservation. Availability for your selected dates is checked when you book.</p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Room</th>
                        <th>Type</th>
                        <th>Current status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($availability as $a): ?>
                        <tr>
                            <td><?=h($a['room_number'])?></td>
                            <td><?=h($a['room_type'])?></td>
                            <td>
                                <span class="status <?=str_contains($a['current_status'], 'available') ? 'available' : 'pending'?>">
                                    <?=h($a['current_status'])?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<footer>Open 24 hours, 7 days a week.</footer>
</body>
</html>
