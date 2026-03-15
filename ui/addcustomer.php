<?php
include_once 'connectdb.php';
session_start();

if ($_SESSION['useremail'] == "" || $_SESSION['role'] == "User") {
    header('location:../index.php');
}

if ($_SESSION['role'] == "Admin") {
    include_once "header.php";
} else {
    include_once "headeruser.php";
}

error_reporting(0);

$id = $_GET['id'];

if (isset($id)) {
    $delete = $pdo->prepare("DELETE FROM tbl_customer WHERE customer_id = :id");
    $delete->bindParam(':id', $id);

    if ($delete->execute()) {
        $_SESSION['status'] = "Customer deleted successfully";
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "There was an error deleting customer";
        $_SESSION['status_code'] = "warning";
    }
}

if (isset($_POST['btnsave'])) {
    $name = $_POST['txtname'];
    $phone = $_POST['txtphone'];
    $email = $_POST['txtemail'];

    $select = $pdo->prepare("SELECT email FROM tbl_customer WHERE email = :email");
    $select->bindParam(':email', $email);
    $select->execute();

    if ($select->rowCount() > 0) {
        $_SESSION['status'] = "Email already exists";
        $_SESSION['status_code'] = "warning";
    } else {
        $insert = $pdo->prepare("INSERT INTO tbl_customer (name, phone, email) VALUES (:name, :phone, :email)");
        $insert->bindParam(':name', $name);
        $insert->bindParam(':phone', $phone);
        $insert->bindParam(':email', $email);

        if ($insert->execute()) {
            $_SESSION['status'] = "Customer created successfully";
            $_SESSION['status_code'] = "success";
        } else {
            $_SESSION['status'] = "There was an unexpected error";
            $_SESSION['status_code'] = "error";
        }
    }
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Customer Registration</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h5 class="m-0">Register New Customer</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <form action="" method="post">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" placeholder="Enter Name" name="txtname" required>
                                </div>

                                <div class="form-group">
                                    <label for="phone">Phone</label>
                                    <input type="text" class="form-control" placeholder="Enter Phone" name="txtphone" required>
                                </div>

                                <div class="form-group">
                                    <label for="email">Email address</label>
                                    <input type="email" class="form-control" placeholder="Enter email" name="txtemail" required>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary" name="btnsave">Submit</button>
                                </div>
                            </form>
                        </div>

                        <div class="col-md-8">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $select = $pdo->prepare("SELECT * FROM tbl_customer ORDER BY customer_id ASC");
                                    $select->execute();

                                    while ($row = $select->fetch(PDO::FETCH_OBJ)) {
                                        echo '
                                            <tr>
                                                <td>' . $row->name . '</td>
                                                <td>' . $row->phone . '</td>
                                                <td>' . $row->email . '</td>
                                                <td>
                                                    <a href="?id=' . $row->customer_id . '" class="btn btn-danger btn-sm">Delete</a>
                                                </td>
                                            </tr>
                                        ';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>

<?php if (isset($_SESSION['status']) && $_SESSION['status'] != ''): ?>
    <script>
        Swal.fire({
            icon: '<?php echo $_SESSION['status_code']; ?>',
            title: '<?php echo $_SESSION['status']; ?>'
        });
    </script>
    <?php unset($_SESSION['status']); ?>
<?php endif; ?>
