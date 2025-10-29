<?php
require '../conexion.php';
if (isset($_GET['id'])) {
     $id = $_GET['id'];

     $eliminar=mysqli_query($cnx,"DELETE FROM nivel WHERE idNiv='$id'");
     if ($eliminar) {
        echo "1"; 
    } else {
        echo "0"; 
    }
}
?>