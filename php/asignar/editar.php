<?php
session_start();
require '../conexion.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['exito' => false, 'mensaje' => 'Datos inválidos']);
    exit;
}

$id = $data['id'];
$nombre = $data['nombre'];
$apellido = $data['apellido'];
$celular = $data['celular'];
$correo = $data['correo'];

// Actualizar en la BD
$sql = "UPDATE docente SET nombPro=?, apePro=?, celular=?, emailPro=? WHERE idProf=?";
$stmt = $cnx->prepare($sql);
$stmt->bind_param('ssssi', $nombre, $apellido, $celular, $correo, $id);

if ($stmt->execute()) {
    echo json_encode(['exito' => true, 'mensaje' => 'Datos actualizados correctamente']);
} else {
    echo json_encode(['exito' => false, 'mensaje' => 'Error al actualizar datos']);
}

$stmt->close();
$cnx->close();
?>
