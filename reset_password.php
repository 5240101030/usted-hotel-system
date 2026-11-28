<?php
require_once 'index.php';

$hash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare('UPDATE users SET username = ? password_hash = ? WHERE username = ?');
$stmt->execute(['your_new_username',$hash, 'admin']);

echo 'Password reset. You can log in with admin / admin123. Delete this file now.';