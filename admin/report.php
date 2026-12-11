
<?php
include_once("../connection/conn.php");
$conn = connection();
$datefrom = isset($_GET['datefrom']) && is_string($_GET['datefrom']) ? $_GET['datefrom'] : '';
$selectedDate = DateTime::createFromFormat('!Y-m-d', $datefrom);
$dateYear = $selectedDate && $selectedDate->format('Y-m-d') === $datefrom
  ? (int) $selectedDate->format('Y')
  : null;
?>
<?php
include("header.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../template/plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../template/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../template/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../template/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../template/dist/css/adminlte.min.css">

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Report</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="admin_dashboard.php">Home</a></li>
              <li class="breadcrumb-item active">Report</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <form method="get" action="report.php">
        <div class="row">
          <div class="pl-3 pr-3">
          <input type="date" name="datefrom" value="<?php echo htmlspecialchars($datefrom, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <input type="submit" name="submit" class="btn btn-info" value="Select date">
        </div>
        
      </form>
      <div class="container-fluid">
         <?php if ($dateYear === null) { ?>
               <div class="alert alert-info mt-3" role="status">Select a date to view report data.</div>
          <?php } ?>
         <?php if (isset($_GET['success'])) { ?>  
               <div class="alert alert-success alert-dismissible fade show" role="alert">
               <?php echo $_GET['success']; ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
          <?php } ?>
          <?php if (isset($_GET['error'])) { ?>  
               <div class="alert alert-danger alert-dismissible fade show" role="alert">
               <?php echo $_GET['error']; ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
          <?php } ?>
        <div class="row">
          <div class="col-12">
            <div class="card">
             
              <!-- /.card-header -->
            
              <!-- /.card-body -->
            </div>
            <!-- /.card -->

            <div class="card">
              <!-- /.card-header -->
              <div class="card-body">
              <table id="example1" class="table table-bordered table-striped pl-1">
                  <thead>
                  <tr>
                    <th>Order Number</th>
                    <th>Order Details</th>
                    <th>Order Quantity</th>
                    <th>Total Price</th>
                    <th>Date Ordered</th>
                    <th>Status</th>
                    <th>Action</th>

                  </tr>
                  </thead>
                  <tbody>
                    <?php
                    if ($dateYear !== null) {
                      $employeesStatement = $conn->prepare(
                        'SELECT * FROM reportlist WHERE date_ordered = ? AND order_stat = 0'
                      );
                      $employeesStatement->bind_param('i', $dateYear);
                      $employeesStatement->execute();
                      $employees = $employeesStatement->get_result();
                      while ($row = $employees->fetch_assoc()) {
                    ?>
                  <tr>
                    <td><small><?php echo $row['order_number']; ?></small></td>
                    <td><small><?php echo $row['order_details']; ?></small></td>
                    <td><small><?php echo $row['order_quantity']; ?></small></td>
                    <td><small><?php echo $row['total_price']; ?></small></td>
                    <td><small><?php echo $row['date_ordered']; ?></small></td>
                    <td><small><?php echo htmlspecialchars($row['order_option'], ENT_QUOTES, 'UTF-8'); ?></small></td>
                    <td>
                      <form method="get" action="print1.php">
                        <input type="hidden" name="ordernum" value="<?php echo $row['order_number']; ?>">
                        <button type="submit" class="btn btn-warning">Print</button>
                      </form>
                    </td>
                  </tr>
                    <?php
                      }
                    }
                    ?>
                  </tbody>
                 
                
                <tr>
                  <td colspan="5">

                <!-- chart -->
                <style type="text/css">
    .simple-bar-chart{
  --line-count: 10;
  --line-color: currentcolor;
  --line-opacity: 0.25;
  --item-gap: 2%;
  --item-default-color: #060606;
  
  height: 20rem;
  display: grid;
  grid-auto-flow: column;
  gap: var(--item-gap);
  align-items: end;
  padding-inline: var(--item-gap);
  --padding-block: 1.5rem; /*space for labels*/
  padding-block: var(--padding-block);
  position: relative;
  isolation: isolate;
}

.simple-bar-chart::after{
  content: "";
  position: absolute;
  inset: var(--padding-block) 0;
  z-index: -1;
  --line-width: 0px;
  --line-spacing: calc(100% / var(--line-count));
  background-image: repeating-linear-gradient(to top, transparent 0 calc(var(--line-spacing) - var(--line-width)), var(--line-color) 0 var(--line-spacing));
  box-shadow: 0 var(--line-width) 0 var(--line-color);
  opacity: var(--line-opacity);
}
.simple-bar-chart > .item{
  height: calc(1% * var(--val));
  background-color: var(--clr, var(--item-default-color));
  position: relative;
  animation: item-height 1s ease forwards
}
@keyframes item-height { from { height: 0 } }

.simple-bar-chart > .item > * { position: absolute; text-align: center }
.simple-bar-chart > .item > .label { inset: 100% 0 auto 0 }
.simple-bar-chart > .item > .value { inset: auto 0 100% 0 }


@-webkit-keyframes bake-pie {
  from {
    transform: rotate(0deg) translate3d(0, 0, 0);
  }
}

@keyframes bake-pie {
  from {
    transform: rotate(0deg) translate3d(0, 0, 0);
  }
}
.pie-chart {
  font-family: "Open Sans", Arial;
}
.pie-chart--wrapper {
  width: 400px;
  margin: 30px auto;
  text-align: center;
}
.pie-chart__pie, .pie-chart__legend {
  display: inline-block;
  vertical-align: top;
}
.pie-chart__pie {
  position: relative;
  height: 200px;
  width: 200px;
  margin: 10px auto 35px;
}
.pie-chart__pie::before {
  content: "";
  display: block;
  position: absolute;
  z-index: 1;
  width: 100px;
  height: 100px;
  background: #EEE;
  border-radius: 50%;
  top: 50px;
  left: 50px;
}
.pie-chart__pie::after {
  content: "";
  display: block;
  width: 120px;
  height: 2px;
  background: rgba(0, 0, 0, 0.1);
  border-radius: 50%;
  box-shadow: 0 0 3px 4px rgba(0, 0, 0, 0.1);
  margin: 220px auto;
}

.slice {
  position: absolute;
  width: 200px;
  height: 200px;
  clip: rect(0px, 200px, 200px, 100px);
  -webkit-animation: bake-pie 1s;
          animation: bake-pie 1s;
}
.slice span {
  display: block;
  position: absolute;
  top: 0;
  left: 0;
  background-color: black;
  width: 200px;
  height: 200px;
  border-radius: 50%;
  clip: rect(0px, 200px, 200px, 100px);
}

.pie-chart__legend {
  display: block;
  list-style-type: none;
  padding: 0;
  margin: 0 auto;
  background: #FFF;
  padding: 0.75em 0.75em 0.05em;
  font-size: 13px;
  box-shadow: 1px 1px 0 #DDD, 2px 2px 0 #BBB;
  text-align: left;
  width: 65%;
}
.pie-chart__legend li {
  height: 1.25em;
  margin-bottom: 0.7em;
  padding-left: 0.5em;
  border-left: 1.25em solid black;
}
.pie-chart__legend em {
  font-style: normal;
}
.pie-chart__legend span {
  float: right;
}

.pie-charts {
  display: flex;
  flex-direction: row;
}
@media (max-width: 500px) {
  .pie-charts {
    flex-direction: column;
  }
}
  </style>

                <?php
                $result = null;
                $totalSales = 0;
                if ($dateYear !== null) {
                  $salesStatement = $conn->prepare(
                    'SELECT order_details, SUM(total_price) AS total_price
                     FROM reportlist WHERE date_ordered = ? AND order_stat = 0
                     GROUP BY order_details'
                  );
                  $salesStatement->bind_param('i', $dateYear);
                  $salesStatement->execute();
                  $result = $salesStatement->get_result();

                  $totalStatement = $conn->prepare(
                    'SELECT COALESCE(SUM(total_price), 0) AS total_sales
                     FROM reportlist WHERE date_ordered = ? AND order_stat = 0'
                  );
                  $totalStatement->bind_param('i', $dateYear);
                  $totalStatement->execute();
                  $totalSales = (float) $totalStatement->get_result()->fetch_assoc()['total_sales'];
                }
                ?>
            <h4>Product Sale<br><?php echo $dateYear === null ? '' : $dateYear; ?></h4>
<div class="simple-bar-chart">
  <?php
  if ($result && $totalSales > 0) {
                while ($row = $result->fetch_assoc()) {
                    $totalPrice = (float) $row["total_price"];
                    $percentage = min(100, ($totalPrice / $totalSales) * 100);
                    $orderDetails = $row["order_details"];
                    $randomColor = sprintf('#%06X', mt_rand(1, 0xFFFFFF));
      ?>

  <div class="item" style="--clr: <?php echo $randomColor; ?>; --val: <?php echo $percentage; ?>">
    <div class="label"><?php echo htmlspecialchars($orderDetails, ENT_QUOTES, 'UTF-8'); ?></div>
    <div class="value">&#8369 <?php echo $totalPrice; ?></div>
  </div>
  <?php
                }
            } elseif ($dateYear !== null) {
              echo '<p class="text-muted">No sales data for this date.</p>';
            }
            ?>
          </td>
        </tr>
          </table>

              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <b>Version</b> 6.9.0
    </div>
    <strong>Copyright &copy; 2022 <a href="">Order System</a>.</strong> All rights reserved.
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="../template/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="../template/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../template/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../template/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../template/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../template/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../template/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../template/plugins/jszip/jszip.min.js"></script>
<script src="../template/plugins/pdfmake/pdfmake.min.js"></script>
<script src="../template/plugins/pdfmake/vfs_fonts.js"></script>
<script src="../template/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../template/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../template/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="../template/dist/js/adminlte.min.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
</body>
</html>

