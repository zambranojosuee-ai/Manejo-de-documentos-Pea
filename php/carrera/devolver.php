<?php
require '../conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = mysqli_query($cnx, "SELECT * FROM carrera WHERE idCarre = '$id'");
    if ($row = mysqli_fetch_assoc($query)) {
        echo json_encode([
            'success' => true,
            'carrera' => $row
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No encontrado']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
}
?>
