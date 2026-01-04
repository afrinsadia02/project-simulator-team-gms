<?php
require_once "../config.php";
require_once "../Controller/authCheck.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Home - GMS</title>
</head>
<body>

  <h2>Dashboard</h2>
  <p>Welcome: <b><?php echo $_SESSION['name']; ?></b></p>
  <p>Role: <b><?php echo $_SESSION['role']; ?></b></p>

  <p><a href="../Controller/logout.php">Logout</a></p>

</body>
</html>
