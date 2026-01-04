<?php
require_once "../../config.php";
require_once "../../Model/cartModel.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("location: ../auth/login.php");
    exit;
}

include_once "../layouts/header.php";

$result = getCartItems($_SESSION['user_id']);
?>

<div class="container">

  <div class="sidebar">
    <a class="menu-item" href="home.php">Home</a>
    <a class="menu-item" href="cart.php">Cart</a>
    <a class="menu-item" href="orders.php">My Orders</a>
    <a class="menu-item" href="profile.php">Profile</a>
    <a class="menu-item" href="<?php echo BASE_URL; ?>Controller/logout.php">Logout</a>
  </div>

  <div class="content">
    <div class="card">
      <h2>My Cart</h2>

      <?php
      if(isset($_GET['error'])){
          echo "<p style='color:red;'>".htmlspecialchars($_GET['error'])."</p>";
      }
      if(isset($_GET['success'])){
          echo "<p style='color:green;'>".htmlspecialchars($_GET['success'])."</p>";
      }
      ?>

      <?php if($result && mysqli_num_rows($result) > 0){ ?>

        <table id="cartTable">
          <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Action</th>
          </tr>

          <?php
          $grandTotal = 0;
          while($row = mysqli_fetch_assoc($result)){
              $lineTotal = (float)$row['price'] * (int)$row['qty'];
              $grandTotal += $lineTotal;
          ?>
            <tr>
              <td>
                <?php if($row['image'] != ""){ ?>
                  <img src="../../assets/images/products/<?php echo $row['image']; ?>" width="60">
                <?php } else { echo "No Image"; } ?>
              </td>

              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo number_format((float)$row['price'], 2); ?></td>

              <td style="width:220px;">
                <form class="cart-update-form" method="post" action="../../Controller/cartController.php" style="display:flex; gap:8px; align-items:center;">
                  <input type="hidden" name="action" value="update">
                  <input type="hidden" name="cart_id" value="<?php echo (int)$row['cart_id']; ?>">
                  <input class="qty-input" type="text" name="qty" value="<?php echo (int)$row['qty']; ?>" style="width:70px; padding:6px;">
                  <input type="submit" value="Update" class="btn">
                </form>
              </td>

              <td id="lineTotal-<?php echo (int)$row['cart_id']; ?>">
                <?php echo number_format($lineTotal, 2); ?>
              </td>

              <td>
                <a class="btn btn-light"
                   href="../../Controller/cartController.php?action=remove&cart_id=<?php echo (int)$row['cart_id']; ?>"
                   onclick="return confirm('Remove this item?');">
                   Remove
                </a>
              </td>
            </tr>
          <?php } ?>

          <tr>
            <td colspan="4" style="text-align:right;"><b>Grand Total</b></td>
            <td colspan="2">
              <b id="grandTotal"><?php echo number_format($grandTotal, 2); ?></b>
            </td>
          </tr>
        </table>

        <p style="margin-top:12px;">
          <a class="btn btn-light"
             href="../../Controller/cartController.php?action=clear"
             onclick="return confirm('Clear cart?');">
             Clear Cart
          </a>

          <a class="btn"
             href="../../Controller/cartController.php?action=checkout"
             onclick="return confirm('Are you sure you want to confirm this order?');">
             Confirm Order
          </a>

          <a class="btn" href="home.php" style="margin-left:8px;">Continue Shopping</a>
        </p>

      <?php } else { ?>
        <p>Your cart is empty.</p>
        <a class="btn" href="home.php">Go to Home</a>
      <?php } ?>

    </div>
  </div>

</div>

<?php include_once "../layouts/footer.php"; ?>

<script src="<?php echo BASE_URL; ?>assets/js/validation.js?v=<?php echo time(); ?>"></script>
