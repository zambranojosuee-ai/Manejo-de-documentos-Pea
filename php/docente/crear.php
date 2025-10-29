<?php 
require '../conexion.php';

if (isset($_POST['nomdocente'])&& isset($_POST['apedocente']) && isset($_POST['corrdocente'])
&& isset($_POST['celdocente']) && isset($_POST['rol']) ) {
    $nombre=$_POST['nomdocente'];
    $apellido=$_POST['apedocente'];
    $correo=$_POST['corrdocente'];
    $celular=$_POST['celdocente'];
    $rol=$_POST['rol'];

    $primerNombre = explode(" ", $nombre)[0];     
    $primerApellido = explode(" ", $apellido)[0]; 

    $user=strtolower($primerNombre.$primerApellido);
    $cont = 1;
    while (mysqli_num_rows(mysqli_query($cnx, "SELECT usuario FROM docente WHERE usuario='$user'")) > 0) {
        $user = strtolower($user . $cont);
     $cont++;
    }      


    $guardar=mysqli_query($cnx,"INSERT INTO docente VALUES(null,'$nombre','$apellido','$correo','$celular','$user','$user','$rol')");

    if ($guardar) {
        echo "1"; 
    } else {
        echo "0"; 
    }


}
?>