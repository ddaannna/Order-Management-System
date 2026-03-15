<?php
include_once 'connectdb.php';
include_once "header.php";

// Initialize date filters if set, default to today’s date range
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : date('Y-m-d');
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : date('Y-m-d');

// Query for sales report based on date range and filter for returned orders
$query = $pdo->prepare("SELECT 
    tbl_invoice.invoice_id, tbl_invoice.order_date, tbl_invoice.total, tbl_invoice.paid, tbl_invoice.due, tbl_customer.name AS customer_name, tbl_invoice.order_status
    FROM tbl_invoice
    LEFT JOIN tbl_customer ON tbl_invoice.customer_id = tbl_customer.customer_id
    WHERE tbl_invoice.order_date BETWEEN :start_date AND :end_date
    AND tbl_invoice.order_status = 'Returned'  -- Filter for returned orders
    ORDER BY tbl_invoice.order_date DESC");

$query->bindParam(':start_date', $start_date);
$query->bindParam(':end_date', $end_date);
$query->execute();
$invoices = $query->fetchAll();
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Sales Report - Returned Orders</h1>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <!-- Date Filter Form -->
        <form method="post" action="salesreport.php">
            <label>Start Date:</label>
            <input type="date" name="start_date" value="<?php echo $start_date; ?>" required>
            <label>End Date:</label>
            <input type="date" name="end_date" value="<?php echo $end_date; ?>" required>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>

        <!-- Sales Report Table -->
        <table class="table table-bordered mt-4">
            <thead>
                <tr>
                    <th>Invoice ID</th>
                    <th>Order Date</th>
                    <th>Customer</th>
                    <th>Total Amount</th>
                    <th>Paid</th>
                    <th>Due</th>
                    <th>Status</th> <!-- Added a column for status -->
                </tr>
            </thead>
            <tbody>
                <?php foreach ($invoices as $invoice): ?>
                    <tr>
                        <td><?php echo $invoice['invoice_id']; ?></td>
                        <td><?php echo $invoice['order_date']; ?></td>
                        <td><?php echo $invoice['customer_name']; ?></td>
                        <td><?php echo number_format($invoice['total'], 2); ?></td>
                        <td><?php echo number_format($invoice['paid'], 2); ?></td>
                        <td><?php echo number_format($invoice['due'], 2); ?></td>
                        <td><?php echo $invoice['order_status']; ?></td> <!-- Display the status -->
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php include_once "footer.php"; ?>
