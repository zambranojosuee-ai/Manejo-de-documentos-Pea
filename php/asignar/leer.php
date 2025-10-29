<?php
require '../conexion.php';

$leer=mysqli_query($cnx,"SELECT 
  d.nombPro as Nombre,
  d.apePro as Apellido,
  a.nombAsig as Asignatura,
  c.nomCarre as Carrera,
  n.nomNiv as Nivel
FROM imparte i
JOIN docente d ON i.idpro = d.idProf
JOIN asignatura a ON i.idasig = a.idAsig
JOIN carrera c on a.idcarr = c.idCarre
JOIN nivel n on a.idniv = n.idNiv;
");
if (mysqli_num_rows($leer) > 0) {
    while ($row = mysqli_fetch_assoc($leer)) {
        echo "<tr><td>{$row['Nombre']}</td><td>{$row['Apellido']}</td>
        <td>{$row['Asignatura']}</td><td>{$row['Carrera']}</td>
        <td>{$row['Nivel']}</td>
        <td><button class='editarBtn' >Editar</button><button>eliminar</button></td>
        </tr>
        
        ";
    }
} else {
    echo "<tr><td colspan='2'>No hay  registros</td></tr>";
}
?>