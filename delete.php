<?php
include "db_conn.php";

$id = $_GET["id"];
$date_now = date('Y-m-d H:i:s');

// Soft delete — sets DateDeleted instead of permanently removing the record
$sql = "UPDATE `menus` SET `DateDeleted`='$date_now' WHERE `ID` = $id";

$result = mysqli_query($conn, $sql);

if ($result) {
  header("Location: index.php?msg=Menu item deleted successfully");
} else {
  echo "Failed: " . mysqli_error($conn);
}