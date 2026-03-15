<?php
include_once 'connectdb.php';
session_start();

include_once "header.php";
?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Order List</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <!--- <li class="breadcrumb-item"><a href="#">Home</a></li> -->
              <!--- <li class="breadcrumb-item active">Starter Page</li> -->
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            
            <div class="card card-primary card-outline">
              <div class="card-header">
                <h5 class="m-0">Order List</h5>
              </div>
              <div class="card-body">


              <table class="table table-striped table-hover" id="table_orderlist">

<thead>
<tr>
    <td>Invoice ID</td>
    <td>Order Date</td>
    <td>Total</td>
    <td>Paid</td>
    <td>Due</td>
    <td>Payment Type</td>
    <td>Order Status</td> <!-- New column added -->
    <td>Action Icons</td>
</tr>

</thead>

<tbody>
<?php
$select = $pdo->prepare("SELECT * FROM tbl_invoice ORDER BY invoice_id ASC");
$select->execute();

while ($row = $select->fetch(PDO::FETCH_OBJ)) {
    echo '
        <tr>
            <td>' . htmlspecialchars($row->invoice_id) . '</td>
            <td>' . htmlspecialchars($row->order_date) . '</td>
            <td>' . htmlspecialchars($row->total) . '</td>
            <td>' . htmlspecialchars($row->paid) . '</td>
            <td>' . htmlspecialchars($row->due) . '</td>';

    // Payment type badges
    if ($row->payment_type == "Cash") {
        echo '<td><span class="badge badge-success">' . htmlspecialchars($row->payment_type) . '</span></td>';
    } elseif ($row->payment_type == "Card") {
        echo '<td><span class="badge badge-warning">' . htmlspecialchars($row->payment_type) . '</span></td>';
    } else {
        echo '<td><span class="badge badge-danger">' . htmlspecialchars($row->payment_type) . '</span></td>';
    }

    // Order status
    $orderStatus = $row->order_status ?: 'Unknown';
    echo '<td><span class="badge badge-info">' . htmlspecialchars($orderStatus) . '</span></td>';

    // Action buttons and update status form
    echo '
        <td>
            <!-- Edit and Print Buttons -->
            <a href="editorderpos.php?id=' . htmlspecialchars($row->invoice_id) . '" class="btn btn-info" role="button">
                <span class="fa fa-edit" style="color:#ffffff" data-toggle="tooltip" title="Edit Order"></span>
            </a>
            <a href="printbill.php?id=' . htmlspecialchars($row->invoice_id) . '" class="btn btn-warning" role="button">
                <span class="fa fa-print" style="color:#ffffff" data-toggle="tooltip" title="Print Bill"></span>
            </a>

            <!-- Update Status Form -->
            <form action="update_status.php" method="post" class="mt-1">
                <select 
                    name="order_status" 
                    class="form-control mb-1" 
                    required 
                    onchange="toggleReturnDetails(this, ' . htmlspecialchars($row->invoice_id) . ')" 
                    ' . ($row->order_status == "Returned" ? "disabled" : "") . '>
                    <option value="" disabled ' . (!$row->order_status ? "selected" : "") . '>Update Status</option>
                    <option value="Not Yet Started" ' . ($row->order_status == "Not Yet Started" ? "selected" : "") . '>Not Yet Started</option>';

                    // In Progress: Can go to Finished, not back to Not Yet Started
                    if ($row->order_status != "In Progress") {
                        echo '<option value="In Progress" ' . ($row->order_status == "In Progress" ? "selected" : "") . '>In Progress</option>';
                    }

                    // Finished: Can return to In Progress (with reason)
                    echo '<option value="Finished" ' . ($row->order_status == "Finished" ? "selected" : "") . '>Finished</option>';

                echo '</select>';

                echo '<input type="hidden" name="invoice_id" value="' . htmlspecialchars($row->invoice_id) . '">
                <button 
                    type="submit" 
                    class="btn btn-success btn-sm mt-1" 
                    ' . ($row->order_status == "Returned" ? "disabled" : "") . '>
                    Submit
                </button>
            </form>';

            // Return Button (transfers to return.php)
            if ($row->order_status != "Returned") {
                echo '
                <form action="return.php" method="post" class="mt-1">
                    <input type="hidden" name="invoice_id" value="' . htmlspecialchars($row->invoice_id) . '">
                    <button type="submit" class="btn btn-danger btn-sm mt-1">Mark as Returned</button>
                </form>';
            }
            echo '</td>
        </tr>';
}
?>
</tbody>

</table>
              </div>
            </div>
            
          </div>
          <!-- /.col-md-6 -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

<?php
include_once "footer.php";
?>
<script>

function toggleReturnDetails(status, invoice_id) {
    const returnDetails = document.getElementById('returnDetails-' + invoice_id);
    if (status.value === 'Returned') {
        returnDetails.style.display = 'block';
    } else {
        returnDetails.style.display = 'none';
    }
}

document.querySelectorAll('select[name="order_status"]').forEach(function(selectElement) {
    selectElement.addEventListener('change', function(event) {
        const status = event.target.value;
        const invoice_id = event.target.getAttribute('data-invoice-id');
        
        // Disable going back to "Not Yet Started" if in "In Progress"
        if (status === 'In Progress') {
            document.querySelector(`select[name="order_status"][data-invoice-id="${invoice_id}"] option[value="Not Yet Started"]`).disabled = true;
        }

        // Enable going back to "In Progress" from "Finished" (if applicable)
        if (status === 'Finished') {
            const reasonField = document.querySelector(`#reason-${invoice_id}`);
            reasonField.required = true;
        }

        // Handle "Returned" status logic
        if (status === 'Returned') {
            // Handle stock and income logic (if necessary)
        }
    });
});

$(document).ready(function () {
    // Initialize DataTable only once
    if (!$.fn.dataTable.isDataTable('#table_orderlist')) {
        $('#table_orderlist').DataTable({
            "order": [[0, "desc"]]
        });
    }

    // Delete action functionality
    $('.btndelete').click(function () {
        var tdh = $(this);
        var id = $(this).attr("id");
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'orderdelete.php',
                    type: 'post',
                    data: { pidd: id },
                    success: function (data) {
                        tdh.parents('tr').hide();
                    }
                });
                Swal.fire({
                    title: "Deleted!",
                    text: "Your Product has been deleted.",
                    icon: "success"
                });
            }
        });
    });
});
</script>
