<?php 
require '../conexion.php';

if ( isset($_POST['id']) &&isset($_POST['nomdocente'])&& isset($_POST['apedocente']) && isset($_POST['corrdocente'])
&& isset($_POST['celdocente']) && isset($_POST['rol'])) {
    $id=$_POST['id'];
   $nombre=$_POST['nomdocente'];
    $apellido=$_POST['apedocente'];
    $correo=$_POST['corrdocente'];
    $celular=$_POST['celdocente'];
    $rol=$_POST['rol'];
    $actualizar=mysqli_query($cnx,"UPDATE docente SET 
    nombPro='$nombre',
    apePro='$apellido',
    emailPro='$correo',
    celular='$celular',
    rol='$rol'
    WHERE idProf='$id'");
   if ($actualizar) {
       echo json_encode(['success' => true]);
    } else {
       echo json_encode(['success' => false, 'message' => 'No se pudo actualizar']);
    }
}

?>