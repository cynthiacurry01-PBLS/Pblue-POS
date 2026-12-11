<?php
include_once("../connection/conn.php");

$conn = connection();
$id = $_GET['id'];
$sql = "SELECT * FROM product WHERE id ='$id'";
$data = $conn->query($sql) or die($conn->error);
$row = $data->fetch_assoc();

if (isset($_POST['update'])) {
  $name = $_POST['name'];
  $price = $_POST['price'];
  $type = $_POST['type'];
  $pics = $_POST['pic'];
  $pic = $_FILES['pic']['name'];
  if (!empty($pic)) {
    move_uploaded_file($_FILES['pic']['tmp_name'], 'img/' . $pic);
  }
  $picss = $pic == null ? $pics : $pic;

  $sql = "UPDATE product SET product_name ='$name',product_price ='$price',product_type ='$type',product_pic = '$picss' WHERE id = '$id'";
  $conn->query($sql) or die ($conn->error);

  header('Location: products.php?success=Record updated successfully');
  exit;
}

$backUrl = 'products.php';
$pageCss = '../assets/css/admin-edit.css';
$bodyClass = 'ad-page ae-body';
include_once("header.php");

function aeProductEsc($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
$productImage = !empty($row['product_pic']) ? 'img/' . rawurlencode($row['product_pic']) : 'img/admin.png';
?>
<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid ae-page">
      <header class="ae-heading">
        <span class="ae-eyebrow">Product catalog</span>
        <h1 class="ae-title">Edit product</h1>
        <p class="ae-description">Update the product details shown in your menu.</p>
      </header>

      <div class="ae-card">
        <form method="post" enctype="multipart/form-data" class="ae-form">
          <div class="ae-fields">
            <div class="form-group">
              <label for="editProductName">Product name</label>
              <input class="form-control" id="editProductName" type="text" name="name" required value="<?php echo aeProductEsc($row['product_name']); ?>">
            </div>
            <div class="form-group">
              <label for="editProductPrice">Product price</label>
              <div class="ae-price-field">
                <span aria-hidden="true">&#8369;</span>
                <input class="form-control" id="editProductPrice" type="number" name="price" min="0" step="0.01" required value="<?php echo aeProductEsc($row['product_price']); ?>">
              </div>
            </div>
            <div class="form-group">
              <label for="editProductType">Product type</label>
              <select class="form-control" id="editProductType" name="type" required>
                <?php
                $types = ['Main', 'Toppings', 'Noodels', 'Others', 'Appetizer', 'Salad', 'Desert', 'Drinks'];
                if (!in_array($row['product_type'], $types, true)) { $types[] = $row['product_type']; }
                foreach ($types as $type) { ?>
                  <option value="<?php echo aeProductEsc($type); ?>" <?php echo $row['product_type'] === $type ? 'selected' : ''; ?>><?php echo aeProductEsc($type); ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="form-group ae-image-group">
              <label for="editProductPicture">Product picture</label>
              <div class="ae-image-picker">
                <img class="ae-image-preview" src="<?php echo aeProductEsc($productImage); ?>" alt="Current product image" onerror="this.onerror=null;this.src='img/admin.png';">
                <div class="ae-image-input">
                  <p class="ae-image-name"><?php echo !empty($row['product_pic']) ? aeProductEsc($row['product_pic']) : 'No image uploaded'; ?></p>
                  <input id="editProductPicture" type="file" name="pic" accept="image/*">
                  <label class="ae-file-button" for="editProductPicture">Choose a new image</label>
                  <input type="hidden" name="pic" value="<?php echo aeProductEsc($row['product_pic']); ?>">
                </div>
              </div>
            </div>
          </div>
          <div class="ae-actions">
            <a class="ae-button ae-button--secondary" href="products.php">Cancel</a>
            <button type="submit" name="update" class="ae-button ae-button--primary">Save changes</button>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>
<?php include("footer.php"); ?>
