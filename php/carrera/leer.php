<?php
require '../conexion.php';

$leer = mysqli_query($cnx, "SELECT * FROM carrera");

if (mysqli_num_rows($leer) > 0) {
    while ($row = mysqli_fetch_assoc($leer)) {
        echo "<tr><td>{$row['idCarre']}</td><td>{$row['nomCarre']}</td>
        <td><button class='editar-btn' data-id='{$row['idCarre']}' type='button'>Editar</button>
        <button class='eliminar-btn' data-id='{$row['idCarre']}' type='button' >eliminar</button></td>
        </tr>
        
        ";
    }
} else {
    echo "<tr><td colspan='2'>No hay carreras registradas</td></tr>";
}
?>
