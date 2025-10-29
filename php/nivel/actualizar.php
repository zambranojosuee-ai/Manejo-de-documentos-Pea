<?php 
require '../conexion.php';

if (isset($_POST['idniv']) && isset($_POST['nomniv'])) {
    $id=$_POST['idniv'];
    $nombre=$_POST['nomniv'];

    $actualizar=mysqli_query($cnx,"UPDATE nivel SET nomNiv='$nombre' WHERE idNiv='$id'");
   if ($actualizar) {
       echo json_encode(['success' => true]);
    } else {
       echo json_encode(['success' => false, 'message' => 'No se pudo actualizar']);
    }
}

?>