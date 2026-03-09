<?php
include "db_conn.php";
$id = $_GET["id"];

if (isset($_POST["submit"])) {
  $name      = $_POST['name'];
  $price     = $_POST['price'];
  $imagePath = $_POST['imagePath'];
  $sql       = "UPDATE `products` SET `name`='$name', `price`='$price', `imagePath`='$imagePath' WHERE `ID` = $id";
  $result    = mysqli_query($conn, $sql);
  if ($result) {
    header("Location: products_index.php?msg=Product updated successfully");
  } else {
    echo "Failed: " . mysqli_error($conn);
  }
}

$sql    = "SELECT * FROM `products` WHERE `ID` = $id LIMIT 1";
$result = mysqli_query($conn, $sql);
$row    = mysqli_fetch_assoc($result);

$active_nav = 'products';
include 'header.php';
?>
<div class="page">
  <div class="page-header">
    <div>
      <h1>Edit Product</h1>
      <p>Update the details and click save</p>
    </div>
  </div>

  <div class="form-card">
    <form action="" method="post">
      <div class="form-group">
        <label>Product Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
      </div>
      <div class="form-group">
        <label>Price</label>
        <input type="number" step="0.01" min="0" name="price" value="<?php echo $row['price']; ?>" required>
      </div>
      <div class="form-group">
        <label>Image Path</label>
        <input type="text" name="imagePath" value="<?php echo htmlspecialchars($row['imagePath']); ?>">
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary" name="submit"><i class="fa-solid fa-check"></i> Update</button>
        <a href="products_index.php" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php include 'footer.php'; ?>
