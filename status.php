<?php
$token = $_GET["token"] ?? 0;
$current_serving = 5; // Static demo
?>
<!DOCTYPE html>
<html>
<head>
  <title>Queue Status</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>📊 Live Queue Status</h1>
    <p><b>Now Serving:</b> #<?php echo $current_serving; ?></p>
    <p><b>Your Token:</b> #<?php echo $token; ?></p>

    <?php
    if ($token > $current_serving) {
        echo "<p class='waiting'>⏳ Please wait, your turn is coming soon!</p>";
    } elseif ($token == $current_serving) {
        echo "<p class='ready'>✅ It's your turn now!</p>";
    } else {
        echo "<p class='done'>✔️ You have already been served.</p>";
    }
    ?>

    <a href="index.php" class="btn">Book Another Token</a>
  </div>
</body>
</html>
