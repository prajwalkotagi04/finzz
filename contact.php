<?php
include('connection.php');
$firstname = $_POST['firstname'];
$lastname  = $_POST['lastname'];
$email     = $_POST['email'];
$phone     = $_POST['phone'];
$subject   = $_POST['subject'];
$message   = $_POST['message'];

$stmt = $con->prepare("INSERT INTO data (firstname, lastname, email, phone, subject, message) VALUES (?, ?, ?, ?, ?, ?)");
if ($stmt === false) {
    die("Prepare failed: " . $con->error);
}

$stmt->bind_param("ssssss", $firstname, $lastname, $email, $phone, $subject, $message);

if ($stmt->execute()) {
    echo "<script>alert('Data inserted successfully!');
    window.location.href = 'index.php';</script>";
    
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
?>
