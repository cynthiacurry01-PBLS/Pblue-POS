<?php
include_once("../connection/conn.php");
$conn = connection();

if (isset($_POST['submit'])) {

  $name = $_POST['name'];
  $uname = $_POST['uname'];
  $email = $_POST['email'];
  $contact = $_POST['contact'];
  $pass = $_POST['password'];
  $role = $_POST['role'];

  // TODO(Backend) SECURITY: This insert runs BEFORE header.php's login check, so a visitor who is
  //   not logged in can still create users by POSTing here. Move the Admin-only check above this block
  //   (shared auth guard file).
  // TODO(Backend): Use a prepared statement (SQL injection), hash the password with password_hash(),
  //   check duplicate username/email, and validate every field on the server (browser validation can be bypassed).
  // TODO(Backend): Role values are 'Admin'/'Staff' here, while the Figma shows "Cashier" and "Owner/Admin".
  //   Confirm the final role names. header.php currently requires the exact value 'Admin'.
  $sql = "INSERT INTO `user`( `name`, `username`, `email`, `contact`, `password`, `role`) VALUES ('$name','$uname','$email','$contact','$pass','$role')";
  $conn->query($sql) or die ($conn->error);

  header('Location: user.php?success=Record added');
  exit;
}

$pageCss   = '../assets/css/admin-users.css';
$bodyClass = 'ad-page';
include("header.php");

function adEsc($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// TODO(Backend): Select only the columns the page needs. Do not load passwords into the page.
//                Confirm the sort order (the Figma list is oldest to newest by date registered).
$sql = "SELECT * FROM user ORDER BY name DESC";
$employees = $conn->query($sql) or die($conn->error);
?>
<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid au-page">

      <?php /* TODO(Backend): success/error come from the URL, so anyone can craft a link with any message.
                Replace with session flash messages. Escaped below as a stopgap. */ ?>
      <?php if (isset($_GET['success'])) { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?php echo adEsc($_GET['success']); ?>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
      <?php } ?>
      <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?php echo adEsc($_GET['error']); ?>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
      <?php } ?>

      <div class="au-toolbar">
        <div class="au-heading">
          <h1 class="au-title">User List</h1>
          <button type="button" class="au-pill au-pill--primary au-pill--sm" data-toggle="modal" data-target="#addUserModal">Add User</button>
        </div>

        <form class="au-search" role="search">
          <label class="sr-only" for="adUserSearch">Search users</label>
          <input type="search" id="adUserSearch" class="au-search__input" placeholder="Search users" autocomplete="off">
          <button type="submit" class="au-search__btn" aria-label="Search"><i class="fas fa-search"></i></button>
        </form>
      </div>

      <div class="au-card">
        <table id="adUsersTable" class="au-table">
          <thead>
            <tr>
              <th>Full name</th>
              <th>Email</th>
              <th>Contact Number</th>
              <th>Role</th>
              <th>Password</th><?php /* TODO(Backend): Showing passwords is unsafe. Hash them in the DB and remove this column. */ ?>
              <th>Date Registered</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $employees->fetch_assoc()) {
              $ts = strtotime((string)$row['date_register']); ?>
              <tr>
                <td>
                  <span class="au-name"><?php echo adEsc($row['name']); ?></span>
                  <span class="au-sub">@<?php echo adEsc($row['username']); ?></span>
                </td>
                <td><?php echo adEsc($row['email']); ?></td>
                <td><?php echo adEsc($row['contact']); ?></td>
                <td><?php echo adEsc($row['role']); ?></td>
                <td><?php echo adEsc($row['password']); ?></td>
                <td data-order="<?php echo (int)$ts; ?>"><?php echo $ts ? date('m - d - Y', $ts) : adEsc($row['date_register']); ?></td>
                <td>
                  <div class="au-actions">
                    <a class="au-btn au-btn--edit" href="edituser.php?id=<?php echo adEsc($row['id']); ?>">Edit</a>
                    <?php /* TODO(Backend): deleteuser.php must check the Admin role, accept POST only, use a CSRF token,
                              and refuse to delete the logged-in admin or the last admin. */ ?>
                    <form class="ad-delete-form" action="deleteuser.php" method="post" data-name="<?php echo adEsc($row['name']); ?>">
                      <button type="submit" name="delete" class="au-btn au-btn--delete">Delete</button>
                      <input type="hidden" name="email" value="<?php echo adEsc($row['email']); ?>">
                      <input type="hidden" name="id" value="<?php echo adEsc($row['id']); ?>">
                    </form>
                  </div>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

    </div>
  </section>
</div>

<!-- Add User modal (same fields and names as before) -->
<div class="modal fade au-modal" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="addUserTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="addUserTitle">Add new User</h2>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <form method="post">
          <div class="form-group">
            <label for="auName">Name</label>
            <input class="form-control" type="text" id="auName" name="name" required>
          </div>
          <div class="form-group">
            <label for="auUname">Username</label>
            <input class="form-control" type="text" id="auUname" name="uname" required>
          </div>
          <div class="form-group">
            <label for="auRole">Role</label>
            <select class="form-control" id="auRole" name="role" required>
              <option value="" hidden>Select role</option>
              <option>Admin</option>
              <option>Staff</option>
            </select>
          </div>
          <div class="form-group">
            <label for="auEmail">E-mail</label>
            <input class="form-control" type="email" id="auEmail" name="email" required>
          </div>
          <div class="form-group">
            <label for="auContact">Contact Number</label>
            <input class="form-control" type="tel" id="auContact" name="contact" required>
          </div>
          <div class="form-group">
            <label for="auPassword">Password</label>
            <input class="form-control" type="password" id="auPassword" name="password" autocomplete="new-password" required>
          </div>
          <div class="au-modal__actions">
            <button type="button" class="au-pill au-pill--ghost" data-dismiss="modal">Close</button>
            <button type="submit" name="submit" class="au-pill au-pill--primary">Submit</button>
          </div>
        </form>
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
<script src="../template/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../template/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../template/dist/js/adminlte.min.js"></script>
<script src="../assets/js/admin-users.js"></script>
</body>
</html>