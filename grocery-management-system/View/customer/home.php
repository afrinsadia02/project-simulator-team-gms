<?php
require_once "../../config.php";
require_once "../../Model/productModel.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("location: ../auth/login.php");
    exit;
}

include_once "../layouts/header.php";

$category = "all";
if(isset($_GET['category']) && $_GET['category'] != ""){
    $category = $_GET['category'];
}

$search = "";
if(isset($_GET['search']) && $_GET['search'] != ""){
    $search = $_GET['search'];
}

$result = getCustomerProducts($category, $search);
?>

<style>
.menu-group{ margin: 12px 0; }
.menu-group summary{ list-style: none; cursor: pointer; }
.menu-group summary::-webkit-details-marker{ display:none; }

.menu-group summary.menu-item{
  display: flex;
  align-items: center;
  justify-content: space-between;
  color: #fff;
  font-weight: 550;
}

.menu-group summary.menu-item::after{
  content: "›";
  font-size: 20px;
  opacity: 0.9;
  transition: transform 0.2s ease;
}

.menu-group[open] summary.menu-item::after{ transform: rotate(90deg); }

.submenu{
  margin-top: 8px;
  padding-left: 12px;
  border-left: 2px solid rgba(255,255,255,0.15);
}
.submenu a{ display: block; margin: 6px 0; }

.active-cat{ background: rgba(255,255,255,0.12); }
</style>

<div class="container">

  <div class="sidebar">
    <a class="menu-item" href="home.php">Home</a>

    <details class="menu-group" <?php echo ($category != "all" ? "open" : ""); ?>>
      <summary class="menu-item">Categories</summary>

      <div class="submenu">
        <a class="menu-item <?php echo ($category=="Fruits & Veg" ? "active-cat" : ""); ?>"
           href="home.php?category=Fruits%20%26%20Veg">Fruits & Veg</a>

        <a class="menu-item <?php echo ($category=="Fish & Meat" ? "active-cat" : ""); ?>"
           href="home.php?category=Fish%20%26%20Meat">Fish & Meat</a>

        <a class="menu-item <?php echo ($category=="Cooking" ? "active-cat" : ""); ?>"
           href="home.php?category=Cooking">Cooking</a>

        <a class="menu-item <?php echo ($category=="Dairy" ? "active-cat" : ""); ?>"
           href="home.php?category=Dairy">Dairy</a>

        <a class="menu-item <?php echo ($category=="Beverages" ? "active-cat" : ""); ?>"
           href="home.php?category=Beverages">Beverages</a>

        <a class="menu-item <?php echo ($category=="all" ? "active-cat" : ""); ?>"
           href="home.php">All Categories</a>
      </div>
    </details>

    <a class="menu-item" href="cart.php">Cart</a>
    <a class="menu-item" href="orders.php">My Orders</a>
    <a class="menu-item" href="<?php echo BASE_URL; ?>Controller/logout.php">Logout</a>
  </div>

  <div class="content">

    <div class="card">
      <h2>Customer Home</h2>
      <p>Welcome, <b><?php echo $_SESSION['name']; ?></b></p>

      <form method="get" action="home.php" class="search-bar">
        <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
        <input type="text" name="search" placeholder="Search product name..."
               value="<?php echo htmlspecialchars($search); ?>">
        <input type="submit" value="Search" class="btn">
        <a href="home.php" class="btn btn-light">Reset</a>
      </form>

      <p style="margin-top:10px;">
        <b>Showing:</b>
        <?php echo ($category == "all") ? "All Categories" : htmlspecialchars($category); ?>
      </p>
    </div>

    <div class="card">
      <h3>Products</h3>

      <?php if($result && mysqli_num_rows($result) > 0){ ?>
        <div class="product-grid">
          <?php while($row = mysqli_fetch_assoc($result)) { ?>

            <div class="product-card">
              <div class="product-img-box">
                <?php if($row['image'] != ""){ ?>
                  <img class="product-img"
                       src="../../assets/images/products/<?php echo $row['image']; ?>">
                <?php } else { ?>
                  <div class="no-image">No Image</div>
                <?php } ?>
              </div>

              <div class="product-title"><?php echo $row['name']; ?></div>
              <div class="product-meta">Category: <b><?php echo $row['category']; ?></b></div>
              <div class="product-meta">Price: <b><?php echo $row['price']; ?></b></div>
              <div class="product-meta">Available: <b><?php echo $row['quantity']; ?></b></div>

              <form method="post" action="../../Controller/cartController.php" style="margin-top:10px;">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="qty" value="1">
                <input type="submit" value="Add to Cart" class="btn">
              </form>
            </div>

          <?php } ?>
        </div>
      <?php } else { ?>
        <p>No products found.</p>
      <?php } ?>
    </div>

  </div>
</div>

<?php include_once "../layouts/footer.php"; ?>
