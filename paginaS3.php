<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Primera Web con PHP</title>
</head>
<body>

    <h1><?php echo "¡Hola desde PHP!"; ?></h1>

    <p>Hoy es: <?php echo date('d/m/Y'); ?></p>

    <?php
        $usuario = "Invitado";
        echo "<p>Bienvenido, <strong>$usuario</strong>.</p>";
    ?>

</body>
</html>