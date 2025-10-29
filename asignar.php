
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
    <link rel="stylesheet" href="css/buscardor.css">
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
            </ul>
        </nav>
    </div>
    <div class="Contenido" > 
       <h2>Asignar Porfesores-Asignaturas</h2>
       <form action="" id="formasignar" >
        <label for="">Profesor</label>
        <input type="text" id="buscador" placeholder="Busque por nombre o apellido" name="buspro" require>
        <div id="resultados"></div>
         <label for="">Asignatura</label>
        <input type="text" id="buscador2" placeholder="Busque por asignatura o codigo" name="busasig" >
        <div id="resultados2"></div>
        <button type="submit">Guardar</button>
            <button type="reset">Limpiar</button>
       </form>
        <div id="mensaje" style="color: green; margin-top: 10px; display: none;"></div>
        <h2>Listado de profesores y asignaturas</h2>
       <form action="">
         <table  id="tablaasignar">
    <thead>
      <tr>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Asignatura</th>
        <th>Carrera</th>
        <th>Nivel</th>
         <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      
    </tbody>
  </table>
       </form>
       
    </div>
    
      <script src="js/asignar/leer.js" ></script>
      <script src="js/usuario/datos.js" ></script>
   <script src="js/asignar/buscardordocente.js"></script>
   <script src="js/asignar/buscardorasig.js"></script>
   <script src="js/asignar/guardar.js" ></script>

</body>
</html>