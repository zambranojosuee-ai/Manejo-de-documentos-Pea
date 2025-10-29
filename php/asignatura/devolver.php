<?php
require '../conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = mysqli_query($cnx, "
        SELECT 
             idAsig,
             nombAsig,
             descripcion,
             objetivo,
             modalidad,
             jornada,
             camFormacion,
             uniOrgCurri,
             codAsig,
             horaTot, 
            c.nomCarre AS carrera, 
            n.nomNiv AS nivel
        FROM asignatura a
        INNER JOIN carrera c ON a.idcarr = c.idCarre
        INNER JOIN nivel n ON a.idniv = n.idNiv
        WHERE a.idAsig = '$id'
    ");

    if ($row = mysqli_fetch_assoc($query)) {
        echo json_encode([
            'success' => true,
            'asignatura' => $row
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No encontrado']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
}
?>
