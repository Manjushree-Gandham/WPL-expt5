
<?php

$conn = new mysqli("localhost", "root", "", "smart_city_transport");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$service = $_POST['service'];

$sql = "INSERT INTO feedback (name, email, phone, service, message)
VALUES ('$name', '$email', '$phone', '$service', '$message')";

$conn->query($sql);

$conn->close();
?>


<!DOCTYPE html>
<html>
<head>
<title>POST Result</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="welcome-box">Feedback Submitted (POST)</div>

<div class="route-box" style="display:block;">
<p><b>Name:</b> <?php echo $name; ?></p>
<p><b>Email:</b> <?php echo $email; ?></p>
<p><b>Phone:</b> <?php echo $phone; ?></p>
<p><b>Service:</b> <?php echo $service; ?></p>
<p><b>Message:</b> <?php echo $message; ?></p>
</div>

</body>
</html>