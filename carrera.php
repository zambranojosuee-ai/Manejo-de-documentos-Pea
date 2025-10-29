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
    <title>Carreras</title>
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
              <li><a href="index.php">Inicio</a> </li>
                <li><a href="usuarios.php">Usuarios</a>  </li>
                <li><a href="asignaturas.php">Asignaturas</a></li>
                <li><a href="carrera.php">Carreras</a></li>
                 <li><a href="nivel.php">Nivel</a></li>
                <li><a href="asignar.php">Asignar</a></li>
                <li><a href="perfil.php">Perfil</a></li>
               <form action="php/configuracion/cerrarsecion.php" method="POST">
                <button type="submit">Salir</button>
                </form>
            </ul>
        </nav>
    </div>
    <div class="Contenido" > 
        <h2>Agregar Carrera</h2>
        <form action="" id="formcarrera">
            <label for="">Id de la Carrera</label><br>
            <input type="text" name="idcarr" id="idcarr"  placeholder="Id-Este dato no debe llenarse" disabled><br>
            <label for="">Carrera</label><br>
            <input type="text" name="nomcarrera" id="nombcarr" placeholder="Ingrese el nombre de la carrera" class="solo-letras-espacio" required ><br>
             <button type="button" id="btnGuardar">Guardar</button>
            <button type="button" id="btnActualizar" hidden>Actualizar</button>
            <button type="reset" id="limpiar">Limpiar</button>
            
        </form>
        <div id="mensaje" style="color: green; margin-top: 10px; display: none;"></div>
        <h2>Listado de Carreras</h2>
       <form action="">
        <table id="tablacarrera" >
             <thead>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Acciones</th>
    </tr>
  </thead>
   <tbody>
    
  </tbody>
        </table>
       </form>
    </div>
    <div>

    </div>
    </div>
     <script src="js/carrera/leer.js"></script>
     <script src="js/usuario/datos.js" ></script>
    <script src="js/carrera/devolver.js" ></script>
    <script src="js/carrera/guardar.js" ></script>
    <script src="js/carrera/actualizar.js" ></script>
    <script src="js/carrera/eliminar.js" ></script>
   <script src="js/validaciones.js"></script>
</body>
</html>