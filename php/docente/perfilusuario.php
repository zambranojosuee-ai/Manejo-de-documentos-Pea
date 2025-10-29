<?php
session_start();
require '../conexion.php';

if (isset($_SESSION['idProf'])) {
    $id = $_SESSION['idProf'];

    $query = mysqli_query($cnx, "SELECT * FROM docente WHERE idProf = '$id'");
    if ($row = mysqli_fetch_assoc($query)) {
        echo json_encode([
            'id' => $row['idProf'],
            'nombre' => $row['nombPro'],
            'apellido' => $row['apePro'],
            'correo' => $row['emailPro'],
            'celular' => $row['celular'],
            'usuario' => $row['usuario'],
            'contra' => $row['contra'],
             'rol' => $row['rol']
        ]);
    } else {
        echo json_encode(['error' => 'No encontrado']);
    }
} else {
    echo json_encode(['error' => 'No autenticado']);
}
?>
