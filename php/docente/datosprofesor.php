<?php
session_start();
require '../conexion.php';

if (isset($_SESSION['idProf'])) {
    $id = $_SESSION['idProf'];

    $query = mysqli_query($cnx, "SELECT nombPro, apePro, rol FROM docente WHERE idProf = '$id'");
    if ($row = mysqli_fetch_assoc($query)) {
        $nombreCompleto = $row['nombPro'] . ' ' . $row['apePro'];
        echo json_encode([
            'nombre' => $nombreCompleto,
            'rol' => $row['rol']
        ]);
    } else {
        echo json_encode(['error' => 'No encontrado']);
    }
} else {
    echo json_encode(['error' => 'No autenticado']);
}
?>
