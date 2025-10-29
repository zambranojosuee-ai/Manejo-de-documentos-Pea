<?php
require '../conexion.php';
if (isset($_GET['id'])) {
     $id = $_GET['id'];

     $eliminar=mysqli_query($cnx,"DELETE FROM carrera WHERE idCarre='$id'");
     if ($eliminar) {
        echo "1"; 
    } else {
        echo "0"; 
    }
}
?>