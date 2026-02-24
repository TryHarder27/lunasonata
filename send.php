<?php
include 'db.php';

$first_name = $_POST['first_name'];
$last_name  = $_POST['last_name'];
$email      = $_POST['email'];
$phone      = $_POST['phone'];
$comment    = $_POST['comment'];

$sql = "INSERT INTO contacts 
(first_name, last_name, email, phone, comment) 
VALUES 
('$first_name', '$last_name', '$email', '$phone', '$comment')";

if ($conn->query($sql) === TRUE) {
    header("Location: index.html");
} else {
    echo "Ошибка: " . $conn->error;
}

$conn->close();
?>