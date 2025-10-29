<?php
require '../conexion.php';

if (isset($_POST['nomnivel'])) {
	$nombre=$_POST['nomnivel'];

	$guardar=mysqli_query($cnx,"INSERT INTO nivel VALUES(null,'$nombre')");
    if ($guardar) {
        echo "1"; 
    } else {
        echo "0"; 
    }
}
  ?>