<?php 
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$host = 'localhost';
$db = 'hotel_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE                    => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE         => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES           => false
];

try { 
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    //If database isn't created yet or MySQL is stopped
    die("Database connection failed: " . $e->getMessage());
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - USTED Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background:#f8f9fa; font-family:sans-serif;">

    <div style="max-width:400px; margin:80px auto; padding:30px; background:#fff; border-radius:8px; border:1px solid #ddd; box-shadow:0 4px 10px rgba(0,0,0,0.05) text-align:center;">
        <h2 style="color:#D4AF37; margin-bottom:10px;">USTED Hotel</h2>
        <p style="color:#666; margin-bottom:20px;">Staff Management Portal</p>

        <?php if (!empty($error)): ?>
            <div style="color:#d9534f; background:#fdf2f2; padding:10px; margin-bottom:15px; border-radius:4px; font-size:14px;">
                <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <div style="text-align:left; margin-bottom:15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Username</label>
                <input type="text" name="username" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box;" required>
            </div>

            <div style="text-align:left; margin-bottom:20px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Password</label>
                <input type="password" name="password" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box;" required>
            </div>

            <button type="submit" style="width:100%; background:#D4AF37; color:#fff; border:none; padding:10px; border-radius:4px; font-weight:bold; cursor:pointer;">Log In</button>
        </form>
    </div>
</body>
</html>