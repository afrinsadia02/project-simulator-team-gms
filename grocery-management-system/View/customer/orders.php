<?php
require_once "../../config.php";
require_once "../../Model/orderModel.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("location: ../auth/login.php");
    exit;
}

include_once "../layouts/header.php";

$result = getOrdersWithItemsByUser($_SESSION['user_id']);
?>

<div class="container">

  <div class="sidebar">
    <a class="menu-item" href="home.php">Home</a>
    <a class="menu-item" href="cart.php">Cart</a>
    <a class="menu-item" href="orders.php">My Orders</a>
    <a class="menu-item" href="<?php echo BASE_URL; ?>Controller/logout.php">Logout</a>
  </div>

  <div class="content">
    <div class="card">
      <h2>My Orders</h2>

      <?php if(isset($_GET['success']) && $_GET['success'] === "order_placed"){ ?>
        <p style="color:green;">Order placed successfully!</p>
      <?php } ?>

      <?php if($result && mysqli_num_rows($result) > 0){ ?>
        <table>
          <tr>
            <th>Order ID</th>
            <th>Products (Qty)</th>
            <th>Total Bill</th>
            <th>Placing Time</th>
            <th>Status</th>
          </tr>

          <?php while($row = mysqli_fetch_assoc($result)){ ?>
            <tr>
              <td><?php echo $row['id']; ?></td>
              <td><?php echo htmlspecialchars($row['items_summary']); ?></td>
              <td><?php echo number_format((float)$row['total_amount'], 2); ?></td>
              <td><?php echo $row['created_at']; ?></td>
              <td><?php echo $row['status']; ?></td>
            </tr>
          <?php } ?>
        </table>
      <?php } else { ?>
        <p>No orders yet.</p>
      <?php } ?>

    </div>
  </div>
</div>

<?php include_once "../layouts/footer.php"; ?>
