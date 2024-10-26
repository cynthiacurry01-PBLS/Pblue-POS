<?php
include_once("connection/conn.php");

$conn   = connection();
$txt    = 'Welcome customer, please choose your table or counter number. Thank you.';
$txt    = htmlspecialchars($txt);
$txt    = rawurlencode($txt);
$html   = file_get_contents('https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q=' . $txt . '&tl=en-US');
$player = "<audio hidden autoplay><source src='data:audio/mpeg;base64," . base64_encode($html) . "'></audio>";
echo $player;
?>
<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <meta property="og:title" content="">
  <meta property="og:type" content="">
  <meta property="og:url" content="">
  <meta property="og:image" content="">
  <link rel="shortcut icon" type="image/x-icon" href="assets/imgs/theme/favicon.ico">
  <link rel="stylesheet" href="assets/css/main.css">
  <!-- <link rel="stylesheet" href="assets/css/custom.css"> -->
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
  .card-header {
    font-size: 36px;
    text-align: center;
    font-family: "Times New Roman", Times, serif;
  }

  /* to make responsive in any device */
  .container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
  }

  .item {
    padding: 10px;
    margin: 5px;
    /*   flex: 1 1 30%; Set flex-basis to 30% */
    min-width: 200px;
  }

  @media screen and (max-width: 768px) {
    .container {
      flex-direction: row;
    }

    .item {
      flex-basis: 100%;
      /* Set full width for mobile */
    }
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
            <h3><b style="font-family: sans-serif;">PACIFIC BLUE</b></h3>
          </div>
          <div class="card-body box-profile">
            <div class="text-center">
              <img class="img-fluid img-square" src="admin/img/cy.png" height="90%" width="80%" class="pl-2"
                style="opacity: .8">
            </div>
            <!-- /.card-body -->
          </div>
        </div>
        <!-- Profile Image -->
        <div class="card card-primary card-outline">
          <div class="card-header text-center">
            <h3><b>Order number list</b></h3>
          </div>
          <div class="card-body box-profile">
            <div class="text-center">
              <form method="post" action="step1a.php">
              <table >
                
              <?php
$sql = "SELECT * FROM orderlist";
$employees = $conn->query($sql) or die($conn->error);

// Initialize an array to keep track of processed order numbers
$processedOrderNumbers = array();

// Check if there are any rows in the result set
if ($employees->num_rows > 0):
    while ($row = $employees->fetch_assoc()):
        // Check if the order number is not in the processed array
        if (!in_array($row['order_number'], $processedOrderNumbers)):
?>
            <tr>
                <td><b>
                  <input type="hidden" name="tblnum" value="<?php echo $row['table_number']; ?>">
                  <input type="hidden" name="ordernum" value="<?php echo $row['order_number']; ?>">
                  <input type="submit" value="<?php echo $row['table_number']; ?>        <?php echo $row['order_number']; ?>" style="font-size: 18px; "></b></td>
                
            </tr>
<?php
            // Add the order number to the processed array
            $processedOrderNumbers[] = $row['order_number'];
        endif;
    endwhile;
endif;
?>

                </table>
              </form>
            </div>
            <!-- /.card-body -->
          </div>
        </div>

        <br>
        <!-- Profile Image -->
        <section class="content">

          <!-- Default box -->



          <!-- /.col -->
      </div>
      <div class="col-md-8">
        <div class="card card-primary card-outline pr-2">
          <div class="card-header text-center">
            <h3><b style="font-family: sans-serif;">Please choose your table number</b></h3>
          </div>
          <div class="col-12">
            <div class="card-body">
              <div class="row">
                <?php
                $sql = "SELECT * FROM tablenums WHERE status = 'available'";
                $employees = $conn->query($sql) or die($conn->error);
                $row = $employees->fetch_assoc();
                if ($row['id'] == null): ?>

                <?php else: ?>
                  <?php do { ?>
                    <?php 
                    if ($row['table_number'] <= 100) { ?>
                    <div class="col-sm-2">
                      <a href="step1.php?tblnum=<?php echo $row['table_number']; ?>">
                        <div class="container mb-3">
                          <img src="img/table.png" alt="Snow" style="max-width:100%;">
                          <div class="centered" style="color: white;">
                            <h1><b><span class="table-number">
                                  <?php echo $row['table_number']; ?>
                                </span></b></h1>
                          </div>
                        <?php  }elseif(1 <= $row['table_number']) { ?>
                          <div class="col-sm-2">
                      <a href="step1.php?tblnum=<?php echo $row['table_number']; ?>">
                        <div class="container mb-3">
                          <img src="img/counter.png" alt="Snow" style="max-width:100%;">
                          <div class="centered" style="color: #313131;">
                            <h1><b><span class="table-number">
                                  <?php echo $row['table_number']; ?>
                                </span></b></h1>
                          </div>
                        <?php } ?>
                          
                        </div>
                      </a>
                    </div>
                  <?php } while ($row = $employees->fetch_assoc()) ?>
                <?php endif; ?>

              </div>
            </div>

          </div>

        </div>
        <!-- /.card -->
      </div>

    </div>
    <!-- /.card-body -->
    <style>
      .table-number {
        font-family: Arial, sans-serif;
        /* Change font family to Arial or any other preferred font */
        font-size: 24px;
        /* Increase font size to 24px or any other preferred size */
      }

      .centered {
        position: absolute;
        top: 30%;
        left: 50%;
        transform: translate(-50%, -50%);
    </style>
    </style>
  </div>
</section>
<!-- jQuery -->
<script src="template/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="template/dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
</body>

</html>