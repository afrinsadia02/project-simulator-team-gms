<?php
require_once "../../../config.php";
require_once "../../../Model/userModel.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("location: ".BASE_URL."View/auth/login.php");
    exit;
}

include_once "../../layouts/header.php";

$result = getAllUsersForAdmin();
?>

<div class="container">
  <?php include_once "../../layouts/nav_admin.php"; ?>

  <div class="content">
    <div class="card">
      <h2>Users</h2>

      <?php if(isset($_GET['msg'])){ ?>
        <?php if($_GET['msg'] == 'deleted'){ ?>
          <p style="color:green;">User deleted successfully.</p>
        <?php } elseif($_GET['msg'] == 'failed'){ ?>
          <p style="color:red;">Delete failed. (You can’t delete admin or yourself)</p>
        <?php } else { ?>
          <p style="color:red;">Invalid request.</p>
        <?php } ?>
      <?php } ?>

      <table>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th style="width:140px;">Action</th>
        </tr>

        <?php if($result && mysqli_num_rows($result) > 0){ ?>
          <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['email']); ?></td>
              <td><?php echo htmlspecialchars($row['role']); ?></td>
              <td>
                <form method="post"
                      action="<?php echo BASE_URL; ?>Controller/userController.php"
                      onsubmit="return confirm('Are you sure you want to delete this user?');"
                      style="margin:0;">

                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="user_id" value="<?php echo (int)$row['id']; ?>">

                  <button type="submit" class="btn btn-light" style="background:#dc2626;">
                    Delete
                  </button>
                </form>
              </td>
            </tr>
          <?php } ?>
        <?php } else { ?>
          <tr>
            <td colspan="4">No users found.</td>
          </tr>
        <?php } ?>
      </table>

    </div>
  </div>
</div>

<?php include_once "../../layouts/footer.php"; ?>
