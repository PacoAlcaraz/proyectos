<?php
//Funciones comunes de seguridad: sesión, permisos, CSRF y escapado de salidas

//Los errores se guardan en el log, no se muestran al visitante
ini_set('display_errors', '0');
ini_set('log_errors', '1');

//Error que se muestra al visitante con su código HTTP (403, 404...)
class ErrorHttp extends Exception {}

function iniciar_sesion(){
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
    ]);
    session_start();
}

//Escapa un texto para mostrarlo dentro del HTML
function e($texto){
    return htmlspecialchars((string)$texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

//Muestra un alert de JS sin que el mensaje pueda inyectar código
function alerta($mensaje){
    $opciones = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE;
    echo '<script>alert(' . json_encode($mensaje, $opciones) . ')</script>';
}

//Devuelve un campo del formulario, o "" si falta o no es un texto válido
function campo_post($nombre){
    $valor = $_POST[$nombre] ?? "";
    return is_string($valor) && mb_check_encoding($valor, 'UTF-8') ? $valor : "";
}

function redirigir($url){
    header("Location: " . $url);
    exit;
}

//CSRF: cada formulario lleva un token que solo conoce la sesión del visitante
function campo_csrf(){
    if(empty($_SESSION["csrf"])) $_SESSION["csrf"] = bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . e($_SESSION["csrf"]) . '">';
}

function verificar_csrf(){
    //Si el envío supera post_max_size, PHP descarta todos los campos
    if(empty($_POST) && (int)($_SERVER["CONTENT_LENGTH"] ?? 0) > 0){
        throw new ErrorHttp("El envío es demasiado grande o no es válido", 413);
    }
    if(empty($_SESSION["csrf"]) || !hash_equals($_SESSION["csrf"], campo_post("csrf"))){
        throw new ErrorHttp("El formulario ha caducado. Vuelve a cargar la página", 403);
    }
}

//Datos del usuario conectado, o null. Se consulta la base en cada petición para que
//un usuario borrado o que ya no sea administrador pierda el acceso al momento
function usuario_actual(){
    static $usuario = false;
    if($usuario === false){
        $usuario = null;
        if(isset($_SESSION["usuario_id"])){
            require_once("model/usuarios_model.php");
            $usuario = (new Usuarios_model())->get_usuario($_SESSION["usuario_id"]);
        }
    }
    return $usuario;
}

function es_admin(){
    $usuario = usuario_actual();
    return $usuario !== null && $usuario["rol"] === "admin";
}

function exigir_login(){
    if(usuario_actual() === null) redirigir("index.php?controlador=usuarios");
}

function exigir_admin(){
    exigir_login();
    if(!es_admin()) throw new ErrorHttp("No tienes permiso para acceder a esta página", 403);
}
