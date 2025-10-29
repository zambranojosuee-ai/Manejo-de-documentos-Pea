<?php
require '../conexion.php';

if (
    isset($_POST['nomasignatura']) && isset($_POST['desasignatura']) && isset($_POST['obasignatura']) &&
    isset($_POST['modasignatura']) && isset($_POST['jorasignatura']) && isset($_POST['forasignatura']) &&
    isset($_POST['uniasignatura']) && isset($_POST['cdasignatura']) &&
    isset($_POST['horas']) && isset($_POST['carrasignatura']) && isset($_POST['nivasignatura'])
) {
    $nombre = $_POST['nomasignatura'];
    $descripcion = $_POST['desasignatura'];
    $objetivo = $_POST['obasignatura'];
    $modalidad = $_POST['modasignatura'];
    $jornada = $_POST['jorasignatura'];
    $formacion = $_POST['forasignatura'];
    $unidad = $_POST['uniasignatura'];
    $codigo = $_POST['cdasignatura'];
    $horas = $_POST['horas'];
    $carrera = $_POST['carrasignatura'];
    $nivel = $_POST['nivasignatura'];

    $resCarrera = mysqli_query($cnx, "SELECT idCarre FROM carrera WHERE nomCarre ='$carrera'");
    $resNivel = mysqli_query($cnx, "SELECT idNiv FROM nivel WHERE nomNiv='$nivel'");

    if ($resCarrera && $resNivel) {
        $idCarrera = mysqli_fetch_assoc($resCarrera)['idCarre'];
        $idNivel = mysqli_fetch_assoc($resNivel)['idNiv'];

        $guardar = mysqli_query($cnx, "INSERT INTO asignatura 
        VALUES (null,'$nombre', '$descripcion', '$objetivo', '$modalidad', '$jornada', '$formacion', '$unidad', '$codigo', '$horas', '$idCarrera', '$idNivel')");
         if ($guardar) {
        echo "1"; 
    } else {
        echo "0" . mysqli_error($cnx);

    }
}
}
?>