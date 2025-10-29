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
        <h2>Agregar usuarios</h2>
        <form action=""  id="formdocente">
            <label for="">Id del docente</label>
            <input type="text" name="id" id="id" disabled  placeholder="Id-Este dato no debe llenarse">
            <label for="">Nombres</label><br>
            <input type="text" id="nombre" name="nomdocente" class="solo-letras-espacio"  placeholder="Ingrese el nombre" required><br>
             <label for="">Apellidos</label><br>
            <input type="text" id="apellido" name="apedocente" class="solo-letras-espacio" placeholder="Ingrese el apellido" title="Solo letras" required><br>
              <label for="">Correo</label><br>
              <input type="text" id="correo" name="corrdocente" placeholder="Ingrese el correo" required><br>
            <label for="">Celular</label><br>
           <input type="text" id="celular" name="celdocente" class="solo-10-numeros" placeholder="Ingrese el telefono" required>
              <label for="">Rol</label>
              <select  name="rol" id="rol">
                <option value="Administrador">Administrador</option>
                <option value="Cordinador">Cordinador</option>
                <option value="Docente">Docente</option>
              </select>
           <button type="button" id="btnGuardar">Guardar</button>
            <button type="button" id="btnActualizar" hidden>Actualizar</button>
            <button type="reset" id="limpiar">Limpiar</button>
        </form>
        <div id="mensaje" style="color: green; margin-top: 10px; display: none;"></div>
        <h2>Listado de usuarios</h2>
       <form action="">
        <table  id="tabladocente">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombres</th>
        <th>Apellidos</th>
         <th>Correo</th>
         <th>Celular</th>
         <th>Usuario</th>
          <th>Rol</th>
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
    <script src="js/usuario/leer.js" ></script>
    <script src="js/usuario/datos.js" ></script>
    <script src="js/usuario/devolver.js" ></script>
   <script src="js/usuario/guardar1.js"></script>
   <script src="js/usuario/actualizar.js" ></script>
   <script src="js/usuario/eliminar.js" ></script>
   <script src="js/validaciones.js" ></script>
</body>
</html>