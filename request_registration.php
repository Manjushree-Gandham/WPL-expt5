<?php

$name = $_REQUEST['name'];
$email = $_REQUEST['email'];
$phone = $_REQUEST['phone'];
$service = $_REQUEST['service'];
$message = $_REQUEST['message'];

if (empty($name) || empty($email)) {
    die("Required fields missing!");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email!");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>REQUEST Result</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="welcome-box">Feedback Submitted (REQUEST)</div>

<div class="route-box" style="display:block;">
<p><b>Name:</b> <?php echo $name; ?></p>
<p><b>Email:</b> <?php echo $email; ?></p>
<p><b>Phone:</b> <?php echo $phone; ?></p>
<p><b>Service:</b> <?php echo $service; ?></p>
<p><b>Message:</b> <?php echo $message; ?></p>
</div>

</body>
</html>