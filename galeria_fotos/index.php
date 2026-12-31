<?php
require_once("seguridad.php");
//El controlador se ejecuta antes de enviar el HTML para poder usar cabeceras y cookies
ob_start();
iniciar_sesion();
require_once("controller/front_crontroller.php");
$contenido = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería de fotos invernales</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt&family=Yantramanav&display=swap" rel="stylesheet">
    <script defer src="js/logica.js"></script>
    <script src="https://kit.fontawesome.com/f6a6a98fab.js" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

</head>
<body>
    <div class="container">
        <?php echo $contenido; ?>
    </div>
</body>
</html>
