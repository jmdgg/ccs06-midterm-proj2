<?php
include "db_conn.php";
$id = $_GET["id"];

if (isset($_POST["submit"])) {
  $name     = $_POST['name'];
  $date_now = date('Y-m-d H:i:s');
  $sql      = "UPDATE `menus` SET `Name`='$name', `DateUpdated`='$date_now' WHERE `ID` = $id";
  $result   = mysqli_query($conn, $sql);
  if ($result) {
    header("Location: index.php?msg=Menu updated successfully");
  } else {
    echo "Failed: " . mysqli_error($conn);
  }
}

$sql    = "SELECT * FROM `menus` WHERE `ID` = $id LIMIT 1";
$result = mysqli_query($conn, $sql);
$row    = mysqli_fetch_assoc($result);

$active_nav = 'menus';
include 'header.php';
?>
<div class="page">
  <div class="page-header">
    <div>
      <h1>Edit Menu</h1>
      <p>Update the details below and click save</p>
    </div>
  </div>

  <div class="form-card">
    <form action="" method="post">
      <div class="form-group">
        <label>Menu Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($row['Name']); ?>" required>
      </div>
      <div class="form-group">
        <label>Date Created</label>
        <input type="text" value="<?php echo $row['DateCreated']; ?>" disabled>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary" name="submit"><i class="fa-solid fa-check"></i> Update</button>
        <a href="index.php" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php include 'footer.php'; ?>
