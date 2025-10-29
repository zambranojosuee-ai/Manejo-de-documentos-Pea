<?php
require '../conexion.php';

$leerni=mysqli_query($cnx,"SELECT nomNiv FROM nivel ");

if (mysqli_num_rows($leerni) > 0) {
    while ($row = mysqli_fetch_assoc($leerni)) {
        echo "<option value='" . htmlspecialchars($row['nomNiv']) . "'>" . htmlspecialchars($row['nomNiv']) . "</option>";
    }
} else {
    echo "<option value=''>No hay carreras</option>";
}
?>