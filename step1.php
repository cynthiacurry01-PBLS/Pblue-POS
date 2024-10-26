<?php
include_once("connection/conn.php");

$conn = connection();
$tblnum = $_GET['tblnum'];
 $sql = "UPDATE tablenums SET status ='taken' WHERE table_number = '$tblnum'";
  $conn->query($sql) or die ($conn->error);
  if ($tblnum <= 100) {
    $txt='Table number'.$tblnum.' selected, Please choose your order.';
  } elseif (1 <= $tblnum) {
    $txt='Counter number'.$tblnum.' selected, Please choose your order.';
  }
  $txt=htmlspecialchars($txt);
  $txt=rawurlencode($txt);
  $html=file_get_contents('https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q='.$txt.'&tl=en-US');
  $player="<audio hidden autoplay><source src='data:audio/mpeg;base64,".base64_encode($html)."'></audio>";
  echo $player;
$letters = '';
    $numbers = '';
    foreach (range('A', 'Z') as $char) {
        $letters .= $char;
    }
    for($i = 0; $i < 5; $i++){
      $numbers .= $i;
    }
    $ordernum = substr(str_shuffle($letters), 0, 3).substr(str_shuffle($numbers), 0, 3);
    $sql = "INSERT INTO `orderlist`( `table_number`,`order_number`) VALUES ('$tblnum','$ordernum')";
  $conn->query($sql) or die ($conn->error);
  $sql = "INSERT INTO `cook`( `table_number`,`order_number`) VALUES ('$tblnum','$ordernum')";
  $conn->query($sql) or die ($conn->error);
//$voice->Speak($word);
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
  
  <title></title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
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
<section class="content" style="width: 100%">

      <!-- Default box -->
  
          <div class="container-fluid pt-5 pl-5">
        <div class="row" style="margin-top: -50px; margin-left: -50px; " >
          <div class="col-md-3">

            <!-- Profile Image -->
            <div class="card card-primary card-outline">
              <div class="card-header text-center">
                <h3><b style="font-family: sans-serif;">Pacific Blue</b></h3>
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
     
          <div class="col-12 text-center d-flex align-items-left justify-content-left">
            <div class="">
               <h5><strong>Table Number: <?php echo $tblnum; ?></strong></h5>
              <h5><strong>Order Number: <?php echo $ordernum; ?></strong></h5>
              <p class="lead mb-5"><br>
               
              </p>
            </div>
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
                <a class="custom-button active " href="javascript:void(0)" data-filter="all"> All</a>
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
                  <div class="filter-container p-0 row " style="top: 50px;">
                     <?php

                    $sql = "SELECT * FROM category";
                    $cat = $conn->query($sql) or die($conn->error);
                    $row = $cat->fetch_assoc(); 
                     if($row['id'] == null): ?>
                                      
                  <?php else: ?>
                    <?php do{ 
                    // $prod = $row['category_name'];
                    // $sql = "SELECT * FROM product WHERE product_type LIKE '$prod'";
                    $prod = $row['category_name'];
                    $sql = "SELECT * FROM product WHERE product_type LIKE '$prod' AND status = 'enabled'";
                    $employees = $conn->query($sql) or die($conn->error);
                    $row = $employees->fetch_assoc();
                   if($row['id'] == null): ?>
                                      
                  <?php else: ?>
                  <?php do{ ?>

                    
                    <form method="post" action="step1a.php">
                      <div class="filtr-item col-sm- pt-3 pl-4" data-category="<?php echo $row['product_type']; ?>" data-sort="black sample">
                    
                        <label><img src="<?php echo (!empty($row['product_pic']))? 'admin/img/'.$row['product_pic']:'img/admin.png'; ?>" width="225px" height="160px" alt="white sample"/ style="margin-top: -15px;"></label><br>
                        <label style="width: 230px; height: 90px"><h4 ><b><?php echo $row['product_name']; ?></b></h4></label><br>
                        <label style=" margin-top: -20px"><h2><b><?php echo '&#8369;'.$row['product_price']; ?>  
                          
                        </b></h2>
                      <select name="option">
                            <option hidden>D</option>
                            <option>D</option>
                            <option>T</option>
                          </select></label>
                          <input type="hidden" name="product_type" value="<?php echo $row['product_type']; ?>">
                          <input type="hidden" name="product_pic" value="<?php echo $row['product_pic']; ?>">
                        <input type="hidden" name="price" value="<?php echo $row['product_price']; ?>">
                        <input type="hidden" name="name" value="<?php echo $row['product_name']; ?>">
                         
                    
                      <div class="row">
                        <div class="pl-2" style="width:190px; height: 50px;">
                          <span class="input-number-decrement" style="background-color: red; color: white;">–</span><input name="qty" class="input-number" type="text" value="1" min="1" max="50" style="width: 45px" required><span class="input-number-increment" min=" " value=" " style=" background-color: green; color: white;">+</span>
                        </div>
                        &nbsp &nbsp &nbsp
                         <div class="pl-0" style="padding-bottom: 40px;">
                          <input type="hidden" name="tblnum" value="<?php echo $tblnum; ?>">
                          <input type="hidden" name="ordernum" value="<?php echo $ordernum; ?>">
                          <button type="submit" name="update" class="btn btn-primary btn-sm" style="width: 50px; height: 40px; margin-left: -50px">Add</button>

                        </div>

                      </div>
                      
                    </div>
            
                    </form>
                   <?php }while($row = $employees->fetch_assoc()) ?><?php endif; ?>
                 <?php }while($row = $cat->fetch_assoc()) ?><?php endif; ?>
                 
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
<!-- AdminLTE for demo purposes -->
<!--script src="template/dist/js/demo.js"></script-->
<!-- Page specific script -->
<script>
  $(function () {
    $(document).on('click', '[data-toggle="lightbox"]', function(event) {
      event.preventDefault();
      $(this).ekkoLightbox({
        alwaysShowClose: true
      });
    });

    $('.filter-container').filterizr({gutterPixels: 3});
    $('.btn[data-filter]').on('click', function() {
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
