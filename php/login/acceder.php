<?php
require '../conexion.php';
session_start();

if (isset($_POST['user']) && isset($_POST['contra'])) {
    $user = $_POST['user'];
    $contra = $_POST['contra'];

    $query = mysqli_query($cnx, "SELECT idProf, rol FROM docente WHERE usuario='$user' AND contra='$contra'");

    if ($row = mysqli_fetch_assoc($query)) {
       
        $_SESSION['idProf'] = $row['idProf'];
         $rol = $row['rol'];
        if ($rol == 'Administrador') {
            header('Location: ../../index.php');
        } elseif ($row['rol'] == 'Cordinador') {
            header('Location: ../../indexcordinador.php');
        } else {
            header('Location: ../../indexusuario.php');
        }
        exit();
    } else {
       header('Location: ../../login.php?error=1');
        exit();
    }
}
?>
