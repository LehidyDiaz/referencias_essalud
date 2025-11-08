<?php
require_once "../../db/conexion.php";

class Usuario {
    public function validarUsuario($usuario) {
        $conexion = new Conexion();
        $db = $conexion->get_conexion();

        $query = "SELECT
                    t.id_trabajador, 
                    u.id_usuario, 
                    u.id_roles, 
                    u.contrasena, 
                    t.nombre_completo,
                    t.dni,
                    r.name AS nombre_roles
                  FROM usuarios u
                  JOIN trabajadores t ON u.id_trabajador = t.id_trabajador
                  JOIN roles r ON u.id_roles = r.id_roles
                  WHERE u.usuario = :usuario AND u.estado = 1 AND u.deshabilitado = 1";

        $stmt = $db->prepare($query);
        $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);

        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: false; 
    }
}

?>

