<?php
require '../conexion.php';

$listarc = mysqli_query($cnx, "SELECT nomCarre FROM carrera");

if (mysqli_num_rows($listarc) > 0) {
    while ($row = mysqli_fetch_assoc($listarc)) {
        echo "<option value='" . htmlspecialchars($row['nomCarre']) . "'>" . htmlspecialchars($row['nomCarre']) . "</option>";
    }
} else {
    echo "<option value=''>No hay carreras</option>";
}
?>
