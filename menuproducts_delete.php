<?php
include "db_conn.php";

$id = $_GET["id"];

// Hard delete — junction table has no DateDeleted column
$sql = "DELETE FROM `menuproducts` WHERE `ID` = $id";
$result = mysqli_query($conn, $sql);

if ($result) {
  header("Location: menuproducts_index.php?msg=Product removed from menu successfully");
} else {
  echo "Failed: " . mysqli_error($conn);
}
