<?php
require '../conexion.php';

$listar=mysqli_query($cnx," SELECT 
             idAsig,
             nombAsig,
             descripcion,
             objetivo,
             modalidad,
             jornada,
             codAsig,
             horaTot, 
            c.nomCarre AS carrera, 
            n.nomNiv AS nivel
        FROM asignatura a
        INNER JOIN carrera c ON a.idcarr = c.idCarre
        INNER JOIN nivel n ON a.idniv = n.idNiv");
if (mysqli_num_rows($listar) > 0) {
    while ($row = mysqli_fetch_assoc($listar)) {
        echo "<tr><td>{$row['idAsig']}</td><td>{$row['nombAsig']}</td>
        <td>{$row['modalidad']}</td><td>{$row['jornada']}</td>
        <td>{$row['codAsig']}</td>
        <td>{$row['horaTot']}</td><td>{$row['carrera']}</td>
        <td>{$row['nivel']}</td>
        <td><button class='editar-btn' data-id='{$row['idAsig']}' type='button'>Editar</button>
        <button class='eliminar-btn' data-id='{$row['idAsig']}' type='button' >eliminar</button></td>
        </tr>
        
        ";
    }
} else {
    echo "<tr><td colspan='2'>No hay asignaturas registradas</td></tr>";
}


?>