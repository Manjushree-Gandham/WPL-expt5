<?php

if ($_SERVER["REQUEST_METHOD"] == "GET") {

    $name = $_GET['name'];
    $email = $_GET['email'];
    $phone = $_GET['phone'];
    $service = $_GET['service'];
    $message = $_GET['message'];

    if (empty($name) || empty($email)) {
        die("Required fields missing!");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email!");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>GET Result</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="welcome-box">Feedback Submitted (GET)</div>

<div class="route-box" style="display:block;">
<p><b>Name:</b> <?php echo $name; ?></p>
<p><b>Email:</b> <?php echo $email; ?></p>
<p><b>Phone:</b> <?php echo $phone; ?></p>
<p><b>Service:</b> <?php echo $service; ?></p>
<p><b>Message:</b> <?php echo $message; ?></p>
</div>

</body>
</html>