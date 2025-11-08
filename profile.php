<?php
session_start();
require_once "settings.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$query = "SELECT * FROM user WHERE username='$username'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);
} else {
    echo "<p>User not found. Please log in again.</p>";
    echo "<a href='logout.php'>Logout</a>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile Page</title>
</head>
<body>
<h2>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h2>

<p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>

<h3>Edit Profile</h3>
<form method="post" action="update_profile.php">
    <label>New Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
    <input type="submit" value="Update">
</form>

<br>
<a href="logout.php">Logout</a>
</body>
</html>
