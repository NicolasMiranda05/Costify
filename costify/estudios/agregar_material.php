<?php

    session_start();

    require_once("../config/conexion.php");

    function responder($estado, $mensaje, $codigo) {

        http_response_code($codigo);

        header("Content-Type: application/json; charset=utf-8");

        echo json_encode([
        "estado" => $estado,
        "mensaje" => $mensaje
    ]);

    exit;

    }

    if(!isset($_SESSION["id_usuario"])) {
        responder("error", "No autorizado", 401);
    }

    $id_estudio = $_POST["id_estudio"] ?? null;
    $descripcion = trim($_POST["descripcion"] ?? "");
    $unidad_medida = trim($_POST["unidad_medida"] ?? "");
    
    if(

        !filter_var($id_estudio, FILTER_VALIDATE_INT) ||
        $descripcion === "" ||
        $unidad_medida === ""
        

    ) {
        responder("error", "Datos invalidos", 400);
    }

    $id_usuario = $_SESSION["id_usuario"];

    $consulta = $conexion->prepare(
        "SELECT id_estudio FROM estudio_costo WHERE id_estudio = ? AND id_proyecto IN (SELECT id_proyecto
        FROM proyecto WHERE id_usuario = ?

        )"
    );

    $consulta->bind_param(
        "ii", 
        $id_estudio,
        $id_usuario
    );

    $consulta->execute();

    $resultado = $consulta->get_result();

    if($resultado->num_rows === 0) {

        responder("error", "Estudio no autorizado o inexistente", 403); 

    }

    header("Content-type: application/json; charset=utf-8");

    $insertar = $conexion->prepare(
        "INSERT INTO detalle_material_estudio 
        (id_estudio, id_material, descripcion, unidad_medida)
        VALUES (?, NULL, ?, ?)
        
        "
    );

    if(!$insertar) {
        responder("error", "No se pudo preparar el registro", 500);
    }

    $insertar->bind_param(
        "iss",
        $id_estudio,
        $descripcion,
        $unidad_medida
    );


    if($insertar->execute()) {

        responder("exito", "Material agregado correctamente", 200);


    } else {

        responder("error", "No se pudo agregar el material", 500);

    }        
        

?>