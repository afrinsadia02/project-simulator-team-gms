<?php
require_once "../../../config.php";
require_once "../../../Model/productModel.php";

// auth check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("location: ../../auth/login.php");
    exit;
}

// include layout header
include_once "../../layouts/header.php";

// category filter
$category = "all";
if(isset($_GET['category']) && $_GET['category'] != ""){
    $category = $_GET['category'];
}

$result = getProductsByCategory($category);
?>

<div class="container">

  <?php include_once "../../layouts/nav_admin.php"; ?>

  <div class="content">
    <div class="card">

      <h2>Product List</h2>

      <?php
      if(isset($_GET['error'])){
          echo "<p style='color:red;'>".$_GET['error']."</p>";
      }
      if(isset($_GET['success'])){
          echo "<p style='color:green;'>".$_GET['success']."</p>";
      }
      ?>

      <!-- ✅ CATEGORY FILTER DROPDOWN (added here) -->
      <form method="get" action="productList.php" style="margin: 10px 0;">
          <label><b>Filter by Category:</b></label>

          <select name="category" onchange="this.form.submit()">
              <option value="all" <?php if($category=="all") echo "selected"; ?>>All</option>
              <option value="Fruits & Vegetables" <?php if($category=="Fruits & Vegetables") echo "selected"; ?>>Fruits & Vegetables</option>
              <option value="Fish & Meat" <?php if($category=="Fish & Meat") echo "selected"; ?>>Fish & Meat</option>
              <option value="Cooking" <?php if($category=="Cooking") echo "selected"; ?>>Cooking</option>
              <option value="Dairy" <?php if($category=="Dairy") echo "selected"; ?>>Dairy</option>
              <option value="Beverages" <?php if($category=="Beverages") echo "selected"; ?>>Beverages</option>
          </select>

          <noscript>
              <input type="submit" value="Filter">
          </noscript>
      </form>

      <p>
        <a href="addProduct.php" class="btn">+ Add New Product</a>
      </p>

      <table>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Qty</th>
          <th>Image</th>
          <th>Status</th>
          <th>Created</th>
          <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['name']; ?></td>
          <td><?php echo $row['category']; ?></td>
          <td><?php echo $row['price']; ?></td>
          <td><?php echo $row['quantity']; ?></td>

          <td>
            <?php if(isset($row['image']) && $row['image'] != ""){ ?>
              <img src="../../../assets/images/products/<?php echo $row['image']; ?>" width="60">
            <?php } else { echo "No Image"; } ?>
          </td>

          <td><?php echo $row['status']; ?></td>
          <td><?php echo $row['created_at']; ?></td>

          <td>
            <a href="../../../Controller/productController.php?action=editForm&id=<?php echo $row['id']; ?>">Edit</a>
            |
            <a href="../../../Controller/productController.php?action=delete&id=<?php echo $row['id']; ?>"
               onclick="return confirm('Delete this product?');">
               Delete
            </a>
          </td>
        </tr>
        <?php } ?>

      </table>

    </div>
  </div>

</div>

<?php include_once "../../layouts/footer.php"; ?>
