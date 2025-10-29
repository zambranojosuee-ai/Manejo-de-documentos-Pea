<?php
session_start();
require '../conexion.php';

if (isset($_SESSION['idProf'])) {
    $id = $_SESSION['idProf'];

    $query = mysqli_query($cnx, "SELECT emailPro,celular,contra  FROM docente WHERE idProf = '$id'");
    if ($row = mysqli_fetch_assoc($query)) {
        echo json_encode([
            'success' => true,
            'docente' => $row
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No encontrado']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
}
?>
