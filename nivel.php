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
        <h2>Agregar Niveles</h2>
        <form action="" id="formnivel">
             <label for="">Id</label><br>
           <input type="text" name="idnivel" id="id" disabled placeholder="Id-Este dato no debe llenarse" >
            <label for="">Nivel</label><br>
           <input type="text" name="nomnivel" id="nombre" class="solo-letras" placeholder="Ingrese el nivel" >
           <button type="button" id="btnGuardar">Guardar</button>
            <button type="button" id="btnActualizar" hidden>Actualizar</button>
            <button type="reset" id="limpiar">Limpiar</button>
        </form>
        <div id="mensaje" style="color: green; margin-top: 10px; display: none;"></div>
        <h2>Listado de Niveles</h2>
       <form action="">
        <table  id="tablanivel">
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
     <script src="js/nivel/leer.js"></script>
     <script src="js/usuario/datos.js" ></script>
     <script src="js/nivel/devolver.js" ></script>
    <script src="js/nivel/guardar1.js"></script>
    <script src="js/nivel/actualizar.js" ></script>
    <script src="js/nivel/eliminar.js" ></script>
    <script src="js/validaciones.js" ></script>
</body>
</html>