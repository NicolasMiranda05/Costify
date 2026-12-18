<?php

    require_once "config/conexion.php";

    if ($_SERVER ["REQUEST_METHOD"] === "POST") {

        $nombre = $_POST ["nombre"];
        $correo = $_POST["correo"];
        $telefono = $_POST["telefono"];
        $empresa = $_POST["empresa"];
        $contrasena = $_POST["contrasena"];
        $confirmar_contrasena = $_POST["confirmar_contrasena"];

        // quitar espacios sobrantes 

        $nombre = trim($nombre);
        $correo = trim($correo);
        $telefono = trim($telefono);
        $empresa = trim($empresa);
        


        if (empty($nombre)) {
            echo "El nombre es obligatorio";
            exit;
        }

        if (empty($correo)) {
            echo "Tu correo es obligatorio";
            exit;
        }

        if (empty($telefono)) {
            echo "Tu contacto es obligatorio";
            exit;
        }

        if (empty($contrasena) || empty($confirmar_contrasena)) {
            echo "Debes diligenciar una contraseña";
            exit;
        }

    // Comprobar correo

        if (filter_var($correo, FILTER_VALIDATE_EMAIL) === false) {
            echo "El correo no es valido";
            exit;
        }

    // Comprobar longitud de la contraseña

        if (strlen($contrasena) < 8) {
            echo "La contraseña debe tener minimo 8 caracteres";
            exit;
        } 


    // Validacion de contraseñas (compararlas)
    
        $confirmacion_contrasena = ($contrasena === $confirmar_contrasena);

        if (!$confirmacion_contrasena)   {
            echo "Las contraseñas no coinciden";
            exit;
        }

    //Seguridad de contraseña

    $contrasena_segura = password_hash($contrasena, PASSWORD_DEFAULT);

    //echo "¡Datos recibidos y validados correctamente!";

    

    // consultas y validaciones SQL del post


    $consulta = $conexion->prepare (
        "SELECT id_usuario FROM usuario WHERE correo = ?"
    );

    if(!$consulta) {
        die("Error al preparar la consulta");

    }

    $consulta->bind_param("s", $correo);

    if (!$consulta->execute()) {
        die("Error al ejecutar la consulta");
    }

    $resultado = $consulta->get_result();

    if ($resultado->num_rows > 0) {
        echo "Este correo ya está registrado";
        exit;
    }

    //Detener el registro PHP y limpiarlo

    $consulta->close();

    //Crear usuario en la SQL

    $consulta_insertar = $conexion->prepare(
        "INSERT INTO usuario (nombre, correo, telefono, empresa, contrasena_hash)
        VALUES (?, ?, ?, ?, ?)"
    );

    if(!$consulta_insertar) {
        die("Error al preparar el registro");
    }

    $consulta_insertar->bind_param( 
        
    "sssss",
    $nombre,
    $correo,
    $telefono,
    $empresa,
    $contrasena_segura

    );

    if ($consulta_insertar->execute()) {
        echo "Usuario registrado correctamente";
    } else {
        echo "No se pudo registrar al usuario";
    }

    $consulta_insertar->close();

    }


?>