<?php

try {
    $pdo = new PDO('mysql:host=localhost;dbname=pos_barcode_db','root','');

   // echo 'connection established';
} catch (PDOException $e) {
    echo $e->getMessage();
}
?>