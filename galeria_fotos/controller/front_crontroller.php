<?php
//La carpeta donde buscaremos los controladores
define ('CONTROLLERS_FOLDER', "controller/");
//Controlador y acción que se usan si la URL no indica otros
define ('DEFAULT_CONTROLLER', "galeria");
define ('DEFAULT_ACTION', "home");
//Únicos controladores y acciones que se pueden pedir desde la URL.
//Al crear una acción nueva hay que añadirla aquí
const RUTAS = [
    "galeria" => ["home", "imagenes", "desconexion"],
    "usuarios" => ["home"],
    "contactar" => ["home"]
];

$controller = empty($_GET['controlador']) ? DEFAULT_CONTROLLER : $_GET['controlador'];
$action = empty($_GET['action']) ? DEFAULT_ACTION : $_GET['action'];

try
{
    if(!is_string($controller) || !isset(RUTAS[$controller])) throw new ErrorHttp('El controlador no existe', 404);
    if(!in_array($action, RUTAS[$controller], true)) throw new ErrorHttp('La acción no existe', 404);

    require_once(CONTROLLERS_FOLDER . $controller . '_controller.php');
    $action();
}catch(ErrorHttp $e){
    ob_clean();
    http_response_code($e->getCode());
    echo '<main><p>' . e($e->getMessage()) . '. <a class="volver" href="index.php">Volver al inicio</a></p></main>';
}catch(Throwable $e){
    //El detalle solo va al log: puede contener datos internos
    error_log($e);
    ob_clean();
    http_response_code(500);
    echo '<main><p>Se ha producido un error. Inténtalo más tarde.</p></main>';
}
