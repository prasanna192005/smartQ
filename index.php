<!DOCTYPE html>
<html>
<head>
  <title>Smart Queue - Book Token</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>🚦 Smart Queue Management</h1>
    <h3>Book Your Token</h3>

    <form action="book.php" method="POST">
      <label>Name:</label><br>
      <input type="text" name="name"><br><br>

      <label>Email:</label><br>
      <input type="text" name="email"><br><br>

      <label>Service:</label><br>
      <select name="service">
        <option value="">--Select--</option>
        <option value="Clinic">Clinic</option>
        <option value="Salon">Salon</option>
        <option value="Government Office">Government Office</option>
      </select><br><br>

      <button type="submit">Book Token</button>
    </form>
  </div>
</body>
</html>
