<?php 
require '../conexion.php';

if ( isset($_POST['id'])  && isset($_POST['corrdocente'])
&& isset($_POST['celdocente']) && isset($_POST['contra']))  {
    $id=$_POST['id'];
    $correo=$_POST['corrdocente'];
    $celular=$_POST['celdocente'];
    $contra=$_POST['contra'];
    $actualizar=mysqli_query($cnx,"UPDATE docente SET 
    emailPro='$correo',
    celular='$celular',
    contra='$contra'
    WHERE idProf='$id'");
   if ($actualizar) {
       echo json_encode(['success' => true]);
    } else {
       echo json_encode(['success' => false, 'message' => 'No se pudo actualizar']);
    }
}

?>