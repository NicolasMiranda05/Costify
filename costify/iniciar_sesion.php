<?php

session_start();

require_once "config/conexion.php";

if($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = $_POST["correo"];
    $contrasena = $_POST["contrasena"];

    $buscar_correo = $conexion->prepare(
        "SELECT id_usuario, correo, contrasena_hash
         FROM usuario WHERE correo = ?"
    );

    $buscar_correo->bind_param("s", $correo);
    $buscar_correo->execute();

    $resultado = $buscar_correo->get_result();


    if ($resultado->num_rows === 0) {
        echo "El correo no está registrado";
        exit;
    }

    $usuario = $resultado->fetch_assoc();

    if (!password_verify($contrasena, $usuario["contrasena_hash"])) {
        echo "Contraseña incorrecta";
        exit;
    }

    $_SESSION ["id_usuario"] = $usuario["id_usuario"];

    header("Location: dashboard.php");
    exit;

}
  

?>