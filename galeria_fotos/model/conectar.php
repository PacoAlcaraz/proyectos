<?php
class Conectar{
    private static $conexion = null;

    //Los valores por defecto son los de XAMPP. Se pueden cambiar con variables de entorno
    public static function conexion(){
        if(self::$conexion === null){
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $conexion = new mysqli(
                self::config("GALERIA_DB_HOST", "127.0.0.1"),
                self::config("GALERIA_DB_USER", "root"),
                self::config("GALERIA_DB_PASS", ""),
                self::config("GALERIA_DB_NAME", "practica"),
                (int)self::config("GALERIA_DB_PORT", "3306")
            );
            $conexion->set_charset("utf8mb4");
            self::$conexion = $conexion;
        }
        return self::$conexion;
    }

    private static function config($nombre, $defecto){
        $valor = getenv($nombre);
        return $valor === false ? $defecto : $valor;
    }
}
