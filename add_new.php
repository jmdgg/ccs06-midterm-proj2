<?php
include "db_conn.php";

if (isset($_POST["submit"])) {
  $name     = $_POST['name'];
  $date_now = date('Y-m-d H:i:s');
  $sql      = "INSERT INTO `menus`(`Name`, `DateCreated`, `DateUpdated`, `DateDeleted`) VALUES ('$name', '$date_now', '$date_now', NULL)";
  $result   = mysqli_query($conn, $sql);
  if ($result) {
    header("Location: index.php?msg=New menu item created successfully");
  } else {
    echo "Failed: " . mysqli_error($conn);
  }
}

$active_nav = 'menus';
include 'header.php';
?>
<div class="page">
  <div class="page-header">
    <div>
      <h1>Add New Menu</h1>
      <p>Fill in the details below to create a new menu</p>
    </div>
  </div>

  <div class="form-card">
    <form action="" method="post">
      <div class="form-group">
        <label>Menu Name</label>
        <input type="text" name="name" placeholder="e.g. Breakfast Menu" required>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary" name="submit"><i class="fa-solid fa-check"></i> Save</button>
        <a href="index.php" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php include 'footer.php'; ?>
