<?php
include "db_conn.php";

// Handle form submission — sync checkboxes to DB
if (isset($_POST["submit"])) {
  $menuID  = (int) $_POST['menuID'];
  $checked = $_POST['products'] ?? []; // array of checked productIDs (empty if none)

  // 1. Get all currently assigned productIDs for this menu
  $existing_result = mysqli_query($conn, "SELECT `productID` FROM `menuproducts` WHERE `menuID` = $menuID");
  $existing = [];
  while ($r = mysqli_fetch_assoc($existing_result)) {
    $existing[] = (int) $r['productID'];
  }

  $checked = array_map('intval', $checked);

  // 2. INSERT products that are newly checked but not yet in DB
  $to_add = array_diff($checked, $existing);
  foreach ($to_add as $productID) {
    mysqli_query($conn, "INSERT INTO `menuproducts`(`menuID`, `productID`) VALUES ($menuID, $productID)");
  }

  // 3. DELETE products that were unchecked but previously existed
  $to_remove = array_diff($existing, $checked);
  foreach ($to_remove as $productID) {
    mysqli_query($conn, "DELETE FROM `menuproducts` WHERE `menuID` = $menuID AND `productID` = $productID");
  }

  header("Location: menuproducts_index.php?msg=Menu products updated successfully");
  exit;
}

// Load all menus for the menu selector
$menus_result = mysqli_query($conn, "SELECT `ID`, `Name` FROM `menus` WHERE `DateDeleted` IS NULL ORDER BY `Name` ASC");

// Determine selected menu (from GET param or first menu)
$selected_menu_id   = isset($_GET['menuID']) ? (int) $_GET['menuID'] : 0;
$selected_menu_name = '';

// If no menuID in URL, default to first menu
if ($selected_menu_id === 0) {
  $first = mysqli_fetch_assoc(mysqli_query($conn, "SELECT `ID` FROM `menus` WHERE `DateDeleted` IS NULL ORDER BY `Name` ASC LIMIT 1"));
  if ($first) $selected_menu_id = (int) $first['ID'];
}

// Get name of selected menu
if ($selected_menu_id) {
  $name_res = mysqli_query($conn, "SELECT `Name` FROM `menus` WHERE `ID` = $selected_menu_id LIMIT 1");
  $name_row = mysqli_fetch_assoc($name_res);
  $selected_menu_name = $name_row['Name'] ?? '';
}

// Get all products
$products_result = mysqli_query($conn, "SELECT `ID`, `name`, `price`, `imagePath` FROM `products` ORDER BY `name` ASC");
$all_products = [];
while ($p = mysqli_fetch_assoc($products_result)) {
  $all_products[] = $p;
}

// Get already-assigned productIDs for selected menu
$assigned = [];
if ($selected_menu_id) {
  $assigned_result = mysqli_query($conn, "SELECT `productID` FROM `menuproducts` WHERE `menuID` = $selected_menu_id");
  while ($a = mysqli_fetch_assoc($assigned_result)) {
    $assigned[] = (int) $a['productID'];
  }
}

$active_nav = 'menuproducts';
include 'header.php';
?>

<div class="page">
  <div class="page-header">
    <div>
      <h1>Assign Products</h1>
      <p>Assign Patatas corner products</p>
    </div>
    <a href="menuproducts_index.php" class="btn btn-ghost"><i class="fa-solid fa-arrow-left"></i> Back</a>
  </div>

  <!-- Menu Selector Tabs -->
  <div style="margin-bottom:1.75rem;">
    <p style="font-size:0.78rem;font-weight:800;text-transform:uppercase;letter-spacing:0.08em;color:var(--green);margin-bottom:0.6rem;">Select Menu</p>
    <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
      <?php
      mysqli_data_seek($menus_result, 0);
      while ($menu = mysqli_fetch_assoc($menus_result)):
        $is_active = ((int)$menu['ID'] === $selected_menu_id);
      ?>
        <a href="menuproducts_add.php?menuID=<?php echo $menu['ID']; ?>"
           style="
             padding: 0.45rem 1.1rem;
             border-radius: 20px;
             font-weight: 800;
             font-size: 0.88rem;
             text-decoration: none;
             border: 2px solid <?php echo $is_active ? 'var(--green)' : 'var(--border)'; ?>;
             background: <?php echo $is_active ? 'var(--green)' : '#fff'; ?>;
             color: <?php echo $is_active ? 'var(--yellow)' : 'var(--muted)'; ?>;
             transition: all 0.15s;
           ">
          <?php echo htmlspecialchars($menu['Name']); ?>
        </a>
      <?php endwhile; ?>
    </div>
  </div>

  <!-- Product Checkboxes -->
  <form action="" method="post">
    <input type="hidden" name="menuID" value="<?php echo $selected_menu_id; ?>">

    <?php if (empty($all_products)): ?>
      <div style="text-align:center;padding:3rem;color:var(--muted);font-weight:700;">
        No products found. <a href="products_add.php" style="color:var(--green)">Add some products first.</a>
      </div>
    <?php else: ?>

      <!-- Select All toggle -->
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
        <p style="font-size:0.78rem;font-weight:800;text-transform:uppercase;letter-spacing:0.08em;color:var(--green);">
          Products for: <span style="color:var(--text)"><?php echo htmlspecialchars($selected_menu_name); ?></span>
        </p>
        <label style="display:flex;align-items:center;gap:0.4rem;font-size:0.85rem;font-weight:800;color:var(--muted);cursor:pointer;">
          <input type="checkbox" id="selectAll" style="accent-color:var(--green);width:16px;height:16px;">
          Select All
        </label>
      </div>

      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1rem;margin-bottom:1.5rem;">
        <?php foreach ($all_products as $product):
          $is_checked = in_array((int)$product['ID'], $assigned);
        ?>
          <label class="product-card <?php echo $is_checked ? 'product-card--checked' : ''; ?>"
                 for="product_<?php echo $product['ID']; ?>">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:0.5rem;">
              <div style="display:flex;align-items:center;gap:0.75rem;flex:1;min-width:0;">
                <?php if (!empty($product['imagePath'])):
                  $base = rtrim(dirname($_SERVER['PHP_SELF']), '/');
                  $src  = $base . '/' . $product['imagePath'];
                ?>
                  <img src="<?php echo htmlspecialchars($src); ?>"
                       alt="<?php echo htmlspecialchars($product['name']); ?>"
                       style="width:44px;height:44px;object-fit:cover;border-radius:8px;flex-shrink:0;"
                       onerror="this.style.display='none'">
                <?php else: ?>
                  <div style="width:44px;height:44px;border-radius:8px;background:var(--bg);flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">🍟</div>
                <?php endif; ?>
                <div style="min-width:0;">
                  <div style="font-weight:800;font-size:0.9rem;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    <?php echo htmlspecialchars($product['name']); ?>
                  </div>
                  <div style="font-size:0.78rem;color:var(--muted);font-weight:700;">
                    &#8369;<?php echo number_format($product['price'], 2); ?>
                  </div>
                </div>
              </div>
              <input type="checkbox"
                     class="product-checkbox"
                     id="product_<?php echo $product['ID']; ?>"
                     name="products[]"
                     value="<?php echo $product['ID']; ?>"
                     <?php echo $is_checked ? 'checked' : ''; ?>
                     style="accent-color:var(--green);width:18px;height:18px;flex-shrink:0;margin-top:2px;cursor:pointer;">
            </div>
          </label>
        <?php endforeach; ?>
      </div>

      <div style="display:flex;gap:0.75rem;padding-top:1.25rem;border-top:2px dashed var(--border);">
        <button type="submit" class="btn btn-primary" name="submit"><i class="fa-solid fa-check"></i> Save Changes</button>
        <a href="menuproducts_index.php" class="btn btn-ghost">Cancel</a>
      </div>

    <?php endif; ?>
  </form>
</div>

<style>
.product-card {
  display: block;
  background: #fff;
  border: 2px solid var(--border);
  border-radius: var(--radius);
  padding: 0.9rem;
  cursor: pointer;
  transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
  user-select: none;
}
.product-card:hover {
  border-color: var(--green);
  box-shadow: 0 3px 12px rgba(232,0,28,0.10);
}
.product-card--checked {
  border-color: var(--green);
  background: #fff5f5;
}
</style>

<script>
  // Clicking the card toggles its checkbox
  document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('click', function(e) {
      if (e.target.type === 'checkbox') return; // don't double-toggle
      const cb = this.querySelector('.product-checkbox');
      cb.checked = !cb.checked;
      this.classList.toggle('product-card--checked', cb.checked);
    });
  });

  // Keep card style in sync when checkbox is clicked directly
  document.querySelectorAll('.product-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
      this.closest('.product-card').classList.toggle('product-card--checked', this.checked);
    });
  });

  // Select All toggle
  document.getElementById('selectAll').addEventListener('change', function() {
    document.querySelectorAll('.product-checkbox').forEach(cb => {
      cb.checked = this.checked;
      cb.closest('.product-card').classList.toggle('product-card--checked', this.checked);
    });
  });
</script>

<?php include 'footer.php'; ?>