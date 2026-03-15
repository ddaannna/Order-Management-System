<?php

if(isset($_POST['submit'])){

  
    $f_name = $_FILES['myfile']['name'];
    $f_tmp =$_FILES['myfile']['tmp_name'];
    $f_size = $_FILES['myfile']['size'];
    $f_extension = explode('.',$f_name);
    $f_extension = end($f_extension);

    $f_newfile = uniqid().'.'.$f_extension;
    $store = "../upload/".$f_newfile;

    if($f_extension =='JPG'||$f_extension =='PNG' || $f_extension =='GIF'){

    if($f_size >=3000000){

        echo 'Max file should be 3MB';


    }

    }else{
        if(move_uploaded_file($f_tmp,$store)){

            echo 'uploaded';
        }
    



    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Files</title>
</head>
<body>

    <form action ="" method="post" enctype="multipart/form-data" >

    <p><input type="file" name ="myfile"></p> 
    <p><input type ="submit" value = "upload" name="submit"></p>

    </form>
</body>
</html>