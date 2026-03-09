<?php
include "db_conn.php";

if (isset($_POST["submit"])) {
  $name      = $_POST['name'];
  $price     = $_POST['price'];
  $imagePath = $_POST['imagePath'];
  $sql       = "INSERT INTO `products`(`name`, `price`, `imagePath`) VALUES ('$name', '$price', '$imagePath')";
  $result    = mysqli_query($conn, $sql);
  if ($result) {
    header("Location: products_index.php?msg=Product created successfully");
  } else {
    echo "Failed: " . mysqli_error($conn);
  }
}

$active_nav = 'products';
include 'header.php';
?>
<div class="page">
  <div class="page-header">
    <div>
      <h1>Add New Product</h1>
      <p>Fill in the details below to add a product</p>
    </div>
  </div>

  <div class="form-card">
    <form action="" method="post">
      <div class="form-group">
        <label>Product Name</label>
        <input type="text" name="name" placeholder="e.g. Cheeseburger" required>
      </div>
      <div class="form-group">
        <label>Price</label>
        <input type="number" step="0.01" min="0" name="price" placeholder="e.g. 9.99" required>
      </div>
      <div class="form-group">
        <label>Image Path</label>
        <input type="text" name="imagePath" placeholder="e.g. images/cheeseburger.jpg">
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary" name="submit"><i class="fa-solid fa-check"></i> Save</button>
        <a href="products_index.php" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php include 'footer.php'; ?>
