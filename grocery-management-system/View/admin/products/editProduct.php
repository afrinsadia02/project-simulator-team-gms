<?php
require_once "../../../config.php";
require_once "../../../Model/productModel.php";

// auth check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("location: ../../auth/login.php");
    exit;
}

if(!isset($_GET['id']) || $_GET['id'] == ""){
    header("location: productList.php?error=invalid_request");
    exit;
}

$id = $_GET['id'];
$result = getProductById($id);

if(!$result || mysqli_num_rows($result) != 1){
    header("location: productList.php?error=not_found");
    exit;
}

$product = mysqli_fetch_assoc($result);

// include layout header
include_once "../../layouts/header.php";
?>

<div class="container">

  <?php include_once "../../layouts/nav_admin.php"; ?>

  <div class="content">
    <div class="card">

      <h2>Edit Product</h2>

      <?php
      if(isset($_GET['error'])){
          echo "<p style='color:red;'>".$_GET['error']."</p>";
      }
      ?>

      <form method="post" action="../../../Controller/productController.php">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

        <table>
          <tr>
            <td>Name</td>
            <td>
              <input type="text" name="name" value="<?php echo $product['name']; ?>">
            </td>
          </tr>
          <tr>
            <td>Price</td>
            <td>
              <input type="text" name="price" value="<?php echo $product['price']; ?>">
            </td>
          </tr>
          <tr>
            <td>Quantity</td>
            <td>
              <input type="text" name="quantity" value="<?php echo $product['quantity']; ?>">
            </td>
          </tr>
          <tr>
            <td></td>
            <td>
              <input type="submit" value="Update" class="btn">
            </td>
          </tr>
        </table>
      </form>

      <p><a href="productList.php">Back to Product List</a></p>

    </div>
  </div>

</div>

<?php include_once "../../layouts/footer.php"; ?>
