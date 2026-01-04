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
      <h2>All Orders (Staff)</h2>

      <?php if($result && mysqli_num_rows($result) > 0){ ?>
        <table>
          <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
          </tr>

          <?php while($row = mysqli_fetch_assoc($result)){ ?>
          <tr>
            <td><?php echo (int)$row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
            <td><?php echo htmlspecialchars($row['customer_email']); ?></td>
            <td><?php echo number_format((float)$row['total_amount'], 2); ?></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
          </tr>
          <?php } ?>
        </table>
      <?php } else { ?>
        <p>No orders found.</p>
      <?php } ?>

    </div>
  </div>

</div>

<?php include_once "../layouts/footer.php"; ?>
