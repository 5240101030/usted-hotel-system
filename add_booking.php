<?php
session_start();
require_once 'index.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

//Fetch available rooms for drop-down menu
$rooms_stmt = $pdo->prepare("SELECT * FROM rooms WHERE status = 'Available'");
$rooms_stmt->execute();
$rooms = $rooms_stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $guest_name = trim($_POST['guest_name']);
    $guest_email = trim($_POST['guest_email']);
    $room_id     = (int)$_POST['room_id'];
    $check_in    = $_POST['check_in'];
    $check_out   = $_POST['check_out'];
    $total_price = (float)$_POST['total_price'];

    // Prepared Statement for Safe Insertion
    $sql = "INSERT INTO bookings (guest_name, guest_email, room_id, check_in, check_out, total_price)
            VALUES (:name, :email, :room_id, :check_in, :check_out, :price)";

    $stmt = $pdo->prepare($sql);
    $executed = $stmt->execute([
        ':name'     => $guest_name,
        ':email'    => $guest_email,
        ':room_id'  => $room_id,
        ':check_in' => $check_in,
        ':check_out'=> $check_out,
        ':price'    => $total_price
    ]);

    if ($executed) {
        header('Location: dashboard.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Booking - USTED Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container" style="max-width: 600px;">
        <div class="card">
            <h3 style="margin-bottom: 1.5rem; color: var(--primary-gold);">Add New Guest Booking</h3>

            <form method="POST" action="add_booking.php">
                <div class="form-group">
                    <label>Guest Full Name</label>
                    <input type="text" name="guest_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="guest_email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Select Room</label>
                    <select name="room_id" class="form-control" required>
                        <?php foreach ($rooms as $room): ?>
                            <option value="<?= $room['id']; ?>">
                                Room <?= htmlspecialchars($room['room_number']); ?> - <?= htmlspecialchars($room['room_type']); ?> ($<?= $room['price_per_night']; ?>/night)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Check-In Date</label>
                    <input type="date" name="check_in" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Check-Out Date</label>
                    <input type="date" name="check_out" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Total Price ($)</label>
                    <input type="number" step="0.01" name="total_price" class="form-control" required>
                </div>
                <button type="submit" class="btn-gold" style="width: 100%;">Save Booking</button>
            </form>
        </div>
    </div>
</body>
</html>