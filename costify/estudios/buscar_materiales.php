<?php 

    require_once("../config/conexion.php");

    $busqueda = isset($_GET["q"]) ? trim($_GET["q"]) : "";

    $consulta = $conexion->prepare(
        "SELECT id_material, codigo, descripcion, unidad_medida FROM catalogo_material WHERE descripcion LIKE ? LIMIT 10 "
    );

    $termino = "%" . $busqueda . "%";

    $consulta->bind_param(
        "s",
        $termino
    );

    $consulta->execute();

    $resultado = $consulta->get_result();

    $materiales = [];

    while ($material = $resultado->fetch_assoc()) {
        $materiales [] = $material;
    }

    header("Content-Type: application/json; charset=utf8");

    echo json_encode($materiales);

?>