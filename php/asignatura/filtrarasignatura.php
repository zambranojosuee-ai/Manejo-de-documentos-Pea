<?php
require '../conexion.php';

$query = isset($_GET['query']) ? trim($_GET['query']) : '';

$resultados = [];

if ($query !== '') {
    $query = mysqli_real_escape_string($cnx, $query);
    $sql = "SELECT nombAsig, codAsig FROM asignatura 
            WHERE nombAsig LIKE '%$query%' OR codAsig LIKE '%$query%' 
            LIMIT 10";

    $res = mysqli_query($cnx, $sql);

    while ($row = mysqli_fetch_assoc($res)) {
        $resultados[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($resultados);
