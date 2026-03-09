<?php
include "db_conn.php";

$id = $_GET["id"];

// Hard delete — products table has no DateDeleted column
$sql = "DELETE FROM `products` WHERE `ID` = $id";
$result = mysqli_query($conn, $sql);

if ($result) {
  header("Location: products_index.php?msg=Product deleted successfully");
} else {
  echo "Failed: " . mysqli_error($conn);
}
