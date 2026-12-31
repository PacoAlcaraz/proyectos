<?php
class Galeria_model{
    const CARPETA = "img/";
    private $db;

    public function __construct(){
        require_once("model/conectar.php");
        $this->db= Conectar::conexion(); //llamar metodo estático de otra clase usamos los ::
    }

    public function get_imagenes(){
        $sql = "SELECT id, nombre_imagen, usuario, fecha, titulo, lugar FROM imagenes";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    //Devuelve los datos de una imagen, o null si no existe
    public function get_imagen($id){
        $sql = "SELECT id, nombre_imagen, usuario, fecha, titulo, lugar FROM imagenes WHERE id=?";
        return $this->db->execute_query($sql, [$id])->fetch_assoc();
    }

    //Nombres de los archivos que ha subido un usuario
    public function get_archivos_usuario($usuario){
        $sql = "SELECT DISTINCT nombre_imagen FROM imagenes WHERE usuario=?";
        return array_column($this->db->execute_query($sql, [$usuario])->fetch_all(MYSQLI_ASSOC), "nombre_imagen");
    }

    public function insertar_imagen($nombre,$usuario,$fecha,$titulo, $lugar){
        $sql= "INSERT INTO imagenes (nombre_imagen, usuario, fecha, titulo, lugar) VALUES (?,?,?,?,?)";
        $this->db->execute_query($sql, [$nombre,$usuario,$fecha,$titulo,$lugar]);
    }

    public function eliminar_imagen($imagen){
        $this->db->execute_query("DELETE FROM imagenes WHERE id=?", [$imagen["id"]]);
        $this->borrar_archivo($imagen["nombre_imagen"]);
    }

    //Borra el archivo del disco si ya no lo usa ningún registro
    public function borrar_archivo($nombre){
        $sql = "SELECT 1 FROM imagenes WHERE nombre_imagen=? LIMIT 1";
        if($this->db->execute_query($sql, [$nombre])->num_rows > 0) return;

        $ruta = self::CARPETA . $nombre;
        //basename evita salir de la carpeta img con nombres como ../index.php
        if(basename($nombre) === $nombre && is_file($ruta)) unlink($ruta);
    }
}
