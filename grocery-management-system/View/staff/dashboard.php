<?php
require_once "../../config.php";
require_once "../../Model/orderModel.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff'){
    header("location: ".BASE_URL."View/auth/login.php");
    exit;
}

include_once "../layouts/header.php";

$result = getAllOrders();
?>

<div class="container">


  <?php include_once "nav_staff.php"; ?>

  <div class="content">
    <div class="card">
      <h2>Staff Dashboard</h2>
      <p>Welcome, <b><?php echo htmlspecialchars($_SESSION['name']); ?></b></p>

      <?php if(isset($_GET['success'])){ ?>
        <p style="color:green;">
          <?php echo htmlspecialchars($_GET['success']); ?>
        </p>
      <?php } ?>

      <?php if(isset($_GET['error'])){ ?>
        <p style="color:red;">
          <?php echo htmlspecialchars($_GET['error']); ?>
        </p>
      <?php } ?>
    </div>

    <div class="card">
      <h2>All Orders</h2>

      <table>
        <tr>
          <th>Order ID</th>
          <th>Customer</th>
          <th>Email</th>
          <th>Total</th>
          <th>Status</th>
          <th>Date</th>
          <th>Action</th>
        </tr>

        <?php if($result && mysqli_num_rows($result) > 0){ ?>
          <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
              <td><?php echo (int)$row['id']; ?></td>
              <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
              <td><?php echo htmlspecialchars($row['customer_email']); ?></td>
              <td><?php echo number_format((float)$row['total_amount'], 2); ?></td>
              <td><?php echo htmlspecialchars($row['status']); ?></td>
              <td><?php echo htmlspecialchars($row['created_at']); ?></td>
              <td>
                <a class="btn" style="padding:6px 10px;"
                   href="<?php echo BASE_URL; ?>Controller/orderController.php?action=updateStatus&id=<?php echo (int)$row['id']; ?>&status=Processing">
                   Processing
                </a>

                <a class="btn" style="padding:6px 10px; margin-left:6px; background:#16a34a;"
                   href="<?php echo BASE_URL; ?>Controller/orderController.php?action=updateStatus&id=<?php echo (int)$row['id']; ?>&status=Delivered">
                   Delivered
                </a>
              </td>
            </tr>
          <?php } ?>
        <?php } else { ?>
          <tr>
            <td colspan="7">No orders found.</td>
          </tr>
        <?php } ?>
      </table>
    </div>
  </div>

</div>

<?php include_once "../layouts/footer.php"; ?>
