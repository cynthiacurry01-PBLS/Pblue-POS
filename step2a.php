<?php
include_once("connection/conn.php");
session_start();
$conn = connection();


$ordernum = $_GET['ordernum'];
$total    = $_POST['total'];
$tblnum = $_POST['tblnum'];
$order = $_POST['order_option'];
 
if (isset($_POST['process'])) {
  $ordernum = $_POST['ordernum'];
  $sql = "UPDATE orderlist SET order_option ='$order' WHERE order_number = '$ordernum'";
  $conn->query($sql) or die($conn->error);
  $sql = "UPDATE cook SET order_option ='$order' WHERE order_number = '$ordernum'";
  $conn->query($sql) or die($conn->error);

  $sql      = "SELECT * FROM orderlist WHERE order_number = '$ordernum'";
  $data = $conn->query($sql) or die($conn->error);
  $row = $data->fetch_assoc();
}
$sql = "SELECT * FROM orderlist WHERE order_number = '$ordernum'";
$data = $conn->query($sql) or die($conn->error);
$row = $data->fetch_assoc();
if (isset($_POST['process'])) {
  $txt    = 'please click the button to confirm your order. thank you!';
  $txt    = htmlspecialchars($txt);
  $txt    = rawurlencode($txt);
  $html   = file_get_contents('https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q=' . $txt . '&tl=en-US');
  $player = "<audio hidden autoplay><source src='data:audio/mpeg;base64," . base64_encode($html) . "'></audio>";
  echo $player;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title></title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="template/plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="template/dist/css/adminlte.min.css">
</head>
<style type="text/css">
.card-header{
  font-size: 36px;
  text-align: center;
  font-family: "Times New Roman", Times, serif;
}
</style>
<section class="content" style="width:100%">

      <!-- Default box -->
  
          <div class="container-fluid pt-5 pl-5">
        <div class="row" style="margin-top: -50px; margin-left: -50px;">
          <div class="col-md-3">

            <!-- Profile Image -->
            <div class="card card-primary card-outline">
              <div class="card-header text-center">
                <h3><b>Pacific Blue</b></h3>
              </div>
              <div class="card-body box-profile">
                <div class="text-center">
                <img class="img-fluid img-square" src="admin/img/cy.png" height="50%" width="50%" class="pl-2"
                style="opacity: .8">
              <hr>
              </div>
              <!-- /.card-body -->
            </div>
          </div>

        <!-- Profile Image -->
        <section class="content">

          <!-- /.col -->
      </div>
      <div class="col-md-8">

        <!-- Default box -->
        <div class="card">
          <div class="card-header bg-info">
            <h3 class="card-title">Your Order</h3>

            <div class="card-tools">

            </div>
          </div>
          <div class="card-body">
            <section class="content">

              <!-- Default box -->

              <div class="col-12 d-flex align-items-left justify-content-left">
                <div class="">

                  <?php
                  $sql = "SELECT * FROM orderlist WHERE order_number = '$ordernum'";
                  $employees = $conn->query($sql) or die($conn->error);
                  $row = $employees->fetch_assoc();

                  if ($row['id'] == null): ?>

                  <?php else: ?>
                    <h6><strong>Table Number:
                        <?php echo $row['table_number']; ?>
                      </strong></h6>
                    <h6><strong>Order Number:
                        <?php echo $row['order_number']; ?>
                      </strong></h6>
                      <h6><strong>Date:
                        <?php echo $row['date_ordered']; ?>
                      </strong></h6>
                      <form method="post" action="step3.php">
                        <h6><strong>Staff name:
                        
                        <select name="sname">
                          <option hidden></option>

                          <option>J</option>
                          <option>C</option>
                          <option>R</option>
                          <option>A</option>
                          
                        </select>
                      </strong></h6>
                      
                      <h6><strong>Order:
                        <?php echo $row['order_option']; ?>
                      </strong></h6>
                      <h6><strong>Costumer name:
                        <input type="text" name="name" placeholder="Enter your name" style="width:140px">
                      </strong></h6>
                      <h6><strong>Delivery: <select name="deliver">
      <option hidden></option>
      <option><strong>N/A</strong></option>
      <option style="background-color: green;"><strong>GRAB</strong></option>
      <option style="background-color: pink"><strong>FOOD PANDA</strong></option>
    </select></strong></h6>
                      
                      <br>
                    <h6><strong>Order Details: </strong></h6>
                    <?php do { ?>

                      <b>
                        <?php echo $row['order_details']; ?>
                      </b>
                      (
                      <?php echo $row['order_quantity'] . ' '; ?> <?php echo $row['option'].' '; ?>) -- &#8369;
                      <?php echo $row['total_price'] . '.00'; ?><br>
                      <!--form action="deleteorder2.php" method="post">
                          <button name="delete" class="btn btn-danger btn-sm"><i class="fas fa-trash">
                                  </i><small> Cancel</small></button>
                                  <input type="hidden" name="ordernum" value="<?php //echo $row['order_number']; ?>">
                          <input type="hidden" name="id" value="<?php //echo $row['id']; ?>">
                        </form-->
                    <?php } while ($row = $employees->fetch_assoc()) ?>
                  <?php endif; ?>

                  <?php
                  $sql = "SELECT * FROM orderlist WHERE order_number = '$ordernum'";
                  $employees = $conn->query($sql) or die($conn->error);
                  $row = $employees->fetch_assoc();

                  if ($row['id'] == null): ?>

                  <?php else: ?>
                    <?php do { ?>

                      <?php 
                      $tax = $total * 0.12;
                      $totalp = $total;
                      $sale = $totalp - $tax;
                       ?>

                    <?php } while ($row = $employees->fetch_assoc()) ?>
                  <?php endif; ?>
                  <br>

                  <?php 
                  echo 'Total Amount Sale:-----&#8369;'.number_format($sale,2);
                  echo "<br>";
                  echo 'Tax:(12%)-----&#8369;'. number_format($tax,2);
                  echo '<br>';
                  echo 'Total Price is:-----&#8369;' . number_format($totalp,2); ?>
                  <p class="lead mb-5"><br>

                  </p>
                </div>
              
              <div class="row">
                <div>
                  
                    <input type="hidden" name="total" value="<?php echo $total; ?>">
                    <input type="hidden" name="ordernum" value="<?php echo $ordernum; ?>">
                    <input type="hidden" name="tblnum" value="<?php echo $tblnum; ?>">
                    <button type="submit" name="process" class="btn btn-success btn-sm btn-block" style="margin-left: 100px; width: 200px;height: 80px;font-size: 20px; font-family: serif;position: fixed;"><strong>Confirm Order</strong></button>
                  </form>
                </div>
                <div class="pl-3">
                  <form method="post" action="step1a.php">
                    <input type="hidden" name="ordernum" value="<?php echo $ordernum; ?>">
                    <input type="hidden" name="tblnum" value="<?php echo $tblnum; ?>">
                    <button type="submit" name="back" class="btn btn-warning btn-sm btn-block" style="margin-left: 85px; width: 200px;height: 80px;margin-top: 90px; color:white;background-color:#FFA100; font-size: 20px;font-family: serif; position: fixed;"><strong>Back to Menu</strong></button>
                  </form>
                </div>
              </div>
              </div>



            </section>
          </div>
          <!-- /.card-body -->

        </div>
      </div>
    </div>

  </div>
  <!-- /.card -->
  </div>

  </div>
  <!-- /.card-body -->

  </div>
</section>
<!-- jQuery -->
<script src="template/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="template/dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<!--script src="template/dist/js/demo.js"></script-->

<!-- jQuery -->
<script src="template/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Ekko Lightbox -->
<script src="template/plugins/ekko-lightbox/ekko-lightbox.min.js"></script>
<!-- AdminLTE App -->
<script src="template/dist/js/adminlte.min.js"></script>
<!-- Filterizr-->
<script src="template/plugins/filterizr/jquery.filterizr.min.js"></script>
<!-- AdminLTE for demo purposes -->
<!--script src="template/dist/js/demo.js"></script-->
<!-- Page specific script -->
<script>
  $(function () {
    $(document).on('click', '[data-toggle="lightbox"]', function (event) {
      event.preventDefault();
      $(this).ekkoLightbox({
        alwaysShowClose: true
      });
    });

    $('.filter-container').filterizr({ gutterPixels: 3 });
    $('.btn[data-filter]').on('click', function () {
      $('.btn[data-filter]').removeClass('active');
      $(this).addClass('active');
    });
  })
</script>
</body>

</html> 