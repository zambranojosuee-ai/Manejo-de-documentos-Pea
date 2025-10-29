<?php 
header('Content-Type: application/json');
require '../conexion.php';

if (
    isset($_POST['idasig']) && isset($_POST['nomasignatura']) && isset($_POST['desasignatura']) &&
    isset($_POST['obasignatura']) && isset($_POST['modasignatura']) && isset($_POST['jorasignatura']) &&
    isset($_POST['forasignatura']) && isset($_POST['uniasignatura']) && isset($_POST['cdasignatura']) &&
    isset($_POST['horas']) && isset($_POST['carrera']) && isset($_POST['nivel'])
) {
    $id = $_POST['idasig'];
    $nombre = $_POST['nomasignatura'];
    $descripcion = $_POST['desasignatura'];
    $objetivos = $_POST['obasignatura'];
    $modalidad = $_POST['modasignatura'];
    $jornada = $_POST['jorasignatura'];
    $formacion = $_POST['forasignatura'];
    $unidad = $_POST['uniasignatura'];
    $codigo = $_POST['cdasignatura'];
    $horas = $_POST['horas'];
    $carrera = $_POST['carrera'];
    $nivel = $_POST['nivel'];

    $resCarrera = mysqli_query($cnx, "SELECT idCarre FROM carrera WHERE nomCarre = '$carrera'");
    $resNivel = mysqli_query($cnx, "SELECT idNiv FROM nivel WHERE nomNiv = '$nivel'");

    if ($resCarrera && $resNivel) {
        $idCarrera = mysqli_fetch_assoc($resCarrera)['idCarre'];
        $idNivel = mysqli_fetch_assoc($resNivel)['idNiv'];

        $actualizar = mysqli_query($cnx, "UPDATE asignatura SET 
            nombAsig = '$nombre',
            descripcion = '$descripcion',
            objetivo = '$objetivos',
            modalidad = '$modalidad',
            jornada = '$jornada',
            camFormacion = '$formacion',
            uniOrgCurri = '$unidad',
            codAsig = '$codigo',
            horaTot = '$horas',
            idcarr = '$idCarrera',
            idniv = '$idNivel'
            WHERE idAsig = '$id'
        ");

        if ($actualizar) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error al ejecutar la actualización.',
                'error' => mysqli_error($cnx)
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Error al obtener carrera o nivel.',
            'error' => mysqli_error($cnx)
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Faltan campos requeridos.'
    ]);
}
