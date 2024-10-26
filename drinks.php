<?php
include_once("connection/conn.php");

$conn = connection();
$id =$_POST['id'];
 $sql = "DELETE FROM cook WHERE id = '$id'";
    $conn->query($sql) or die($conn->error);

  $txt=htmlspecialchars($txt);
  $txt=rawurlencode($txt);
  $html=file_get_contents('https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q='.$txt.'&tl=en-US');
  $player="<audio hidden autoplay><source src='data:audio/mpeg;base64,".base64_encode($html)."'></audio>";
  echo $player;
$letters = '';
    $numbers = '';
   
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
  <meta http-equiv="refresh" content="30">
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
              
            </div>
          </div>
           

            <!-- Profile Image -->
<section class="content">

      <!-- Default box -->
      <div class="card" style="top: -45px;">
        
        
        <!-- /.card-body -->
       
      </div>
          <!-- /.col -->
        </div>
        
        <div class="col-md-8">
        <div class="card card-primary card-outline pr-2" style="width: 210vh; margin-left: -50px;">
          <div class="card-body" style="padding: 5px;">
            <div>
              <div class="btn-group w-100 mb-2" style=" height: 10px;">
               
               <h2 style="margin-left:500px"><b>FOR DRINK STAFF ONLY</b></h2>

              </div>
            </div>
            <div style="margin-top:-20px">
                  <div class="filter-container p-0 row " style="top: 50px;">
                     <?php

                   $sql = "SELECT * FROM cook ";
                    $result = $conn->query($sql) or die($conn->error);
                    while ($row = $result->fetch_assoc()) {
                    if ($row['product_type'] == 'Drinks') {
                   
                  ?>
                  <?php
// Define an associative array to map numeric values from 1 to 18 to colors
$numericColorMap = array(
    1 => '#FF0000',  // Red
    2 => '#00FF00',  // Green
    3 => '#0000FF',  // Blue
    4 => '#810000',
    5 => '#FF6E00',
    6 => '#94FF00',
    7 => '#00FFE9',
    8 => '#0077FF',
    9 => '#AF4FFE',
    10 => '#3C257D',
    11 => '#F438D7',
    12 => '#C13300',
    13 => '#862300',
    14 => '#89282F',
    15 => '#8A1747',
    16 => '#458B32',
    17 => '#144E68',
    18 => '#FF00FF' // Magenta
);

// Define an associative array to map values c1 to c5 to colors
$charColorMap = array(
    'c1' => '#FFFF00', // Yellow
    'c2' => '#FF5733', // Coral
    'c3' => '#9EF000', // Lime
    'c4' => '#5733FF', // Indigo
    'c5' => '#FF33A8'  // Pink
);

// Assuming $row['table_number'] contains either a numeric value from 1 to 18 or a value c1, c2, c3, c4, or c5
$table_value = $row['table_number'];

// Check if the value is numeric or a character value and assign the appropriate color
if (is_numeric($table_value) && $table_value >= 1 && $table_value <= 18) {
    // It's a numeric value from 1 to 18
    $random_color = isset($numericColorMap[$table_value]) ? $numericColorMap[$table_value] : '#000000'; // Default to black if not found
} elseif (isset($charColorMap[$table_value])) {
    // It's a character value c1 to c5
    $random_color = $charColorMap[$table_value];
} else {
    // Default to black for other values
    $random_color = '#000000';
}
?>

                    
                    <form method="post">
                      <div class="filtr-item col-sm- pt-3 pl-4" data-category="" data-sort="black sample" style="  margin-left:20px; width: 300px;">

            
                    <label style=" margin-top: -20px; color: <?php echo $random_color; ?>"><h1><b><?php echo 'TABLE NO: '.$row['table_number']; ?> </b></h1></label><br>
                       <label style=" margin-top: -20px"><h4><b><?php echo 'Order: '.$row['order_number']; ?> </b></h4></label><br>
                       <label style=" margin-top: -20px"><h3><b><?php echo 'STAFF: '.$row['sname']; ?> </b></h3></label><br>
                         <label style="margin-top: -20px"><h3><b><?php echo 'QTY: '.$row['order_quantity']; ?> 

                           </b></h3></label><br>
                        <label style=" margin-top: -20px;padding-bottom: 50px;"><h3><b><?php echo $row['order_details']; ?></b></h3></label><br>
                        <label style=" margin-top: -20px"><h3><b style="<?php echo $row['option'] == '+' ? 'color:red;' : 'color:blue;'; ?>"><?php
                        if ($row['option'] == 'T') {
                          echo "TAKE-OUT";
                        } elseif ($row['option'] == 'D') {
                          echo "DINE-IN"; 
                        } ?>
</b></h3></label><br>
                        
                       
                         
                    
                      <div class="row">
                        <div class="pl-2" style="width:190px; height: 50px;">
                          
                        </div>
                       
                         <div class="pl-0">
                          <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                          <input type="hidden" name="product_pic" value="<?php echo $row['product_pic']; ?>">
                          <input type="hidden" name="tblnum" value="<?php echo $tblnum; ?>">
                          <input type="hidden" name="ordernum" value="<?php echo $ordernum; ?>">
                          <button type="submit" name="update" class="btn btn-primary btn-sm" style="width: 200px; height: 80px; margin-left: -170px; margin-top: -10px; padding-bottom: 50px; "><h1><b>Done</b></h1></button>
                          <br><br><br><br>

                        </div>

                      </div>
                      
                    </div>
            
                    </form>
                   <?php } 
                 }?>
                
                 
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