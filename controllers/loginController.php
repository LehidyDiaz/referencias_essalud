<?php

require_once '../../models/usuarios.php';

class LoginController {

    public function login() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $usuario = $_POST['usuario'];
            $contrasena = $_POST['contrasena'];

            if (empty($usuario) || empty($contrasena)) {
                header("Location: ../login.php?error=campos_vacios");
                exit();
            }

            $usuarioModel = new Usuario();
            $usuarioData = $usuarioModel->validarUsuario($usuario);

            if ($usuarioData) {
                if (password_verify($contrasena, $usuarioData['contrasena'])) {
                    session_start();
                    $_SESSION['usuario'] = $usuario;
                    $_SESSION['id_usuario'] = $usuarioData['id_usuario'];
                    $_SESSION['id_roles'] = $usuarioData['id_roles'];
                    $_SESSION['nombre_completo'] = $usuarioData['nombre_completo'];
                    $_SESSION['dni'] = $usuarioData['dni'];
                    $_SESSION['id_trabajador'] = $usuarioData['id_trabajador'];
                    $_SESSION['nombre_roles'] = $usuarioData['nombre_roles'];

                    header("Location: ../index.php");
                } else {
                    header("Location: ../login.php?error=usuario_o_contrasena_incorrectos");
                    exit();
                }
            } else {
                header("Location: ../login.php?error=usuario_no_existente");
                exit();
            }
        }
    }
}


?>
