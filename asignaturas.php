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
        <h2>Agregar Asignaturas</h2>
        <form action="" id="formasignatura">
            <label for="idasig"  >Id de la asignatura</label><br>
            <input type="text" name="idasig" id="idasig" placeholder="Id-Este dato no debe llenarse" disabled ><br>
            <label for="">Asignatura</label><br>
            <input type="text" name="nomasignatura" id="nomasignatura" placeholder="Ingrese el nombre de la asignatura" ><br>
            <label for="">Descripción</label><br>
            <input type="text" name="desasignatura" id="desasignatura" placeholder="Ingrese una descripción"  class="solo-letras"><br>
            <label for="">Objetivo</label><br>
            <input type="text" name="obasignatura" id="obasignatura" placeholder="Ingrese el objetivo"  class="solo-letras"><br>
             <label for="">Modalidad</label><br>
           <select  name="modasignatura" id="modasignatura">
            <option value="En linea">En linea</option>
             <option value="Precencial">Precencial</option>
              <option value="Mixta">Mixta</option>
           </select>
            <label for="">Jornada</label><br>
           <select  name="jorasignatura" id="jorasignatura" >
            <option value="Matutina">Matutina</option>
             <option value="Vespertina">Vespertina</option>
              <option value="Nocturna">Nocturna</option>
           </select>
            <label for="">Campo de formación</label><br>
           <select  name="forasignatura" id="forasignatura" >
            <option value="Titulación">Titulación</option>
             <option value="academico">Academico</option>
              <option value="">otra</option>
           </select>
            <label for="">Unidad de organización curricular</label><br>
           <select  name="uniasignatura" id="uniasignatura">
            <option value="Profecional">Profecional</option>
             <option value="noprofecional">No profecional</option>
              <option value="">otra</option>
           </select>
           <label for="">Codigo de la asignatura</label><br>
            <input type="text" name="cdasignatura" id="cdasignatura" placeholder="Ingrese el codigo" ><br>
            <label for="">Horas totales</label><br>
            <input type="text" name="horas" id="horas" placeholder="Ingrese las horas"  class="solo-10-numeros" ><br>
            <label for="">Carrera</label><br>
           <select  name="carrera" id="carrera" >
           </select>
           <label for="">Nivel</label><br>
           <select id="nivel" name="nivel">
           </select>
            <button type="button" id="btnGuardar">Guardar</button>
            <button type="button" id="btnActualizar" hidden>Actualizar</button>
            <button type="reset" id="limpiar">Limpiar</button>
        </form>
        <div id="mensaje" style="color: green; margin-top: 10px; display: none;"></div>
        <h2>Listado de usuarios</h2>
       <form action="">
         <table  id="tablaasigatura">
    <thead>
      <tr>
        <th>ID</th>
        <th>Asignatura</th>
        <th>Modalidad</th>
        <th>Jornada</th>
        <th>Codigo de la asignatura</th>
        <th>Horas totales</th>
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
    <div>

    </div>
    </div>
   

    <script src="js/asignatura/leer.js" ></script>
    <script src="js/usuario/datos.js" ></script>
    <script src="js/asignatura/devolver.js" ></script>
   <script src="js/asignatura/guardar1.js" ></script>
   <script src="js/asignatura/actualizar.js" ></script>
   <script src="js/asignatura/eliminar.js" ></script>
   <script src="js/validaciones.js" ></script>
</body>
</html>