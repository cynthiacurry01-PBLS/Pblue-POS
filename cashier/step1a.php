<?php
include_once("connection/conn.php");
session_start();
$conn     = connection();
$tblnum   = $_POST['tblnum'];
$ordernum = $_POST['ordernum'];

$sql      = "SELECT * FROM orderlist WHERE order_number = '$ordernum'";
$data = $conn->query($sql) or die($conn->error);
$row = $data->fetch_assoc();
if (isset($_POST['back'])) {
  $txt    = 'Please finalise your order.';
  $txt    = htmlspecialchars($txt);
  $txt    = rawurlencode($txt);
  $html   = file_get_contents('https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q=' . $txt . '&tl=en-US');
  $player = "<audio hidden autoplay><source src='data:audio/mpeg;base64," . base64_encode($html) . "'></audio>";
  echo $player;
}
if (isset($_POST['delete'])) {

  $id  = $_POST['id'];
  $ordernum = $_POST['ordernum'];
  $sql = "SELECT * FROM orderlist WHERE order_number = '$ordernum'";
  $data = $conn->query($sql) or die($conn->error);
  $row = $data->fetch_assoc();
  if ($row['order_details'] == null) {
    //header("Location: register.php?error=The username is taken try another&$user_data");
    header("Location: step1.php");
    exit();
  } else {
    $sql = "DELETE FROM orderlist WHERE id = '$id' AND order_number = '$ordernum'";
$conn->query($sql) or die($conn->error);

$sql = "DELETE FROM cook WHERE id = '$id' AND order_number = '$ordernum'";
$conn->query($sql) or die($conn->error);

    $txt    = 'order canceled.';
    $txt    = htmlspecialchars($txt);
    $txt    = rawurlencode($txt);
    $html   = file_get_contents('https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q=' . $txt . '&tl=en-US');
    $player = "<audio hidden autoplay><source src='data:audio/mpeg;base64," . base64_encode($html) . "'></audio>";
    echo $player;
  }
}
if (isset($_POST['add'])) {
  $tblnum     = $_POST['tblnum'];
  $name       = $_POST['name'];
  $qty        = $_POST['qty'];
  $price      = $_POST['price'];
  $option     = $_POST['option'];
  $product_pic =$_POST['product_pic'];
  $product_type =$_POST['product_type'];
  $totalprice = $price * $qty;

  $sql = "INSERT INTO `orderlist`( `table_number`,`order_number`, `order_details`, `order_quantity`, `total_price`,`option`, `product_pic`,`product_type`) VALUES ('$tblnum','$ordernum','$name','$qty','$totalprice', '$option','$product_pic','$product_type')";
  $conn->query($sql) or die($conn->error);
  $sql = "INSERT INTO `cook`( `table_number`,`order_number`, `order_details`, `order_quantity`, `total_price`,`option`, `product_pic`,`product_type`) VALUES ('$tblnum','$ordernum','$name','$qty','$totalprice', '$option','$product_pic','$product_type')";
  $conn->query($sql) or die($conn->error);

  $txt    = 'You add' . $name . 'with a quantity of' . $qty . 'and a total price of' . $totalprice . 'pesos';
  $txt    = htmlspecialchars($txt);
  $txt    = rawurlencode($txt);
  $html   = file_get_contents('https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q=' . $txt . '&tl=en-US');
  $player = "<audio hidden autoplay><source src='data:audio/mpeg;base64," . base64_encode($html) . "'></audio>";
  echo $player;
}
if (isset($_POST['update'])) {
  $price      = $_POST['price'];
  $name       = $_POST['name'];
  $qty        = $_POST['qty'];
  $option     = $_POST['option'];
  $product_pic =$_POST['product_pic'];
  $product_type =$_POST['product_type'];
  $totalprice = $price * $qty;

  $sql = "UPDATE orderlist SET order_details ='$name',order_quantity ='$qty',total_price ='$totalprice',option='$option',product_pic='$product_pic',product_type='$product_type' WHERE order_number = '$ordernum'";
  $conn->query($sql) or die($conn->error);
  
   $sql = "UPDATE cook SET order_details ='$name',order_quantity ='$qty',total_price ='$totalprice',option='$option',product_pic='$product_pic',product_type='$product_type' WHERE order_number = '$ordernum'";
  $conn->query($sql) or die($conn->error);

  $txt    = 'You add' . $name . 'with a quantity of' . $qty . 'and a total price of' . $totalprice;
  $txt    = htmlspecialchars($txt);
  $txt    = rawurlencode($txt);
  $html   = file_get_contents('https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q=' . $txt . '&tl=en-US');
  $player = "<audio hidden autoplay><source src='data:audio/mpeg;base64," . base64_encode($html) . "'></audio>";
  echo $player;
}
//$voice->Speak($word);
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
* {
  box-sizing: border-box;
}
.input-number {
  width: 80px;
  padding: 0 12px;
  vertical-align: top;
  text-align: center;
  outline: none;
}

.input-number,
.input-number-decrement,
.input-number-increment {
  border: 1px solid #ccc;
  height: 40px;
  user-select: none;
}

.input-number-decrement,
.input-number-increment {
  display: inline-block;
  width: 30px;
  line-height: 38px;
  background: #f1f1f1;
  color: #444;
  text-align: center;
  font-weight: bold;
  cursor: pointer;
}
.input-number-decrement:active,
.input-number-increment:active {
  background: #ddd;
}

.input-number-decrement {
  border-right: none;
  border-radius: 4px 0 0 4px;
}

.input-number-increment {
  border-left: none;
  border-radius: 0 4px 4px 0;
}
.btn-group {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-start; /* Align buttons to the start of the container */
    margin: -3px; /* Adjust margin to counteract the default margin of buttons */
  }

 /* Button Styles */
.custom-button {
  margin-right: 5px;
    display: inline-block;
    padding: 10px 20px;
    background-color: #007bff;
    color: #fff;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    transition: background-color 0.3s ease;
    max-width: calc(100% - 20px);
  }

  /* Button Hover Effect */
  .custom-button:hover {
    background-color: #0056b3;
    color: white;
  }
  .custom-button.active {
    background-color: darkblue; /* Red color */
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
                <img class="img-fluid img-square" src="admin/img/cy.png" height="90%" width="80%" class="pl-2"
                style="opacity: .8">
              <hr>
              </div>
              <!-- /.card-body -->
            </div>
          </div>


        <!-- Profile Image -->
        <section class="content">

          <!-- Default box -->
          <div class="card" style="top: -45px;">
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
                    $ordernum = $_POST['ordernum'];
                    ?>

                    <?php
                    $sql = "SELECT * FROM cook WHERE order_number = '$ordernum'";
                    $employees = $conn->query($sql) or die($conn->error);
                    $row = $employees->fetch_assoc();
                    $table_number = $row['table_number'];
                    $order_number = $row['order_number'];
                    $order_details = $row['order_details'];
                    $order_quantity =  $row['order_quantity'];
                    $option = $row['option'];
                    $total_price = $row['total_price'];
                    $id = $row['id'];
                    $sql = "SELECT * FROM orderlist WHERE order_number = '$ordernum'";
                    $employees = $conn->query($sql) or die($conn->error);
                    $row = $employees->fetch_assoc();
                    if ($row['order_details'] == null): ?>
                      <span class="text-danger">Please add order.</span>
                    <?php else: ?>
                      <h6><strong>Table Number:
                          <?php echo $row['table_number']; ?>
                        </strong></h6>
                      <h6><strong>Order Number:
                          <?php echo $row['order_number']; ?>
                        </strong></h6>
                      <h6><strong>Order Details: </strong></h6>

                      <?php do { ?>

                        <b>
                          <?php echo $row['order_details']; ?>
                        </b>
                        (
                        <?php echo $row['order_quantity'] . ' '; ?> <?php echo $row['option']; ?>)  --&#8369;
                        <?php echo $row['total_price'] . '.00 '; ?><br>
                        <form method="post">

                          <button name="delete" class="btn btn-danger btn-sm"><i class="fas fa-trash">
                            </i><small> Cancel</small></button>

                          <input type="hidden" name="tblnum" value="<?php echo $row['table_number']; ?>">
                          <input type="hidden" name="ordernum" value="<?php echo $row['order_number']; ?>">
                          <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                          
                        </form>
                      <?php } while ($row = $employees->fetch_assoc()) ?>
                    <?php endif; ?>

                    <?php
                    $sql = "SELECT * FROM orderlist WHERE order_number = '$ordernum'";
                    $employees = $conn->query($sql) or die($conn->error);
                    $row = $employees->fetch_assoc();

                    if ($row['id'] == null): ?>

                    <?php else: ?>
                      <?php do { ?>

                        <?php $total = $total + $row['total_price']; ?>

                      <?php } while ($row = $employees->fetch_assoc()) ?>
                    <?php endif; ?>
                    <br>
                    <?php echo 'Total Price is: ----- &#8369;' . $total . '.00'; ?>
                    <p class="lead mb-5"><br>

                    </p>
                  </div>
                </div>
                <div>
                  <form method="post" action="step2.php">
                    <input type="hidden" name="qty" value="<?php echo $qty; ?>">
                    <input type="hidden" name="price" value="<?php echo $price; ?>">
                    <input type="hidden" name="name" value="<?php echo $name; ?>">
                    <input type="hidden" name="ordernum" value="<?php echo $ordernum; ?>">
                    <input type="hidden" name="total" value="<?php echo $total; ?>">
                    <input type="hidden" name="option" value="<?php echo $option; ?>">
                    <button type="submit" name="process" class="btn btn-success btn-block">Check-out Order</button>
                  </form>
                </div>



              </section>
            </div>
            <!-- /.card-body -->

          </div>
          <!-- /.col -->
      </div>
      <script>
  // JavaScript to toggle active class on button click
  document.addEventListener("DOMContentLoaded", function() {
    const buttons = document.querySelectorAll(".custom-button");
    
    buttons.forEach(button => {
      button.addEventListener("click", function() {
        buttons.forEach(btn => {
          btn.classList.remove("active");
        });
        this.classList.add("active");
      });
    });
  });
</script>
      <div class="col-md-8">
        <div class="card card-primary card-outline pr-2" style="width: 150vh;">
          <div class="card-body" style="padding: 5px;">
            <div>
              <div class="btn-group w-100 mb-2" style="z-index: 10; position: fixed; background-color: white;">
                <a class="custom-button active " href="javascript:void(0)" data-filter="all"> All Meals </a>
                <?php
                $sql = "SELECT * FROM category";
                $cat = $conn->query($sql) or die($conn->error);
                $row = $cat->fetch_assoc();
                ?>
                <?php do { ?>

                  <a class="custom-button " href="javascript:void(0)" data-filter="<?php echo $row['category_name']; ?>">
                    <?php echo $row['category_name']; ?> </a>


                <?php } while ($row = $cat->fetch_assoc()) ?>

              </div>
            </div>
            <div>
              <div class="filter-container p-0 row"  style="top: 50px;">
                <?php

                $sql = "SELECT * FROM category";
                $cat = $conn->query($sql) or die($conn->error);
                $row = $cat->fetch_assoc(); ?>
                <?php do {
                  $prod = $row['category_name'];
                  $sql = "SELECT * FROM product WHERE product_type LIKE '$prod' AND status = 'enabled'";
                  $employees = $conn->query($sql) or die($conn->error);
                  $row = $employees->fetch_assoc();
                  ?>
                  <?php do { ?>

                    <form method="post" action="step1a.php">
                      <div class="filtr-item col-sm- pt-3 pl-4" data-category="<?php echo $row['product_type']; ?>" data-sort="black sample">
                    
                        <img src="<?php echo (!empty($row['product_pic']))? 'admin/img/'.$row['product_pic']:'img/admin.png'; ?>" width="225px" height="160px" alt="white sample" style="margin-top: -15px;"/><br>
                        <label style="width: 230px; height: 90px"><h4><b><?php echo $row['product_name']; ?></b></h4></label><br>
                        <label style=" margin-top: -20px"><h2><b><?php echo '&#8369;'.$row['product_price']; ?></b></h2></label>
                        <input type="hidden" name="price" value="<?php echo $row['product_price']; ?>">
                        <input type="hidden" name="name" value="<?php echo $row['product_name']; ?>">
                        <select name="option" style="margin-left: 35px;">
                            <option hidden>D</option>
                            <option>T</option>
                            <option>D</option>
                          </select>
                         
                    
                       <div class="row">
                        <div class="pl-2" style="width:190px; height: 50px;">
                          <span class="input-number-decrement" style="background-color: red; color: white;">–</span><input name="qty" class="input-number" type="text" value="1" min="1" max="50" style="width: 45px" required><span class="input-number-increment" min=" " value=" " style=" background-color: green; color: white;">+</span>
                        </div>
                        &nbsp &nbsp &nbsp
                         <div class="pl-0" style="padding-bottom: 40px;">
                          <input type="hidden" name="product_type" value="<?php echo $row['product_type']; ?>">
                          <input type="hidden" name="product_pic" value="<?php echo $row['product_pic']; ?>">
                          <input type="hidden" name="tblnum" value="<?php echo $tblnum; ?>">
                          <input type="hidden" name="ordernum" value="<?php echo $ordernum; ?>">
                          <button type="submit" name="add" class="btn btn-primary btn-sm" style="width: 50px; height: 40px; margin-left: -50px">Add</button>
                        </div>
                      </div>
                      
                    </div>
            
                    </form>
                  
                  <?php } while ($row = $employees->fetch_assoc()) ?>
                <?php } while ($row = $cat->fetch_assoc()) ?>
              </div>
            </div>

          </div>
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
<!--<script src="template/dist/js/demo.js"></script> AdminLTE for demo purposes -->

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
<script type="text/javascript">
  (function () {
  window.inputNumber = function (el) {
    var min = el.attr("min") || false;
    var max = el.attr("max") || false;

    var els = {};

    els.dec = el.prev();
    els.inc = el.next();

    el.each(function () {
      init($(this));
    });

    function init(el) {
      els.dec.on("click", decrement);
      els.inc.on("click", increment);

      function decrement() {
        var value = el[0].value;
        value--;
        if (!min || value >= min) {
          el[0].value = value;
        }
      }

      function increment() {
        var value = el[0].value;
        value++;
        if (!max || value <= max) {
          el[0].value = value++;
        }
      }
    }
  };
})();

inputNumber($(".input-number"));

</script>
<script>
  // JavaScript to toggle active class on button click and scroll to top
  document.addEventListener("DOMContentLoaded", function() {
    const buttons = document.querySelectorAll(".custom-button");

    buttons.forEach(button => {
      button.addEventListener("click", function() {
        buttons.forEach(btn => {
          btn.classList.remove("active");
        });
        this.classList.add("active");
        window.scrollTo(0, 0); // Scroll to the top of the page
      });
    });
  });
</script>
</body>

</html>