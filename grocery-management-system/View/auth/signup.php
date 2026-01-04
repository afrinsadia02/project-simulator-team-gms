<?php
require_once "../../config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Signup - GMS</title>

  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css?v=<?php echo time(); ?>">
</head>

<body class="login-page">

  <div id="signup-page-root">
    <div class="login-wrapper">
      <div class="login-card">

        <h2>Grocery Management System</h2>
        <p class="login-subtitle">Create your account</p>

        <?php
          if(isset($_GET['error'])){
            echo "<p class='login-error'>".htmlspecialchars($_GET['error'])."</p>";
          }
          if(isset($_GET['success'])){
            echo "<p style='color:green; margin-bottom:14px; text-align:center;'>".htmlspecialchars($_GET['success'])."</p>";
          }
        ?>

        <form id="signupForm" method="post" action="../../Controller/signupCheck.php">

          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required>
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
          </div>

          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
          </div>

          <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>
          </div>

          <button type="submit" name="submit" class="btn login-btn">
            Signup
          </button>

        </form>

        <p class="login-footer">
          Already have an account? <a href="login.php">Login</a>
        </p>

      </div>
    </div>
  </div>

  <script src="<?php echo BASE_URL; ?>assets/js/validation.js?v=<?php echo time(); ?>"></script>

</body>
</html>
