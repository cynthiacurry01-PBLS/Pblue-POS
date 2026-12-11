<?php
include_once("../connection/conn.php");

$conn = connection();
$id = $_GET['id'];
$sql = "SELECT * FROM user WHERE id ='$id'";
$data = $conn->query($sql) or die($conn->error);
$row = $data->fetch_assoc();

if (isset($_POST['update'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $contact = $_POST['contact'];
  $pass = $_POST['password'];
  $role = $_POST['role'];

  $sql = "UPDATE user SET name ='$name',username ='$email',email = '$email',contact = '$contact',password ='$pass',role ='$role' WHERE id = '$id'";
  $conn->query($sql) or die ($conn->error);

  header('Location: user.php?success=Record updated successfully');
  exit;
}

$backUrl = 'user.php';
$pageCss = '../assets/css/admin-edit.css';
$bodyClass = 'ad-page ae-body';
include_once("header.php");

function aeUserEsc($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid ae-page">
      <header class="ae-heading">
        <span class="ae-eyebrow">User management</span>
        <h1 class="ae-title">Edit user</h1>
        <p class="ae-description">Update account details and access role.</p>
      </header>

      <div class="ae-card">
        <form method="post" class="ae-form">
          <div class="ae-fields">
            <div class="form-group">
              <label for="editUserName">Name</label>
              <input class="form-control" id="editUserName" type="text" name="name" required value="<?php echo aeUserEsc($row['name']); ?>">
            </div>
            <div class="form-group">
              <label for="editUserEmail">E-mail</label>
              <input class="form-control" id="editUserEmail" type="email" name="email" required value="<?php echo aeUserEsc($row['email']); ?>">
            </div>
            <div class="form-group">
              <label for="editUserContact">Contact number</label>
              <input class="form-control" id="editUserContact" type="tel" name="contact" value="<?php echo aeUserEsc($row['contact']); ?>">
            </div>
            <div class="form-group">
              <label for="editUserPassword">Password</label>
              <input class="form-control" id="editUserPassword" type="text" name="password" required value="<?php echo aeUserEsc($row['password']); ?>">
            </div>
            <div class="form-group">
              <label for="editUserRole">Role</label>
              <select class="form-control" id="editUserRole" name="role" required>
                <option value="Admin" <?php echo $row['role'] === 'Admin' ? 'selected' : ''; ?>>Admin</option>
                <option value="Staff" <?php echo $row['role'] === 'Staff' ? 'selected' : ''; ?>>Staff</option>
              </select>
            </div>
          </div>
          <div class="ae-actions">
            <a class="ae-button ae-button--secondary" href="user.php">Cancel</a>
            <button type="submit" name="update" class="ae-button ae-button--primary">Save changes</button>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>
<?php include("footer.php"); ?>
