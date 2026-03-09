<?php
include "db_conn.php";

if (isset($_POST["submit"])) {
  $menuID    = $_POST['menuID'];
  $productID = $_POST['productID'];
  $sql       = "INSERT INTO `menuproducts`(`menuID`, `productID`) VALUES ('$menuID', '$productID')";
  $result    = mysqli_query($conn, $sql);
  if ($result) {
    header("Location: menuproducts_index.php?msg=Product assigned to menu successfully");
  } else {
    echo "Failed: " . mysqli_error($conn);
  }
}

$menus_result    = mysqli_query($conn, "SELECT `ID`, `Name` FROM `menus` WHERE `DateDeleted` IS NULL ORDER BY `Name` ASC");
$products_result = mysqli_query($conn, "SELECT `ID`, `name` FROM `products` ORDER BY `name` ASC");

$active_nav = 'menuproducts';
include 'header.php';
?>
<div class="page">
  <div class="page-header">
    <div>
      <h1>Assign Product to Menu</h1>
      <p>Link a product to a menu from the dropdowns below</p>
    </div>
  </div>

  <div class="form-card">
    <form action="" method="post">
      <div class="form-group">
        <label>Menu</label>
        <select name="menuID" required>
          <option value="" disabled selected>— Select a Menu —</option>
          <?php while ($menu = mysqli_fetch_assoc($menus_result)): ?>
            <option value="<?php echo $menu['ID']; ?>"><?php echo htmlspecialchars($menu['Name']); ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Product</label>
        <select name="productID" required>
          <option value="" disabled selected>— Select a Product —</option>
          <?php while ($product = mysqli_fetch_assoc($products_result)): ?>
            <option value="<?php echo $product['ID']; ?>"><?php echo htmlspecialchars($product['name']); ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary" name="submit"><i class="fa-solid fa-check"></i> Save</button>
        <a href="menuproducts_index.php" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php include 'footer.php'; ?>
