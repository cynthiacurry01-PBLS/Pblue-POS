<?php
include_once("connection/conn.php");
$conn = connection();
 
  $txt    = htmlspecialchars($txt);
  $txt    = rawurlencode($txt);
  $html   = file_get_contents('https://translate.google.com/translate_tts?ie=UTF-8&client=gtx&q=' . $txt . '&tl=en-US');
  $player = "<audio hidden autoplay><source src='data:audio/mpeg;base64," . base64_encode($html) . "'></audio>";
  echo $player;
$cash = $_POST['cash'];
  $sql = "UPDATE orderlist SET cash='$cash' WHERE order_number = '$ordernum'";
  $sql = "UPDATE orderlist SET order_stat = 1 WHERE order_number = '$ordernum'";
  $conn->query($sql) or die ($conn->error);
  $sql = "UPDATE cook SET cash='$cash' WHERE order_number = '$ordernum'";
  $sql = "UPDATE cook SET order_stat = 1 WHERE order_number = '$ordernum'";
  $conn->query($sql) or die ($conn->error);
$table = $_GET['ordernum'];
$sql = "SELECT * FROM orderlist WHERE order_number ='$table'";
                    $employees = $conn->query($sql) or die($conn->error);
                    $row = $employees->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title></title>
  <style type="text/css">
  #invoice-POS {
  
  padding: 2mm;
  margin: 0 auto;
  width: 44mm;
  background: #fff;
}
#invoice-POS ::selection {
  background: #f31544;
  color: #fff;
}
#invoice-POS ::moz-selection {
  background: #f31544;
  color: #fff;
}
#invoice-POS h1 {
  font-size: 1.5em;
  color: #222;
}
#invoice-POS h2 {
  font-size: 0.9em;
}
#invoice-POS h3 {
  font-size: 1.2em;
  font-weight: 300;
  line-height: 2em;
}
#invoice-POS p {
  font-size: 0.7em;
  color: #666;
  line-height: 1.2em;
}
#invoice-POS #top,
#invoice-POS #mid,
#invoice-POS #bot {
  /* Targets all id with 'col-' */
  border-bottom: 1px solid #eee;
}
#invoice-POS #top {
  min-height: 100px;
}
#invoice-POS #mid {
  min-height: 80px;
}
#invoice-POS #bot {
  min-height: 50px;
}
#invoice-POS #top .logo {
  height: 60px;
  width: 60px;
  background: url() no-repeat;
  background-size: 60px 60px;
}
#invoice-POS .clientlogo {
  float: left;
  height: 60px;
  width: 60px;
  background: url(admin/img/cy.png) no-repeat;
  background-size: 60px 60px;
  border-radius: 50px;
}
#invoice-POS .info {
  display: block;
  margin-left: 0;
}
#invoice-POS .title {
  float: right;
}
#invoice-POS .title p {
  text-align: right;
}
#invoice-POS table {
  width: 100%;
  border-collapse: collapse;
}
#invoice-POS .tabletitle {
  font-size: 0.5em;
  background: #eee;
}
#invoice-POS .service {
  border-bottom: 1px solid #eee;
}
#invoice-POS .item {
  width: 24mm;
}
#invoice-POS .itemtext {
  font-size: 0.5em;
}
#invoice-POS #legalcopy {
  margin-top: 5mm;
}

@media print {
  #invoice-content {
    display: none;

  }
}
.logo img,
  .clientlogo img {
    display: block;
    width: 60px;
    height: auto;
    margin: 0 auto;
  }


.calculator {
  margin-top: -500px;
  margin-left: 600px;
  width: 320px;
  padding: 20px;
  -webkit-box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.2);
  box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.2);
  border-radius: 1px;
  background-color: black;
  height: 390px;
}

.input {
  border: 1px solid #ddd;
  border-radius: 1px;
  height: 60px;
  padding-right: 15px;
  padding-top: 10px;
  text-align: right;
  margin-right: 6px;
  font-size: 2.5rem;
  overflow-x: auto;
  transition: all .2s ease-in-out;
}

.input:hover {
  border: 1px solid #bbb;
  -webkit-box-shadow: inset 0px 1px 4px 0px rgba(0, 0, 0, 0.2);
  box-shadow: inset 0px 1px 4px 0px rgba(0, 0, 0, 0.2);
}

.buttons {}

.operators {}

.operators div {
  display: inline-block;
  border: 1px solid #bbb;
  border-radius: 1px;
  width: 50px;
  text-align: center;
  padding: 10px;
  margin: 20px 4px 10px 0;
  cursor: pointer;
  background-color: #ddd;
  transition: border-color .2s ease-in-out, background-color .2s, box-shadow .2s;
  font-size: 18px;
  font-family: sans-serif;
  font-weight: bold;
}

.operators div:hover {
  background-color: #ddd;
  -webkit-box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.2);
  box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.2);
  border-color: #aaa;
}

.operators div:active {
  font-weight: bold;
}

.leftPanel {
  display: inline-block;
}

.numbers div {
  display: inline-block;
  border: 1px solid #ddd;
  border-radius: 1px;
  width: 50px;
  text-align: center;
  padding: 10px;
  margin: 10px 4px 10px 0;
  cursor: pointer;
  background-color: #f9f9f9;
  transition: border-color .2s ease-in-out, background-color .2s, box-shadow .2s;
  font-size: 18px;
  font-family: sans-serif;
  font-weight: bold;
}

.numbers div:hover {
  background-color: #f1f1f1;
  -webkit-box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.2);
  box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.2);
  border-color: #bbb;
}

.numbers div:active {
  font-weight: bold;
}

div.equal {
  display: inline-block;
  border: 1px solid #3079ED;
  border-radius: 1px;
  width: 14%;
  text-align: center;
  padding: 105px 10px;
  margin: 10px 6px 10px 0;
  vertical-align: top;
  cursor: pointer;
  color: #FFF;
  background-color: #4d90fe;
  transition: all .2s ease-in-out;
  font-size: 18px;
  font-family: sans-serif;
  font-weight: bold;

}

div.equal:hover {
  background-color: #307CF9;
  -webkit-box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.2);
  box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.2);
  border-color: #1857BB;
}

div.equal:active {
  font-weight: bold;
}
  </style>
</head>
<body>
  <div>
  <div id="invoice-content" style="margin-right: 500px;
    width: 300px;">
  <div id="invoice-POS" style="">
    <center id="top">
      
      <div class="logo"><img src="admin/img/cy.png" alt="Company Logo" style="width:50px;"></div>
      <div class="info" style="margin-top: -20px;"> 
        <h5 style="font-family: sans-serif;">PACIFIC BLUE<br>CYNTHIA CURRY</h5>
      
      </div><!--End Info-->
    </center><!--End InvoiceTop-->
    <hr style="margin-top: -20px;">
    <div id="mid">
      <div class="info">
        
        <p style="font-family: sans-serif; font-size: 10px;"> 

            Table Number : <?php echo $row['table_number'] ;?></br>
            Staff name: <?php echo $row['sname'] ;?></br>
            Order Number   : <?php echo $row['order_number'] ;?></br>
            Date   : <?php echo $row['date_ordered'] ;?></br>
            Costumer name: <?php echo $row['name'] ;?></br>
            Delivery: <?php echo $row['deliver'] ;?></br>
            Order   : <strong><?php echo $row['order_option'] ;?></strong></br></br>
            <strong>Order Details   : </strong></br>
        </p>
      </div>
    </div><!--End Invoice Mid-->
    
    <div id="bot">

          <div id="table">
            
                <label class="item" style="background-color:#eee; font-family: sans-serif; font-size: 10px;"><h4 style=" font-family: sans-serif; "><h4 class="itemtext" style="font-size: 10px; text-align: left;">Item</h4><h4 class="itemtext" style="font-size: 10px; text-align: center; margin-top: -25px;">Qty</h4><h4 class="itemtext" style="font-size: 10px; text-align: right; margin-top: -25px;">Sub Total</h4></h4></label>
               
              
          
              <?php
              $sql = "SELECT * FROM orderlist WHERE order_number ='$table'";
                    $result = $conn->query($sql) or die($conn->error);
                    while ($row = $result->fetch_assoc()) {
                      $total += $row['total_price'];
                      $tax = $total * 0.12;
                      $totalp = $total;
                      $sale = $totalp - $tax;
                      $ordernums = $row['table_number'];
                      
              ?>
              
                <label class="tableitem"><p class="itemtext" style="font-size: 10px; font-family: sans-serif;">
                  <h4 class="itemtext" style="font-size: 10px; text-align: left; font-family: sans-serif; width: 60px"><?php echo $row['order_details'];  ?></h4>
                  <h4 class="itemtext" style="font-size: 10px; text-align: center; margin-top: -25px; font-family: sans-serif;"><?php echo $row['order_quantity'];  ?>&nbsp <?php echo $row['option'];  ?></h4><h4 class="itemtext" style="font-size: 10px; text-align: right; margin-top: -25px; font-family: sans-serif;">&#8369 <?php echo number_format($row['total_price'],2);  ?></h4></h4></label></strong>
                
            <?php } ?>
          
          <hr>
                <label class="Rate" style="background-color:#eee; font-family: sans-serif; font-size: 10px;"><h4 class="itemtext" style="font-size: 10px; text-align: left; margin-top: 5px;">Total Amount</h4><h4 class="itemtext" style="font-size: 10px; text-align: right; margin-top: -25px;">&#8369 <?php echo number_format($sale,2); ?></h4>
                </label>
                
                <label class="Rate" style="background-color:#eee; font-family: sans-serif; font-size: 10px;"><h4 class="itemtext" style="font-size: 10px; text-align: left; margin-top: -10px;">Tax (12% VAT)</h4><h4 class="itemtext" style="font-size: 10px; text-align: right; margin-top: -25px;">&#8369 <?php echo number_format($tax,2); ?></h4></label>
                
             
                
                <label class="Rate" style="background-color:#eee; font-family: sans-serif; font-size: 10px;"><h4 class="itemtext" style="font-size: 10px; text-align: left; margin-top: -10px;">Total Price</h4><h4 class="itemtext" style="font-size: 10px; text-align: right; margin-top: -25px;">&#8369 <?php echo number_format($total,2); ?></h4></label><br>

                <label class="Rate" style="background-color:#eee; font-family: sans-serif; font-size: 10px;"><h4 class="itemtext" style="font-size: 10px; text-align: left; margin-top: -10px;">&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</h4><h4 class="itemtext" style="font-size: 10px; text-align: right; margin-top: -25px;">Cash: &#8369 <?php echo number_format($cash,2); ?> </h4></label>

                <label class="Rate" style="background-color:#eee; font-family: sans-serif; font-size: 10px;"><h4 class="itemtext" style="font-size: 10px; text-align: left; margin-top: -10px;"></h4><h4 class="itemtext" style="font-size: 10px; text-align: right; margin-top: -25px;">&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp <div id="changeAmount"></div> &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp </h4></label>
                
          </div><!--End Table-->

          <div id="legalcopy">
            <hr>
            <p class="legal"><strong><center style="font-family: sans-serif;">Thank you!</center></strong>
            </p>
            <br>
            <hr>
          </div>

        </div><!--End InvoiceBot-->
  </div><!--End Invoice-->
</div>

<div class="calculator">
  <div class="input" id="input" style="color:white;"></div>
  <div class="buttons">
    <div class="operators">
      <div>+</div>
      <div>-</div>
      <div>&times;</div>
      <div>&divide;</div>
    </div>
    <div class="leftPanel">
      <div class="numbers">
        <div>7</div>
        <div>8</div>
        <div>9</div>
      </div>
      <div class="numbers">
        <div>4</div>
        <div>5</div>
        <div>6</div>
      </div>
      <div class="numbers">
        <div>1</div>
        <div>2</div>
        <div>3</div>
      </div>
      <div class="numbers">
        <div>0</div>
        <div>.</div>
        <div id="clear" style="background-color: orange;">C</div>
      </div>
    </div>
    <div class="equal" id="result">=</div>
  </div>
</div>

<script>
  "use strict";

var input = document.getElementById("input"), // input/output button
  number = document.querySelectorAll(".numbers div"), // number buttons
  operator = document.querySelectorAll(".operators div"), // operator buttons
  result = document.getElementById("result"), // equal button
  clear = document.getElementById("clear"), // clear button
  resultDisplayed = false; // flag to keep an eye on what output is displayed

// adding click handlers to number buttons
for (var i = 0; i < number.length; i++) {
  number[i].addEventListener("click", function (e) {
    // storing current input string and its last character in variables - used later
    var currentString = input.innerHTML;
    var lastChar = currentString[currentString.length - 1];

    // if result is not diplayed, just keep adding
    if (resultDisplayed === false) {
      input.innerHTML += e.target.innerHTML;
    } else if (
      (resultDisplayed === true && lastChar === "+") ||
      lastChar === "-" ||
      lastChar === "×" ||
      lastChar === "÷"
    ) {
      // if result is currently displayed and user pressed an operator
      // we need to keep on adding to the string for next operation
      resultDisplayed = false;
      input.innerHTML += e.target.innerHTML;
    } else {
      // if result is currently displayed and user pressed a number
      // we need clear the input string and add the new input to start the new opration
      resultDisplayed = false;
      input.innerHTML = "";
      input.innerHTML += e.target.innerHTML;
    }
  });
}

// adding click handlers to number buttons
for (var i = 0; i < operator.length; i++) {
  operator[i].addEventListener("click", function (e) {
    // storing current input string and its last character in variables - used later
    var currentString = input.innerHTML;
    var lastChar = currentString[currentString.length - 1];

    // if last character entered is an operator, replace it with the currently pressed one
    if (
      lastChar === "+" ||
      lastChar === "-" ||
      lastChar === "×" ||
      lastChar === "÷"
    ) {
      var newString =
        currentString.substring(0, currentString.length - 1) +
        e.target.innerHTML;
      input.innerHTML = newString;
    } else if (currentString.length == 0) {
      // if first key pressed is an opearator, don't do anything
      console.log("enter a number first");
    } else {
      // else just add the operator pressed to the input
      input.innerHTML += e.target.innerHTML;
    }
  });
}

// on click of 'equal' button

result.addEventListener("click", function () {
  // this is the string that we will be processing eg. -10+26+33-56*34/23
  var inputString = input.innerHTML;

  // forming an array of numbers. eg for above string it will be: numbers = ["10", "26", "33", "56", "34", "23"]
  var numbers = inputString.split(/\+|\-|\×|\÷/g);

  // forming an array of operators. for above string it will be: operators = ["+", "+", "-", "*", "/"]
  // first we replace all the numbers and dot with empty string and then split
  var operators = inputString.replace(/[0-9]|\./g, "").split("");

  console.log(inputString);
  console.log(operators);
  console.log(numbers);
  console.log("----------------------------");

  // now we are looping through the array and doing one operation at a time.
  // first divide, then multiply, then subtraction and then addition
  // as we move we are alterning the original numbers and operators array
  // the final element remaining in the array will be the output

  var divide = operators.indexOf("÷");
  while (divide != -1) {
    numbers.splice(divide, 2, numbers[divide] / numbers[divide + 1]);
    operators.splice(divide, 1);
    divide = operators.indexOf("÷");
  }

  var multiply = operators.indexOf("×");
  while (multiply != -1) {
    numbers.splice(multiply, 2, numbers[multiply] * numbers[multiply + 1]);
    operators.splice(multiply, 1);
    multiply = operators.indexOf("×");
  }

  var subtract = operators.indexOf("-");
  while (subtract != -1) {
    numbers.splice(subtract, 2, numbers[subtract] - numbers[subtract + 1]);
    operators.splice(subtract, 1);
    subtract = operators.indexOf("-");
  }

  var add = operators.indexOf("+");
  while (add != -1) {
    // using parseFloat is necessary, otherwise it will result in string concatenation :)
    numbers.splice(
      add,
      2,
      parseFloat(numbers[add]) + parseFloat(numbers[add + 1])
    );
    operators.splice(add, 1);
    add = operators.indexOf("+");
  }

  input.innerHTML = numbers[0]; // displaying the output
  var finalResult = numbers[0];
   changeAmount.innerHTML = "Change: &#8369 " + finalResult.toFixed(2);
  resultDisplayed = true; // turning flag if result is displayed
});

// clearing the input on press of clear
clear.addEventListener("click", function () {
  input.innerHTML = "";
});


</script>
<?php $sql = "SELECT * FROM orderlist WHERE order_number ='$table'";
                    $result = $conn->query($sql) or die($conn->error);
                    $row = $result->fetch_assoc() ?>

  <form action="" method="post"><table style=" position: relative;margin-left: 280px; margin-top: -400px">
  <tr>
    <td><strong style="font-size: 20px">Cash amount: </strong></td>
  <td><input type="hidden" name="ordernum" value="<?php echo $ordernum; ?>">
    <input type="text" name="cash" style="width:100px; height: 30px;"></td>
    <td><input type="submit" value="Add" style="width:50px; height: 30px; font-size: 20px; font-weight: bold; background-color: orange; "></td>

</tr>
</table>
</form>
    <button type="button" id="printButton" style=" width: 170px;height: 50px; background-color: yellow; font-size: 20px; margin-left: 330px; margin-bottom: 20px; "><strong>Print</strong></button>
    <br>
    
    <form method="post" action="forder.php" >
                        <input type="hidden" name="rev" value="<?php echo $row['table_number']; ?>">
                        
                        <button type="submit" name="revert"  style=" width: 170px;height: 50px;  background-color: skyblue; font-size: 20px; margin-left: 330px;"><strong>Finish Order</strong></button>
                        
                      </form>
  </div>
  
  <script>
    document.getElementById("printButton").addEventListener("click", function() {
      var printWindow = window.open('', '_blank');
      var invoiceContent = document.getElementById("invoice-content").innerHTML;
      printWindow.document.write('<html><head><title>Print Invoice</title></head><body>' + invoiceContent + '</body></html>');
      printWindow.document.close();
      printWindow.print();
    });
  </script>

  </div>
</div>
</body>
</html>