<?php
require '../conexion.php';

$leer=mysqli_query($cnx,"SELECT * FROM docente");
if (mysqli_num_rows($leer) > 0) {
    while ($row = mysqli_fetch_assoc($leer)) {
        echo "<tr><td>{$row['idProf']}</td><td>{$row['nombPro']}</td>
        <td>{$row['apePro']}</td><td>{$row['emailPro']}</td>
        <td>{$row['celular']}</td><td>{$row['usuario']}</td>
        <td>{$row['rol']}</td>
         <td><button class='editar-btn' data-id='{$row['idProf']}' type='button'>Editar</button>
        <button  button class='eliminar-btn' data-id='{$row['idProf']}' type='button'>eliminar</button></td>
        </tr>
        
        ";
    }
} else {
    echo "<tr><td colspan='2'>No hay carreras registradas</td></tr>";
}
?>