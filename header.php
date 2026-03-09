<?php
// header.php — include at the top of every page
// Usage: include 'header.php'; (optionally set $active_nav before including)
// $active_nav options: 'menus', 'products', 'menuproducts'
$active_nav = $active_nav ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <title>Restaurant CRUD</title>
</head>
<body>
  <nav class="app-nav">
    <a href="index.php" class="brand"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR3AJa6OduTRVPH0VPJCPQVA66YRoiSZT0eog&s" width="40px" height="40px">Pamangan Manager</a>
    <div class="nav-links">
      <a href="index.php"              class="<?php echo $active_nav === 'menus'        ? 'active' : ''; ?>">Menus</a>
      <a href="products_index.php"     class="<?php echo $active_nav === 'products'     ? 'active' : ''; ?>">Products</a>
      <a href="menuproducts_index.php" class="<?php echo $active_nav === 'menuproducts' ? 'active' : ''; ?>">Menu Products</a>
    </div>
  </nav>
