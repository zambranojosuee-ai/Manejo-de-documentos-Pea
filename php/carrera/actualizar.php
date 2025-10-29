<?php 
require '../conexion.php';

if (isset($_POST['idcarr']) && isset($_POST['nomcarrera'])) {
    $id=$_POST['idcarr'];
    $nombre=$_POST['nomcarrera'];

    $actualizar=mysqli_query($cnx,"UPDATE carrera SET nomCarre='$nombre' WHERE idCarre='$id'");
   if ($actualizar) {
       echo json_encode(['success' => true]);
    } else {
       echo json_encode(['success' => false, 'message' => 'No se pudo actualizar']);
    }
}

?>