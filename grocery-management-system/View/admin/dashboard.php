<?php
require_once "../../config.php";

if(!isset($_SESSION['user_id'])){
    header("location: ../auth/login.php");
    exit;
}
if($_SESSION['role'] != 'admin'){
    header("location: ../auth/login.php");
    exit;
}

include_once "../layouts/header.php";
?>

<div class="container">
  <?php include_once "../layouts/nav_admin.php"; ?>

  <div class="content">
    <div class="card">
      <h2>Admin Dashboard</h2>
      <p>Welcome, <b><?php echo $_SESSION['name']; ?></b></p>
      <p>Role: <b><?php echo $_SESSION['role']; ?></b></p>

      <div style="margin-top:15px;">
        <a class="btn" href="<?php echo BASE_URL; ?>View/admin/users/userList.php">Manage Users</a>
      </div>
    </div>
  </div>
</div>

<?php include_once "../layouts/footer.php"; ?>
