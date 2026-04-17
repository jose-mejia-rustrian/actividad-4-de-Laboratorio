<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
</head>
<body>
    <title>Registro</title>
    <link rel="stylesheet" href="pequñocesar.css">
    <div class="caja">
        <h2>Registro de Usuario</h2>

        <form id="formulario" action="procesar.php" method="POST">
            <input id="nombre" type="text" name="nombre" placeholder="Nombre" required>
            <input id="correo" type="email" name="correo" placeholder="Correo electrónico" required>
            <input id="contraseña" type="password" name="contraseña" placeholder="Contraseña" required>
            <input type="submit">
        </form>
    </div>

<?php

if (isset($_POST['nombre'])) {
    echo "Nombre: " . $_POST['nombre'] . "<br>";
}

if (isset($_POST['correo'])) {
    echo "Correo: " . $_POST['correo'] . "<br>";
}

if (isset($_POST['contaseña'])) {
    echo "Contraseña: " . $_POST['contaseña'] . "<br>";

}

if (isset($_POST['edad'])) {
    echo "Edad: " . $_POST['edad'] . "<br>";
}

?>

<script src="pequeñocesar.js"></script>
</body>
</html>