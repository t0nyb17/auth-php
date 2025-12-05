<?php
require 'includes/auth_check.php';
require 'db.php';

$id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>

<h2>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>

<p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>

<a href="logout.php">Logout</a>

</body>
</html>
