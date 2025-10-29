<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/est.css">
    <title>Login</title>
</head>
<body>
    <div class="container">
        <div class="logo" >
            <img src="imagenes/itstena.png" alt="">
             <h1>INSTITUTO SUPERIOR TECNOLÓGICO TENA</h1>
      <p>Tecnología, Innovación, Desarrollo</p>
        </div>
        <div class="login">
            <h2>Iniciar sesión</h2>
            <form action="php/login/acceder.php" method="POST">
    <label for="">Usuario</label><br>
    <input type="text" placeholder="Nombre de usuario" name="user" required><br><br>
    <label for="">Contraseña</label><br>
    <input type="password" placeholder="Contraseña" name="contra" required><br><br>
    <button type="submit">Acceder</button>
     <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
    <div style="color: white;">Usuario o contraseña incorrectos.</div>
<?php endif; ?>
</form>

        </div>
    </div>
</body>
</html>