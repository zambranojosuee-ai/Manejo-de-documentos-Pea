<?php 
require '../conexion.php';

if (isset($_POST['buspro']) && isset($_POST['busasig'])  ) {
    $nomprofesor=$_POST['buspro'];
     $nomasignatura=$_POST['busasig'];

     $respro = mysqli_query($cnx, "SELECT idProf FROM docente WHERE nombPro ='$nomprofesor'");
    $resasig = mysqli_query($cnx, "SELECT idAsig FROM asignatura WHERE nombAsig='$nomasignatura'");
     $idprofesor = mysqli_fetch_assoc($respro)['idProf'];
        $idasignatura = mysqli_fetch_assoc($resasig)['idAsig'];

    $guardar=mysqli_query($cnx,"INSERT INTO imparte VALUES('$idprofesor','$idasignatura')");
   if ($guardar) {
        echo "1"; 
    } else {
        echo "Error al guardar: " . mysqli_error($cnx);; 
    }
}

?>