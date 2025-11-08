<?php
session_start();
require_once "settings.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$new_email = $_POST['email'];

// Prepared statement for security
$stmt = $conn->prepare("UPDATE user SET email = ? WHERE username = ?");
$stmt->bind_param("ss", $new_email, $username);

if ($stmt->execute()) {
    header("Location: profile.php");
    exit();
} else {
    echo "Error updating email: " . $stmt->error;
}
?>
