<?php
include "db_conn.php";
$active_nav = 'menuproducts';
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
      <h1>Menu Products</h1>
      <p>Manage which products belong to which menus</p>
    </div>
    <a href="menuproducts_add.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Assign Product</a>
  </div>

  <div class="table-wrap">
    <table class="app-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Menu</th>
          <th>Product</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT mp.ID, m.Name AS menu_name, p.name AS product_name
                FROM `menuproducts` mp
                JOIN `menus` m ON mp.menuID = m.ID
                JOIN `products` p ON mp.productID = p.ID
                ORDER BY mp.ID ASC";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) === 0):
        ?>
          <tr><td colspan="4"><div class="empty-state">No assignments found. Add one above.</div></td></tr>
        <?php else: while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td style="color:var(--muted)">#<?php echo $row["ID"]; ?></td>
            <td><strong><?php echo htmlspecialchars($row["menu_name"]); ?></strong></td>
            <td><?php echo htmlspecialchars($row["product_name"]); ?></td>
            <td>
              <a href="menuproducts_delete.php?id=<?php echo $row["ID"]; ?>" class="btn btn-danger btn-icon" title="Remove"
                 onclick="return confirm('Remove this product from the menu?')">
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
