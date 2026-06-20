<?php
include "db.php";

$username = $_POST["username"];
$password = password_hash($_POST["password"], PASSWORD_DEFAULT);
$admin_key = $_POST["admin_key"];
$role = ($admin_key === "SUPERADMIN123") ? 'admin' : 'user';

$stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $password, $role);
if ($stmt->execute()) {
    echo "✅ Registered. <a href='login.html'>Login</a>";
} else {
    echo "❌ User already exists.";
}
?>