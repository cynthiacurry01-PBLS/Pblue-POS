<?php 
include_once("connection/conn.php");
$conn = connection();
if(isset($_POST['revert'])){
  $id = $_POST['rev'];
  $sql = "UPDATE tablenums SET status = 'available' WHERE table_number = '$id'";
  $conn->query($sql) or die ($conn->error);

  header('Location: index.php?success=Record updated successfully');

}
?>