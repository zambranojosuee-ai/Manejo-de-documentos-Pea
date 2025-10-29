<?php
require '../conexion.php';
if (isset($_GET['id'])) {
     $id = $_GET['id'];

     $eliminar=mysqli_query($cnx,"DELETE FROM asignatura WHERE idAsig='$id'");
     if ($eliminar) {
        echo "1"; 
    } else {
        echo "0"; 
    }
}
?>