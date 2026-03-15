<?php
require 'connectdb.php';
require_once "header.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['invoice_id']) && is_numeric($_POST['invoice_id'])) {
        $invoice_id = intval($_POST['invoice_id']);

        // Mark the order as returned
        $stmt = $pdo->prepare("UPDATE tbl_invoice SET order_status = 'Returned' WHERE invoice_id = :invoice_id");
        $stmt->execute([ ':invoice_id' => $invoice_id ]);

        // Redirect back to the order list page or show a success message
        header("Location: return.php?returned=true");
        exit;
    } else {
        die("Invalid invoice ID.");
    }
}
?>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Returned Orders</h1>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Orders that have been returned</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Invoice ID</th>
                                    <th>Order Date</th>
                                    <th>Total</th>
                                    <th>Paid</th>
                                    <th>Due</th>
                                    <th>Order Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $select = $pdo->prepare("SELECT * FROM tbl_invoice WHERE order_status = 'Returned' ORDER BY invoice_id ASC");
                                $select->execute();

                                while ($row = $select->fetch(PDO::FETCH_OBJ)) {
                                    echo '
                                    <tr>
                                        <td>' . htmlspecialchars($row->invoice_id) . '</td>
                                        <td>' . htmlspecialchars($row->order_date) . '</td>
                                        <td>' . htmlspecialchars($row->total) . '</td>
                                        <td>' . htmlspecialchars($row->paid) . '</td>
                                        <td>' . htmlspecialchars($row->due) . '</td>
                                        <td>' . htmlspecialchars($row->order_status) . '</td>
                                    </tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>

  
</body>

<?php require_once "footer.php"; ?>
