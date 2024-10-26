<?php
// deleteorder.php
include_once("../connection/conn.php");
$conn = connection();

// Check if the delete button was clicked
if (isset($_POST['delete'])) {
  // Get the order number from the hidden input
  $id = $_POST['id'];

  // Fetch all rows from the orderlist table with the same order number
  $sql = "SELECT * FROM orderlist WHERE order_number = (SELECT order_number FROM orderlist WHERE id = '$id')";
  $result = $conn->query($sql);

  // If rows exist, insert them into the reportlist table and delete them from the orderlist table
  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      $order_number = $row['order_number'];
      $table_number = $row['table_number'];
      $order_details = $row['order_details'];
      $order_quantity = $row['order_quantity'];
      $total_price = $row['total_price'];
      $date_ordered = $row['date_ordered'];
      $order_option = $row['order_option'];
      $sname = $row['sname'];
      $name = $row['name'];
      $option = $row['option'];
      $cash = $row['cash'];

      // Insert each row into the reportlist table
      $insertSql = "INSERT INTO reportlist (order_number,table_number, order_details, order_quantity, total_price, date_ordered,order_option,sname,name,option,cash) 
                    VALUES ('$order_number','$table_number', '$order_details', '$order_quantity', '$total_price', '$date_ordered','$order_option','$sname','$name','$option','$cash')";
      $conn->query($insertSql);
    }

    // Delete all rows with the same order number from the orderlist table
    $deleteSql = "DELETE FROM orderlist WHERE order_number = '$order_number'";
    $conn->query($deleteSql);

    header('Location: orders.php?success=Records deleted and inserted successfully');
  } else {
    // No matching rows found
    header('Location: orders.php?error=No matching records found');
  }
}
?>