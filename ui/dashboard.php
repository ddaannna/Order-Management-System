<?php
include_once 'connectdb.php';
session_start();

if ($_SESSION['useremail'] == "") {
    header('location:../index.php');
}

include_once "header.php";

$sales_query = $pdo->prepare("SELECT SUM(total) as total_sales FROM tbl_invoice");
$sales_query->execute();
$sales_result = $sales_query->fetch(PDO::FETCH_ASSOC);
$total_sales = $sales_result['total_sales'] ?? 0;

// Calculate Orders Count
$orders_query = $pdo->prepare("SELECT COUNT(*) as total_orders FROM tbl_invoice");
$orders_query->execute();
$orders_result = $orders_query->fetch(PDO::FETCH_ASSOC);
$total_orders = $orders_result['total_orders'] ?? 0;

// Calculate Stock Count
$stock_query = $pdo->prepare("SELECT SUM(stock) as total_stock FROM tbl_product");
$stock_query->execute();
$stock_result = $stock_query->fetch(PDO::FETCH_ASSOC);
$total_stock = $stock_result['total_stock'] ?? 0;

// Query to get the count of customers
$customerCountQuery = $pdo->prepare("SELECT COUNT(*) AS total_customers FROM tbl_customer");
$customerCountQuery->execute();
$customerCount = $customerCountQuery->fetch(PDO::FETCH_ASSOC)['total_customers'];


// Initialize date filters
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : date('Y-m-01'); // Start of the month
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : date('Y-m-d'); // Today's date

// Query for sales report based on date range
// Query to fetch sales report with adjusted total revenue, cost, and profit based on returned orders
// Query to fetch sales report with adjusted total revenue, cost, and profit based on returned orders
$query_sales_report = $pdo->prepare("
    SELECT 
        tbl_invoice.invoice_id, 
        tbl_invoice.order_date, 
        tbl_invoice.total AS subtotal, 
        tbl_invoice.paid, 
        tbl_invoice.due, 
        tbl_invoice.order_status, 
        tbl_product.purchaseprice,
        tbl_customer.name AS customer_name
    FROM tbl_invoice
    LEFT JOIN tbl_customer ON tbl_invoice.customer_id = tbl_customer.customer_id
    LEFT JOIN tbl_product ON tbl_invoice.invoice_id = tbl_product.pid
    WHERE tbl_invoice.order_date BETWEEN :start_date AND :end_date
    ORDER BY tbl_invoice.order_date DESC
");
$query_sales_report->bindParam(':start_date', $start_date);
$query_sales_report->bindParam(':end_date', $end_date);
$query_sales_report->execute();
$sales_data = $query_sales_report->fetchAll(PDO::FETCH_ASSOC);

// Initialize total revenue, cost, and profit
$total_revenue = 0;
$total_cost = 0;
$total_profit = 0;

// Loop through the results to calculate total revenue, cost, and profit
foreach ($sales_data as $invoice) {
    $subtotal = $invoice['subtotal'];
    $purchase_price = $invoice['purchaseprice']; // Get the cost from the product table
    $order_status = $invoice['order_status'];

    // Calculate profit for this invoice
    $invoice_profit = $subtotal - $purchase_price;
    
    // Add the revenue and cost to the totals
    $total_revenue += $subtotal;
    $total_cost += $purchase_price;
    $total_profit += $invoice_profit;

    // If the order is returned, subtract the subtotal from revenue and profit
    if ($order_status == 'Returned') {
        $total_revenue -= $subtotal; // Deduct the revenue for returned orders
        $total_profit -= $invoice_profit; // Deduct the profit for returned orders
    }
}

// Now $total_revenue, $total_cost, and $total_profit will reflect the impact of returned orders






$invoiceSelect = $pdo->prepare("
    SELECT 
        invoice_id, 
        order_date, 
        total, 
        paid, 
        due, 
        payment_type, 
        order_status
    FROM tbl_invoice
    ORDER BY invoice_id DESC 
    LIMIT 5
");
$invoiceSelect->execute();
$latest_invoices = $invoiceSelect->fetchAll(PDO::FETCH_ASSOC);

// Step 2: Fetch the latest products
$productSelect = $pdo->prepare("
    SELECT pid, product AS item_name
    FROM tbl_product
    ORDER BY pid DESC
    LIMIT 5
");
$productSelect->execute();
$products = $productSelect->fetchAll(PDO::FETCH_ASSOC);

// Step 3: Combine invoices and products (assuming you want to display both)
foreach ($latest_invoices as $index => $invoice) {
    $latest_invoices[$index]['item_name'] = $products[$index % count($products)]['item_name'];
}
?>





<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">LLJ APPARELL SYSTEMS</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Customers</span>
                <span class="info-box-number">
                <?php echo $customerCount; ?>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->

              <div class="col-12 col-sm-6 col-md-3">
              <div class="info-box mb-3">
        <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-dollar-sign"></i></span>
        <div class="info-box-content">
            <span class="info-box-text">Sales</span>
            <span class="info-box-number"><?= number_format($total_sales, 2) ?></span>
        </div>
    </div>
</div>

<!-- Orders Info Box -->
<div class="col-12 col-sm-6 col-md-3">
    <div class="info-box mb-3">
        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>
        <div class="info-box-content">
            <span class="info-box-text">Orders</span>
            <span class="info-box-number"><?= $total_orders ?></span>
        </div>
    </div>
</div>

<!-- Stock Info Box -->
<div class="col-12 col-sm-6 col-md-3">
    <div class="info-box mb-3">
        <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-box"></i></span>
        <div class="info-box-content">
            <span class="info-box-text">Stocks</span>
            <span class="info-box-number"><?= $total_stock ?></span>
        </div>
    </div>

              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->

        <div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Monthly Recap Report</h5>
                <!-- Controls omitted for brevity -->
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <p class="text-center">
                            <strong>Sales: <?php echo date('d M, Y', strtotime($start_date)) . " - " . date('d M, Y', strtotime($end_date)); ?></strong>
                        </p>
                        <div class="chart">
                            <canvas id="salesChart" height="180" width="180" style="height: 180px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-sm-4 col-6">
                        <div class="description-block border-right">
                            <span class="description-percentage text-success"><i class="fas fa-caret-up"></i> 17%</span>
                            <h5 class="description-header">₱<?php echo number_format($total_revenue, 2); ?></h5>
                            <span class="description-text">TOTAL REVENUE</span>
                        </div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <div class="description-block border-right">
                            <span class="description-percentage text-warning"><i class="fas fa-caret-left"></i> 0%</span>
                            <h5 class="description-header">₱<?php echo number_format($total_cost, 2); ?></h5>
                            <span class="description-text">TOTAL COST</span>
                        </div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <div class="description-block border-right">
                            <span class="description-percentage text-success"><i class="fas fa-caret-up"></i> 20%</span>
                            <h5 class="description-header">₱<?php echo number_format($total_profit, 2); ?></h5>
                            <span class="description-text">TOTAL PROFIT</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header border-transparent">
                <h3 class="card-title">Latest Orders</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table m-0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Item</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($latest_invoices as $order): ?>
                                <tr>
                                    <td><a href="pages/examples/invoice.html"><?= htmlspecialchars($order['invoice_id']); ?></a></td>
                                    <td><?= htmlspecialchars($order['item_name'] ?? 'N/A'); ?></td>
                                    <td>
                                        <?php
                                        // Display status with badges
                                        $status = $order['order_status'];
                                        $badgeClass = match($status) {
                                            'In Progress' => 'badge-info',
                                            'Not Yet Started' => 'badge-secondary',
                                            'Finished' => 'badge-success',
                                            'Returned' => 'badge-danger',
                                            default => 'badge-danger'
                                        };
                                        ?>
                                        <span class="badge <?= $badgeClass; ?>"><?= htmlspecialchars($status); ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
            <!-- PRODUCT LIST -->
             
            <div class="card">
    <div class="card-header">
        <h3 class="card-title">Recently Added Products</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        <ul class="products-list product-list-in-card pl-2 pr-2">
            <?php
            // Backend code to fetch recently added products
            $select = $pdo->prepare("SELECT * FROM tbl_product ORDER BY pid DESC LIMIT 4");
            $select->execute();

            while ($row = $select->fetch(PDO::FETCH_OBJ)) {
                echo '
                <li class="item">
                    <div class="product-img">
                        <img src="productimg/' . ($row->image ?: 'default-150x150.png') . '" alt="Product Image" class="img-size-50">
                    </div>
                    <div class="product-info">
                        <a href="javascript:void(0)" class="product-title">' . htmlspecialchars($row->product) . '
                            <span class="badge badge-warning float-right">$' . number_format($row->saleprice, 2) . '</span>
                        </a>
                        <span class="product-description">' . htmlspecialchars($row->description) . '</span>
                    </div>
                </li>';
            }
            ?>
        </ul>
    </div>
    <div class="card-footer text-center">
        <a href="productlist.php" class="uppercase">View All Products</a>
    </div>
</div>

        </div>
        <!-- /.row -->
      </div><!--/. container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark-yellow">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var ctx = document.getElementById('salesChart').getContext('2d');
    var salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'], // Update with dynamic months if necessary
            datasets: [{
                label: 'Sales',
                backgroundColor: 'rgba(60,141,188,0.9)',
                borderColor: 'rgba(60,141,188,0.8)',
                pointRadius: false,
                pointColor: '#3b8bba',
                pointStrokeColor: 'rgba(60,141,188,1)',
                pointHighlightFill: '#fff',
                pointHighlightStroke: 'rgba(60,141,188,1)',
                data: [1200, 1500, 1700, 1600, 1800, 2200, 2100, 2400, 2600, 2700, 3000, 3100] // Replace with actual sales data
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            scales: {
                x: { display: true },
                y: { display: true }
            }
        }
    });
</script>
