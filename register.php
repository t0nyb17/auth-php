<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    
    try {
        $stmt->execute([$name, $email, $pass]);
        header("Location: index.php?registered=1");
        exit();
    } catch (PDOException $e) {
        $error = "Email already exists!";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>

<h2>Register</h2>

<form method="POST">
    <input type="text" name="name" required placeholder="Full Name"><br><br>
    <input type="email" name="email" required placeholder="Email"><br><br>
    <input type="password" name="password" required placeholder="Password"><br><br>

    <button type="submit">Sign Up</button>
</form>

<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<p>Already have an account? <a href="index.php">Login</a></p>

</body>
</html>
