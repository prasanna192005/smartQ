<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $service = $_POST["service"];

    // Basic validation
    if (empty($name) || empty($email) || empty($service)) {
        echo "<div class='container'><p class='error'>❌ All fields are required.</p><a href='index.php'>Go Back</a></div>";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<div class='container'><p class='error'>❌ Invalid email format.</p><a href='index.php'>Go Back</a></div>";
        exit;
    }

    // Simple token number (random)
    $token = rand(1, 100);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Booking Successful</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>✅ Booking Successful!</h2>
    <p><b>Name:</b> <?php echo htmlspecialchars($name); ?></p>
    <p><b>Email:</b> <?php echo htmlspecialchars($email); ?></p>
    <p><b>Service:</b> <?php echo htmlspecialchars($service); ?></p>
    <h3>Your Token Number: <span class="token"><?php echo $token; ?></span></h3>

    <a href="status.php?token=<?php echo $token; ?>" class="btn">Check Queue Status</a>
  </div>
</body>
</html>
