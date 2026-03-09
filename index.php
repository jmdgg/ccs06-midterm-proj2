<?php
include "db_conn.php";
$active_nav = 'menus';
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
      <h1>Menus</h1>
      <p>Manage your restaurant's menu listings</p>
    </div>
    <a href="add_new.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add New Menu</a>
  </div>

  <div class="table-wrap">
    <table class="app-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Date Created</th>
          <th>Date Updated</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT * FROM `menus` WHERE `DateDeleted` IS NULL ORDER BY `ID` ASC";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) === 0):
        ?>
          <tr><td colspan="5"><div class="empty-state">No menus found. Add one above.</div></td></tr>
        <?php else: while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td style="color:var(--muted)">#<?php echo $row["ID"]; ?></td>
            <td><strong><?php echo htmlspecialchars($row["Name"]); ?></strong></td>
            <td style="color:var(--muted);font-size:0.82rem"><?php echo $row["DateCreated"]; ?></td>
            <td style="color:var(--muted);font-size:0.82rem"><?php echo $row["DateUpdated"]; ?></td>
            <td>
              <a href="edit.php?id=<?php echo $row["ID"]; ?>" class="btn btn-ghost btn-icon" title="Edit">
                <i class="fa-solid fa-pen-to-square"></i>
              </a>
              <a href="delete.php?id=<?php echo $row["ID"]; ?>" class="btn btn-danger btn-icon" title="Delete"
                 onclick="return confirm('Delete this menu?')" style="margin-left:0.4rem">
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
