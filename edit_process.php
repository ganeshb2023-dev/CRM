<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$notes = $_POST['notes'];

$stmt = $conn->prepare("UPDATE customers SET name = ?, email = ?, phone = ?, address = ?, notes = ? WHERE id = ?");
$stmt->bind_param("sssssi", $name, $email, $phone, $address, $notes, $id);

if ($stmt->execute()) {
    header("Location: index.php");
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
