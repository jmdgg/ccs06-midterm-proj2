<?php
include "db_conn.php";
$active_nav = 'products';
include 'header.php';
?>
<div class="page">
  <?php if (isset($_GET["msg"])): ?>
    <div class="app-alert">
      <span><?php echo htmlspecialchars($_GET["msg"]); ?></span>
      <button class="close-btn">&times;</button>
    </div>
  <?php endif; ?>

  <div class="page-header">
    <div>
      <h1>Products</h1>
      <p>Manage your restaurant's product catalogue</p>
    </div>
    <a href="products_add.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add New Product</a>
  </div>

  <div class="table-wrap">
    <table class="app-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Price</th>
          <th>Image</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql    = "SELECT * FROM `products` ORDER BY `ID` ASC";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) === 0):
        ?>
          <tr><td colspan="5"><div class="empty-state">No products found. Add one above.</div></td></tr>
        <?php else: while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td style="color:var(--muted)">#<?php echo $row["ID"]; ?></td>
            <td><strong><?php echo htmlspecialchars($row["name"]); ?></strong></td>
            <td><span class="badge badge-green">&#8369;<?php echo number_format($row["price"], 2); ?></span></td>
            <td>
              <?php if (!empty($row["imagePath"])):
                $base = rtrim(dirname($_SERVER['PHP_SELF']), '/');
                $src  = $base . '/' . $row["imagePath"];
              ?>
                <img src="<?php echo htmlspecialchars($src); ?>"
                     alt="<?php echo htmlspecialchars($row["name"]); ?>"
                     style="width:100px; height:100px; object-fit:cover; border-radius:8px; border:1px solid var(--border);"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline'">
                <span style="color:#e8a020;font-size:0.75rem;display:none">⚠ Not found</span>
              <?php else: ?>
                <span style="color:var(--muted);font-size:0.82rem">No image</span>
              <?php endif; ?>
            </td>
            <td>
              <a href="products_edit.php?id=<?php echo $row["ID"]; ?>" class="btn btn-ghost btn-icon" title="Edit">
                <i class="fa-solid fa-pen-to-square"></i>
              </a>
              <a href="products_delete.php?id=<?php echo $row["ID"]; ?>" class="btn btn-danger btn-icon" title="Delete"
                 onclick="return confirm('Delete this product?')" style="margin-left:0.4rem">
                <i class="fa-solid fa-trash"></i>
              </a>
            </td>
          </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include 'footer.php'; ?>