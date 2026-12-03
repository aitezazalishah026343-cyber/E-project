<?php
include "config/db.php";

$user_id = "admin";
$first_name = "System";
$last_name = "Administrator";
$email = "admin@sound.com";
$password = mysqli_real_escape_string($conn, password_hash("Admin@12345", PASSWORD_DEFAULT));
$address = "SOUND Headquarters";
$phone = "03000000000";
$role = "admin";

$sql = "INSERT INTO users (user_id, first_name, last_name, email, password, address, phone, role)
        VALUES ('$user_id', '$first_name', '$last_name', '$email', '$password', '$address', '$phone', '$role')";

if (mysqli_query($conn, $sql)) {
    echo "Admin account created successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
