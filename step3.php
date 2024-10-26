<?php 
include_once("connection/conn.php");
session_start();
$conn     = connection();
$ordernum = $_POST['ordernum'];
$total =$_POST['total'];
$tblnum = $_POST['tblnum'];
$qty = $_POST['qty'];
$price = $_POST['price'];
$name = $_POST['name'];
$sname = $_POST['sname'];
$deliver = $_POST['deliver'];
if (isset($_POST['process'])) {

  $txt    = '';
  $txt    = htmlspecialchars($txt);
  $txt    = rawurlencode($txt);
  $html   = file_get_contents('https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q=' . $txt . '&tl=en-US');
  $player = "<audio hidden autoplay><source src='data:audio/mpeg;base64," . base64_encode($html) . "'></audio>";
  echo $player;

  $sql = "UPDATE orderlist SET order_stat = 1,name='$name',sname = '$sname',deliver ='$deliver' WHERE order_number = '$ordernum'";
  $conn->query($sql) or die ($conn->error);
  $sql = "UPDATE cook SET order_stat = 1,name='$name',sname = '$sname' WHERE order_number = '$ordernum'";
  $conn->query($sql) or die ($conn->error);
}
//$voice->Speak($word);
echo "Printing...";
echo $ordernum;
$sql = "SELECT * FROM orderlist WHERE order_number = '$ordernum'";
$employees = $conn->query($sql) or die($conn->error);
$row      = $employees->fetch_assoc();
$tablenum = $row['table_number'];
$name = $row['order_details'];
$date = $row['date_ordered'];
$ordernumber = $row['order_number'];
$qty = $row['order_quantity'];
$cname = $row['name'];
$sname = $row['sname'];
$order = $row['order_option'];
$deliver = $row['deliver'];
/* Call this file 'hello-world.php' */
require __DIR__ . '/vendor/autoload.php';
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

try {
  $connector = new WindowsPrintConnector("POS58 Printer");
  $totalp = $total * 0.12;
  $sale = $total - $totalp;

  for ($copy = 1; $copy <= 3; $copy++) {
    /* Print a "Hello world" receipt" */
    $printer = new Printer($connector);
  
    $printer->setEmphasis(true);
    
    $printer->text("PACIFIC BLUE");

     $printer->setEmphasis(false);
    $printer->text("\n\nOrder Number: " . $ordernum . "\nTable Number: " . $tablenum . "\nDate: " . $date ."\nStaff name: ".$sname."\nCostumer name: ".$cname."\nDelivery: ".$deliver."\nOrder: ".$order. "\n\nOrder Details: ");

    $sql = "SELECT * FROM orderlist WHERE order_number = '$ordernum'";
    $result = $conn->query($sql) or die($conn->error);

    while ($row = $result->fetch_assoc()) {
      $name = $row['order_details'];
      $qty = $row['order_quantity'];
      $price = $row['total_price'];
      $option = $row['option'];
      $printer->text("\n" . $name . " (" . $qty . " ".$option." ) " . number_format($price, 2));
    }
    $printer->text("\n\nTotal Amount Sale: " . number_format($sale, 2));
    $printer->text("\nTax (12%): " . number_format($totalp, 2));
    $printer->setEmphasis(true);
    $printer->text("\nTotal Price: " . number_format($total, 2));
    $printer->setEmphasis(false);
    $printer->text("\n\n--------------------------------");
   
    $printer->cut();

    /* Close printer */
    $printer->close();

    if ($copy < 3) {
      sleep(5); // Add a 15-second delay before printing the next copy
    }
  }
} catch (Exception $e) {
  echo "Couldn't print to this printer: " . $e->getMessage() . "\n";
}



?>
<?php
include_once("connection/conn.php");
session_start();
$conn = connection();


$ordernum = $_GET['ordernum'];
$total    = $_POST['total'];
if (isset($_POST['process'])) {
  $ordernum = $_POST['ordernum'];
  $sql      = "SELECT * FROM orderlist WHERE order_number = '$ordernum'";
  $data = $conn->query($sql) or die($conn->error);
  $row      = $data->fetch_assoc();
  $tablenum = $row['table_number'];
}
$sql = "SELECT * FROM orderlist WHERE order_number = '$ordernum'";
$data = $conn->query($sql) or die($conn->error);
$row = $data->fetch_assoc();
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
<section class="content">

      <!-- Default box -->
  
          <div class="container-fluid pt-5 pl-5">
        <div class="row">
          <div class="col-md-3">

            <!-- Profile Image -->
            <div class="card card-primary card-outline">
              <div class="card-header text-center">
                <h3><b style="font-family: sans-serif;">Pacific Blue</b></h3>
              </div>
              <div class="card-body box-profile">
                <div class="text-center">
                <img class="img-fluid img-square" src="admin/img/cy.png" height="90%" width="80%" class="pl-2"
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
            <?php
            $sql = "SELECT * FROM orderlist WHERE order_number = '$ordernum'";
            $employees = $conn->query($sql) or die($conn->error);
            $row = $employees->fetch_assoc();

            if ($row['id'] == null): ?>

            <?php else: ?>
              <h3 class="card-title" style="font-family: sans-serif;">Table Number:
                <?php echo $row['table_number']; ?><br>Order Number:
                <?php echo $row['order_number']; ?>
              </h3>

              <div class="card-tools">

              </div>
            </div>
            <div class="card-body">
              <section class="content">

                <!-- Default box -->

                <div class="col-12 d-flex align-items-left justify-content-left">
                  <div class="" style="width:30%">
                    <h6><strong>Staff name: <?php echo $row['sname']; ?><br> Costumer name: <?php echo $row['name']; ?><br>Order: <?php echo $row['order_option']; ?><br> Delivery: <?php echo $row['deliver']; ?><br>Order Details: </strong></h6>
                    <?php do { ?>

                      <b>
                        <?php echo $row['order_details']; ?>
                      </b>
                      (
                      <?php echo $row['order_quantity'] . ' '; ?> <?php echo $row['option'] . ' '; ?>)
                      <?php echo $row['total_price'] . '.00'; ?> <br>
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
                  
                  <div class="row">
                    <div>
                      <form method="post" action="step1a.php">
                        <input type="hidden" name="tblnum" value="<?php echo $tablenum; ?>">
                        <input type="hidden" name="ordernum" value="<?php echo $ordernum; ?>">
                        <button type="submit" class="btn btn-success" style="margin-left: 300px; width: 200px;height: 80px; margin-top:-290px; font-family:sans-serif;font-size: 20px; position: fixed;"><i class="fas fa-plus">
                      </i><strong>Add Order</strong></button>
                      </form>
                    </div>
                    <div class="pl-3">
                      <form method="get" action="step3a.php">
                        <input type="hidden" name="ordernum" value="<?php echo $ordernum; ?>">
                        <button type="submit" class="btn btn-warning" style="margin-left: 285px; width: 200px;height: 80px;margin-top:-200px;font-size: 20px;font-family: sans-serif;position: fixed; color:white;"><strong>Print</strong></button>
                      </form>
                    </div>


                    
  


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