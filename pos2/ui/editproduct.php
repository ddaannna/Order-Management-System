<?php
include_once 'connectdb.php';
session_start();

include_once "header.php";



$id= $_GET['id'];
               $select=$pdo->prepare("SELECT * FROM tbl_product WHERE pid=$id");
               $select->execute();

$row =$select->fetch (PDO::FETCH_ASSOC);

$id_db = $row['pid'];

$barcode_db = $row['barcode'];
$product_db = $row['product'];
$category_db = $row['category'];
$description_db = $row['description'];
$stock_db = $row['stock'];
$purchaseprice_db = $row['purchaseprice'];
$saleprice_db = $row['saleprice'];
$image_db = $row['image'];


if(isset($_POST['btneditproduct'])){
    $product_txt = $_POST['txtproductname'];
    $category_txt = $_POST['txtselect_option'];
    $description_txt = $_POST['txtdescription'];
    $stock_txt = $_POST['txtstock'];
    $purchaseprice_txt = $_POST['txtpurchaseprice'];
    $saleprice_txt = $_POST['txtsellprice'];

    $f_name = $_FILES['myfile']['name'];

    

if (!empty($f_name)) {

    $f_tmp = $_FILES['myfile']['tmp_name'];
    $f_size = $_FILES['myfile']['size'];
    $f_extension = strtolower(pathinfo($f_name, PATHINFO_EXTENSION));
    $f_newfile = uniqid().'.'.$f_extension;
    $store = "productimg/".$f_newfile;

    if ($f_extension == 'jpg' || $f_extension == 'jpeg' || $f_extension == 'png' || $f_extension == 'gif') {
        if ($f_size >= 3000000) {
            $_SESSION['status'] = "Max file size should be 3MB";
            $_SESSION['status_code'] = "warning";
        } else {
            if (move_uploaded_file($f_tmp, $store)) {
                $update = $pdo->prepare("UPDATE tbl_product SET product=:product, category=:category, description=:description, stock=:stock, purchaseprice=:pprice, saleprice=:sprice, image=:image WHERE pid=:id");
                $update->bindParam(':product', $product_txt);
                $update->bindParam(':category', $category_txt);
                $update->bindParam(':description', $description_txt); 
                $update->bindParam(':stock', $stock_txt);
                $update->bindParam(':pprice', $purchaseprice_txt);
                $update->bindParam(':sprice', $saleprice_txt);
                $update->bindParam(':image', $f_newfile);
                $update->bindParam(':id', $id_db);

                if ($update->execute()) {
                    $_SESSION['status'] = "Product updated successfully with new image";
                    $_SESSION['status_code'] = "success";
                } else {
                    $_SESSION['status'] = "There was an error updating the product";
                    $_SESSION['status_code'] = "error";
                }
            }
        }
    } else {
        $_SESSION['status'] = "Invalid file format. Only JPG, JPEG, PNG, and GIF are allowed";
        $_SESSION['status_code'] = "warning";
    }
} else {
    
    $update = $pdo->prepare("UPDATE tbl_product SET product=:product, category=:category, description=:description, stock=:stock, purchaseprice=:pprice, saleprice=:sprice WHERE pid=:id");
    $update->bindParam(':product', $product_txt);
    $update->bindParam(':category', $category_txt);
    $update->bindParam(':description', $description_txt); 
    $update->bindParam(':stock', $stock_txt);
    $update->bindParam(':pprice', $purchaseprice_txt);
    $update->bindParam(':sprice', $saleprice_txt);
    $update->bindParam(':id', $id_db);

    if ($update->execute()) {
        $_SESSION['status'] = "Product updated successfully";
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "There was an error updating the product";
        $_SESSION['status_code'] = "error";
    }
}
}




$id= $_GET['id'];
               $select=$pdo->prepare("SELECT * FROM tbl_product WHERE pid=$id");
               $select->execute();

$row =$select->fetch (PDO::FETCH_ASSOC);

$id_db = $row['pid'];

$barcode_db = $row['barcode'];
$product_db = $row['product'];
$category_db = $row['category'];
$description_db = $row['description'];
$stock_db = $row['stock'];
$purchaseprice_db = $row['purchaseprice'];
$saleprice_db = $row['saleprice'];
$image_db = $row['image'];




?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Edit Product</h1>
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
            
            <div class="card card-success card-outline">
              <div class="card-header">
                <h5 class="m-0">Edit Product</h5>
              </div>
              <form action="" method="post"  name ="formeditproduct"enctype="multipart/form-data">
              <div class="card-body">
             <div class="row">
            <div class ="col-md-6">
            <div class="form-group">
                    <label>Barcode</label>
                    <input type="text" class="form-control" value ="<?php echo $barcode_db;?>" placeholder="Enter Barcode" name="txtbarcode" autocomplete="off" disabled>
                  </div>

            <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" class="form-control" value ="<?php echo $product_db;?>" placeholder="Enter Product Name" name="txtproductname" required>
                  </div>
            <div class="form-group">
                        <label>Category</label>
                        <select class="form-control" name="txtselect_option" required>
                          <option value="" disabled selected>Select Category</option>
                        <?php
                        $select = $pdo -> prepare("select*from tbl_category order by catid desc");
                        $select -> execute();

                        while($row = $select-> fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                        
                        
        
                          ?>
                       <option <?php if($row['category']==$category_db ){ ?> 
                        selected="selected"
                       
                       <?php }?>> <?php
                        
                                echo $row['category'];?> </option>
                        <?php

                        }

                        ?>
                       
                        </select>
                  </div>
            <div class="form-group">
                    <label>Prodcut Description</label>
                    <textarea class="form-control" placeholder="Enter Description" name="txtdescription" rows="4" required> <?php echo $description_db; ?></textarea>
                  </div>

            </div>
        
            <div class="col-md-6">

            <div class="form-group">
                    <label>Stock Quantity</label>
                    <input type="number" min ="1" step ="any" class="form-control" value ="<?php echo $stock_db;?>" placeholder="Enter Stock" name="txtstock" required>
                  </div>
            <div class="form-group">
                    <label>Purchase Price</label>
                    <input type="number" min ="1" step ="any" class="form-control" value ="<?php echo $purchaseprice_db;?>"placeholder="Enter Purchase Price" name="txtpurchaseprice" required>
                  </div>
            <div class="form-group">
                    <label>Sell Price</label>
                    <input type="number" min ="1" step ="any" class="form-control" value ="<?php echo $saleprice_db;?>" placeholder="Enter Sell Price" name="txtsellprice" required>
                  </div>

                  <div class="form-group">
                    <label>Product Image</label>
                    <img src ="productimg/<?php echo $image_db; ?>" class="img-rounded width ="50px" height="50px/">
                    <input type="file" class="input-group"  name="myfile" >
                    <p>Upload Image</p>
                  </div>

           





            </div>

              </div>
              <div class="card-footer">
                <div class="text-center">
                <button type="submit" class="btn btn-success" name ="btneditproduct">Update Product</button></div>
                </div>


              </form>
                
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
<?php
if(isset($_SESSION['status'])&& $_SESSION['status']!=''){




?>

<script>

      Swal.fire({
        icon: '<?php echo $_SESSION['status_code'];?>',
        title: '<?php echo $_SESSION['status'];?>'
      });
    

</script>



<?php

unset($_SESSION['status']);

}

?>