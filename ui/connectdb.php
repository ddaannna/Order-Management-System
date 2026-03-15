<?php

try {
    $pdo = new PDO('mysql:host=localhost;dbname=lljapparelinv','root','');

   // echo 'connection established';
} catch (PDOException $e) {
    echo $e->getMessage();
}
?>