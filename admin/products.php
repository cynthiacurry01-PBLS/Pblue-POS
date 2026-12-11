<?php
include_once("../connection/conn.php");
$conn = connection();

$pageCss   = '../assets/css/admin-products.css';
$bodyClass = 'ad-page ap-body';
include("header.php");

function apEsc($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// TODO(Backend): Select only the columns this page needs (id, product_name, product_price,
//                product_type, product_pic, status) and confirm the sort order. The old page had none.
$sql = "SELECT * FROM product ORDER BY id DESC";
$products = $conn->query($sql) or die($conn->error);

// Category choices for the Add Product modal (same source as addproduct.php: the `category` table).
// TODO(Backend): post.sql has duplicate category names (e.g. "Drinks" twice). DISTINCT hides the
//                duplicates here, but the real fix is cleaning the category table.
//                Also: product_type stores the category NAME, not its id. Consider a category_id foreign key.
$cats = $conn->query("SELECT DISTINCT category_name FROM category ORDER BY category_name") or die($conn->error);
?>
<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid ap-page">

      <?php /* TODO(Backend): success/error come from the URL, so anyone can craft a link with any message.
                Replace with session flash messages. Escaped below as a stopgap. */ ?>
      <?php if (isset($_GET['success'])) { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?php echo apEsc($_GET['success']); ?>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
      <?php } ?>
      <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?php echo apEsc($_GET['error']); ?>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
      <?php } ?>

      <div class="ap-toolbar">
        <div class="ap-heading">
          <h1 class="ap-title">Products List</h1>
          <?php /* Opens the Add Product modal. It posts to addproduct.php, which still does the insert. */ ?>
          <button type="button" class="ap-pill ap-pill--primary ap-pill--sm" data-toggle="modal" data-target="#addProductModal">Add product</button>
        </div>

        <form class="ap-search" role="search" id="apSearchForm">
          <label class="sr-only" for="apSearch">Search products</label>
          <input type="search" id="apSearch" class="ap-search__input" placeholder="Search products" autocomplete="off">
          <button type="submit" class="ap-search__btn" aria-label="Search"><i class="fas fa-search"></i></button>
        </form>
      </div>

      <?php /* TODO(Backend): The Status column and its Enabled/Disabled toggle were removed from this list by design request.
                update_status.php still exists but nothing calls it now. Decide where enabling/disabling a product lives
                (e.g. a toggle on editprod.php), and make sure the customer/cashier menu still hides disabled products. */ ?>
      <?php /* TODO(Backend): Search filters only the rows already on the page (in the browser).
                If the list grows large, move search + pagination to the server (LIKE query + LIMIT/OFFSET).
                The old DataTables export buttons (copy/CSV/Excel/PDF/print) were removed in this redesign.
                If they are still needed, build a server-side export. */ ?>
      <div class="ap-card">
        <div class="ap-scroll">
          <table id="apProductsTable" class="ap-table">
            <thead>
              <tr>
                <th class="ap-col-img">Product Image</th>
                <th>Product Name</th>
                <th>Product Price</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $products->fetch_assoc()) {
                $pic  = !empty($row['product_pic']) ? 'img/' . rawurlencode($row['product_pic']) : 'img/admin.png';
                $price = is_numeric($row['product_price']) ? number_format((float)$row['product_price'], 2) : $row['product_price'];
                // TODO(Backend): product_price is a varchar(15). Change it to DECIMAL(10,2) and validate it on insert/update.
              ?>
                <tr>
                  <td class="ap-col-img">
                    <img class="ap-thumb" src="<?php echo apEsc($pic); ?>" alt="<?php echo apEsc($row['product_name']); ?>" loading="lazy"
                         onerror="this.onerror=null;this.src='img/admin.png';">
                  </td>
                  <td>
                    <span class="ap-name"><?php echo apEsc($row['product_name']); ?></span>
                    <span class="ap-sub"><?php echo apEsc($row['product_type']); ?></span>
                  </td>
                  <td class="ap-price">&#8369;<?php echo apEsc($price); ?></td>
                  <td>
                    <div class="ap-actions">
                      <a class="ap-btn ap-btn--edit" href="editprod.php?id=<?php echo urlencode($row['id']); ?>">Edit</a>
                      <?php /* TODO(Backend): deleteprod.php must check the Admin role, accept POST only, use a CSRF token,
                                use a prepared statement, and call exit after header(). It also needs a rule for products
                                that already appear in orders (block the delete, or switch to a soft delete / "disabled"). */ ?>
                      <form class="ap-delete-form" action="deleteprod.php" method="post" data-name="<?php echo apEsc($row['product_name']); ?>">
                        <input type="hidden" name="id" value="<?php echo apEsc($row['id']); ?>">
                        <?php /* deleteprod.php checks isset($_POST['delete']); the confirm dialog submits the form
                                  from JS, which drops the button's name, so the field is sent as a hidden input. */ ?>
                        <input type="hidden" name="delete" value="1">
                        <button type="submit" class="ap-btn ap-btn--delete">Delete</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php } ?>
              <tr class="ap-empty-row" id="apEmptyRow" hidden>
                <td colspan="4" id="apEmptyText">No products yet. Use Add product to create the first one.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>
</div>

<!-- Add Product modal. Same field names as addproduct.php (name, price, type, pic, submit). -->
<div class="modal fade ap-modal" id="addProductModal" tabindex="-1" role="dialog" aria-labelledby="addProductTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="addProductTitle">Add new product</h2>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <?php /* TODO(Backend): addproduct.php must validate the upload (type, size, rename to a unique name),
                  use a prepared statement, validate the price, and run the Admin check before the insert.
                  It also has no `exit` after header(). */ ?>
        <form action="addproduct.php" method="post" enctype="multipart/form-data">
          <div class="form-group">
            <label for="apName">Product name</label>
            <input class="form-control" type="text" id="apName" name="name" required>
          </div>
          <div class="form-group">
            <label for="apPrice">Product price (&#8369;)</label>
            <input class="form-control" type="text" inputmode="decimal" pattern="[0-9]+(\.[0-9]{1,2})?" id="apPrice" name="price" required>
          </div>
          <div class="form-group">
            <label for="apType">Product type</label>
            <select class="form-control" id="apType" name="type" required>
              <option value="" hidden>Select a category</option>
              <?php while ($c = $cats->fetch_assoc()) { ?>
                <option value="<?php echo apEsc($c['category_name']); ?>"><?php echo apEsc($c['category_name']); ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label for="apPic">Product picture</label>
            <input class="form-control ap-file" type="file" id="apPic" name="pic" accept="image/*">
          </div>
          <div class="ap-modal__actions">
            <button type="button" class="ap-pill ap-pill--ghost" data-dismiss="modal">Cancel</button>
            <button type="submit" name="submit" class="ap-pill ap-pill--primary">Add product</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Delete confirmation (filled in by admin-products.js) -->
<div class="modal fade ap-modal" id="deleteProductModal" tabindex="-1" role="dialog" aria-labelledby="deleteProductTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="deleteProductTitle">Delete product</h2>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <p class="ap-confirm-text">Delete <strong id="apDeleteName">this product</strong>? This can&rsquo;t be undone.</p>
        <div class="ap-modal__actions">
          <button type="button" class="ap-pill ap-pill--ghost" data-dismiss="modal">Cancel</button>
          <button type="button" class="ap-pill ap-pill--danger" id="apDeleteConfirm">Delete</button>
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="main-footer">
  <strong>&copy; <?php echo date('Y'); ?> Cynthia Curry.</strong> All rights reserved.
</footer>
</div>
<!-- ./wrapper -->

<script src="../template/plugins/jquery/jquery.min.js"></script>
<script src="../template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../template/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="../template/dist/js/adminlte.min.js"></script>
<script src="../assets/js/admin-products.js"></script>
</body>
</html>