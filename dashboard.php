<?php
session_start();
require_once 'index.php';

//Secure Session Check
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

//Prepared statement to fetch all bookings securely
$stmt = $pdo->prepare("
SELECT bookings.*, rooms.room_number, rooms.room_type
FROM bookings
JOIN rooms ON bookings.room_id = rooms.id
ORDER BY bookings.id DESC
");
$stmt->execute();
$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>USTED Hotel - Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <h2>USTED Hotel</h2>
        <div>
            <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></span>
            <a href="logout.php" class="btn-gold" style="margin-left: 10px;">Logout</a>
        </div>
    </nav>
    <div class="container">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3>Current Bookings</h3>
                <a href="add_booking.php" class="btn-gold">+ New Booking</a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Guest Name</th>
                        <th>Room</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Total Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($bookings) > 0): ?>
                        <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td><?= htmlspecialchars($b['guest_name']); ?></td>
                                <td><?= htmlspecialchars($b['room_number'] . ' (' . $b['room_type'] . ')'); ?></td>
                                <td><?= htmlspecialchars($b['check_in']); ?></td>
                                <td><?= htmlspecialchars($b['check_out']); ?></td>
                                <td><strong>$<?= number_format($b['total_price'], 2); ?></strong></td>
                                <td>
                                    <a href="edit_booking.php?id=<?= $b['id']; ?>" style="color: var(--hover-gold); text-decoration: none;">Edit</a> |
                                    <a href="delete_booking.php?id=<?= $b['id']; ?>" style="color: #d9534f; text-decoration: none;" onclick="return confirm('Are you sure')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6">No bookings found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>