<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/formulario.css">
    <title>inicio</title>
</head>
<body>
    <header>
        <div class="indice" >
            <div>
                <h2> PEA</h2>
            </div>
            <div>
               <h5>Bienvenido</h5> 
               <p id="nombre1"></p>
               <p id="nombre2"></p>
              
            </div>
        </div>
    </header>
    <div class="contenedor" >
         <div class="menulateral">
        <nav>
            <ul>
                <li><a href="indexusuario.php">Inicio</a> </li>
                 <li><a href="pea.html">Pea</a> </li>
                 <li><a href="pea.html">Mis peas</a> </li>
                <li><a href="perfilusuario.php">Perfil</a></li>
                 <form action="php/configuracion/cerrarsecion.php" method="POST">
                <button type="submit">Salir</button>
                </form>
            </ul>
        </nav>
    </div>
    <div class="Contenido" > 
         <h2>Importante</h2>
       <img src="imagenes/fondo.jpg" alt="">

        </div>
       
   
   <script src="js/usuario/datos.js" ></script>
   <script src="js/usuario/datos.js" ></script>
</body>
</html>