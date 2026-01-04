<?php
require_once "../../config.php";

$rememberedEmail = "";
$rememberChecked = false;

if(isset($_COOKIE['gms_remember_email']) && $_COOKIE['gms_remember_email'] != ""){
  $rememberedEmail = $_COOKIE['gms_remember_email'];
  $rememberChecked = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Login - GMS</title>

  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css?v=<?php echo time(); ?>">
</head>

<body class="login-page">

  <div id="login-page-root">
    <div class="login-wrapper">
      <div class="login-card">

        <h2>Grocery Management System</h2>
        <p class="login-subtitle">Login to continue</p>

        <?php
          if(isset($_GET['error'])){
            echo "<p class='login-error'>Invalid email or password</p>";
          }
        ?>

        <form id="loginForm" method="post" action="../../Controller/loginCheck.php">

          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required value="<?php echo htmlspecialchars($rememberedEmail); ?>">
          </div>

          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
          </div>

          <div class="remember-row">
            <input type="checkbox" id="remember_me" name="remember_me"
                  <?php echo $rememberChecked ? "checked" : ""; ?>>
            <label for="remember_me">Remember Me</label>
          </div>


          <button type="submit" name="submit" class="btn login-btn">
            Login
          </button>

        </form>

        <p class="login-footer">
          No account? <a href="signup.php">Create one</a>
        </p>

      </div>
    </div>
  </div>

  <script src="<?php echo BASE_URL; ?>assets/js/validation.js?v=<?php echo time(); ?>"></script>

</body>
</html>
