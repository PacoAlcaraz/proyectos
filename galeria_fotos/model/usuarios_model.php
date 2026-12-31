<?php
class Usuarios_model
{
    private $db; // se almacena la conexión

    public function __construct()
    {
        require_once("model/conectar.php");
        $this->db = Conectar::conexion(); //llamar metodo estático de otra clase usamos los ::
    }

    public function get_usuarios()
    {
        $sql = "SELECT id, nombre, telefono, nacionalidad, rol FROM usuarios";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    //Devuelve los datos de un usuario, o null si no existe
    public function get_usuario($id)
    {
        $sql = "SELECT id, nombre, rol FROM usuarios WHERE id=?";
        return $this->db->execute_query($sql, [$id])->fetch_assoc();
    }

    //Devuelve los datos del usuario si la contraseña es correcta, o null
    public function login($user, $passw)
    {
        $sql = "SELECT id, nombre, rol, passwd FROM usuarios WHERE nombre=?";
        $registro = $this->db->execute_query($sql, [$user])->fetch_assoc();

        if ($registro === null) {
            //Mismo trabajo que con un usuario real, para que el tiempo de respuesta no delate si existe
            password_hash("relleno", PASSWORD_DEFAULT);
            return null;
        }
        return password_verify($passw, $registro["passwd"]) ? $registro : null;
    }

    //Devuelve false si ya existe un usuario con ese nombre
    public function insertar_usuario($nombre, $passw, $telefono, $nacionalidad, $rol)
    {
        $sql = "INSERT INTO usuarios (nombre, passwd, telefono, nacionalidad, rol) VALUES (?,?,?,?,?)";
        $hash = password_hash($passw, PASSWORD_DEFAULT);
        try {
            $this->db->execute_query($sql, [$nombre, $hash, $telefono, $nacionalidad, $rol]);
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) return false; //clave duplicada
            throw $e;
        }
        return true;
    }

    //Sus imágenes se borran en cascada en la base de datos
    public function eliminar_usuario($id)
    {
        $this->db->execute_query("DELETE FROM usuarios WHERE id=?", [$id]);
    }
}
