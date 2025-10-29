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
        <h2>Perfil de usuario</h2>
        <form action="">
            <label for="">Id.</label><br>
            <input type="text" disabled id="id"><br>
            <label for="">Nombres</label><br>
            <input type="text" disabled id="nombre" name="nomdocente"><br>
              <label for="">Apellidos</label><br>
            <input type="text"disabled id="apellido" name="apedocente"><br>
              <label for="">Telefono</label><br>
            <input type="text"disabled id="celular" name="celdocente" placeholder="Ingrese el numero" class="solo-10-numeros" ><br>
              <label for="">Correo</label><br>
              <input type="text"disabled id="correo" name="corrdocente" placeholder="Ingrese el correo" ><br>
              <label for="">Rol</label>
              <input type="text" disabled id="rol">
              <label for="">Usuario</label><br>
            <input type="text"disabled id="user"><br>
              <label for="">Contraseña</label><br>
              <input type="text"disabled id="contra" name="contra" placeholder="Ingrese la contraseña"><br>
            <button type="button" id="btnGuardar"hidden>Guardar</button>
            <button type="button" id="btnActualizar" >Actualizar datos</button>
            <button type="button" id="btnCancelar" hidden >Cancelar</button>
        </form>
         <div id="mensaje" style="color: green; margin-top: 10px; display: none;"></div>
        
    </div>
    </div>
    <script src="js/usuario/datos.js" ></script>
    <script src="js/usuario/perfilusuario.js"></script>
    <script src="js/perfil/actualizar.js" ></script>
   
</body>
</html>