<?php 
require '../conexion.php';

if (isset($_POST['nomcarrera'])) {
    $nombre=$_POST['nomcarrera'];

    $guardar=mysqli_query($cnx,"INSERT INTO carrera VALUES(null,'$nombre')");
   if ($guardar) {
        echo "1"; 
    } else {
        echo "0"; 
    }
}

?>