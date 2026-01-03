<?php
require_once "../../../config.php";

// auth check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("location: ../../auth/login.php");
    exit;
}

// include layout header
include_once "../../layouts/header.php";
?>

<div class="container">

  <?php include_once "../../layouts/nav_admin.php"; ?>

  <div class="content">
    <div class="card">

      <h2>Add Product</h2>

      <?php
      if(isset($_GET['error'])){
          echo "<p style='color:red;'>".$_GET['error']."</p>";
      }
      ?>

      <form method="post" action="../../../Controller/productController.php" enctype="multipart/form-data">

        <input type="hidden" name="action" value="add">

        <table>
          <tr>
            <td>Name</td>
            <td><input type="text" name="name"></td>
          </tr>
          <tr>
            <td>Category</td>
            <td>
              <select name="category">
                <option value="Fruits & Veg">Fruits & Veg</option>
                <option value="Fish & Meat">Fish & Meat</option>
                <option value="Grocery">Grocery</option>
                <option value="Dairy">Dairy</option>
                <option value="Beverages">Beverages</option>
              </select>
            </td>
          </tr>
          <tr>
            <td>Price</td>
            <td><input type="text" name="price"></td>
          </tr>
          <tr>
            <td>Quantity</td>
            <td><input type="text" name="quantity"></td>
          </tr>
          <tr>
            <td>Image</td>
            <td><input type="file" name="image"></td>
          </tr>

          <tr>
            <td></td>
            <td><input type="submit" value="Add" class="btn"></td>
          </tr>
        </table>
      </form>

      <p><a href="productList.php">Back to Product List</a></p>

    </div>
  </div>

</div>

<?php include_once "../../layouts/footer.php"; ?>
