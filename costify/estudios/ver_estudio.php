<?php

    session_start();

    if(!isset($_SESSION["id_usuario"])) {
        header("Location: ../login.html");
        exit;
    }

    require_once("../config/conexion.php");

    $id_estudio = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

    if($id_estudio <= 0) {
        header("Location: ../dashboard.php");
        exit;
    }

    $id_usuario = $_SESSION["id_usuario"];

    $consulta = $conexion->prepare(
        "SELECT estudio_costo. *, proyecto.nombre AS nombre_proyecto, proyecto.presupuesto_general
        FROM estudio_costo INNER JOIN proyecto ON estudio_costo.id_proyecto = proyecto.id_proyecto WHERE estudio_costo.id_Estudio = ? AND proyecto.id_usuario = ?"

    );

    $consulta->bind_param(

        "ii",
        $id_estudio,
        $id_usuario 
    );

    $consulta->execute();

    $resultado = $consulta->get_result();
    $estudio = $resultado->fetch_assoc();

    

    if(empty($estudio)) {
        header("Location: ../dashboard.php");
        exit;
    }

    $consulta_materiales = $conexion->prepare(

        "SELECT id_detalle, descripcion, unidad_medida, cantidad, precio_unitario, total FROM
        detalle_material_estudio WHERE id_estudio = ? ORDER BY id_detalle DESC"

    );

    $consulta_materiales->bind_param(
        "i",
        $id_estudio
    );

    $consulta_materiales->execute();

    $resultado_materiales = $consulta_materiales->get_result();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudio de costos | Costify </title>
    <link rel="stylesheet" href="../style/dashboard.css">
    <link rel="stylesheet" href="../style/proyecto.css">



</head>
<body>


    <main class="contenido_estudio">

        <header class="encabezado_estudio">

            <div>

                <h1>
                    <?php echo htmlspecialchars($estudio["nombre_estudio"]); ?>
                </h1>

                <p>
                    Proyecto:
                    <?php echo htmlspecialchars($estudio["nombre_proyecto"]); ?>
                </p>

            </div>

        </header>

        <section class="resumen_estudio">

            <div class="tarjeta_resumen">

                <p class="fecha_estudio">

                Creado el:

                <?php 
                
                    echo date("d/m/Y", strtotime($estudio["fecha_creacion"]));

                ?>

                </p>

            </div>

            <div class="tarjeta_resumen">

            <span>Presupuesto general del proyecto</span>


            <h2>

                <?php

                    echo $estudio["presupuesto_general"] !== NULL 
                    ? "$" . number_format($estudio["presupuesto_general"], 0, ",", ".") . " COP"
                    : "Por definir";

                ?>

            </h2>
                

            </div>

            <div class="tarjeta_resumen">

                <span>Costo total del estudio</span>

                <h2>

                $<?php 
                
                    echo number_format($estudio["costo_total"], 0, ",", "."); ?> COP

                </h2>


            </div>

        </section>

        <section class="modulo_estudio">

            <div class="encabezado_modulo">

                <h2>Materiales</h2>
                <p>Busca y agrega materiales a este estudio.</p>

            </div>

            <div class="buscador_materiales">

                <label for="buscar_material">Buscar material</label>

                <input 
                
                type="text"
                id="buscar_material"
                data-id-estudio="<?php echo (int)$id_estudio; ?>"
                placeholder="Escribe el nombre o descripción del material"
                autocomplete="off"
                
                
                >

                <div id="resultados_materiales">
                    
                    

                </div>

            </div>

        </section>

        <div class="tabla_materiales">

            <h3>Materiales agregados</h3>

            <table>

                <thead>

                    <th>Descripcion</th>
                    <th>Unidad</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Total</th>
                    <th>Acciones</th>

                </thead>

                <tbody id="tabla_materiales">

                    <?php while($material = $resultado_materiales->fetch_assoc()) { ?>

                        <tr>
                            <td><?php echo htmlspecialchars($material["descripcion"]); ?></td>
                            <td><?php echo htmlspecialchars($material["unidad_medida"]); ?></td>
                            <td>
                                <input 
                                    type="number"
                                    class="cantidad_material"
                                    value="<?php echo $material["cantidad"]; ?>"
                                    min="0"
                                    step="0.001"
                                >
                            </td>
                            <td>
                                <input 
                                    type="number"
                                    class="precio_material"
                                    value="<?php echo $material["precio_unitario"]; ?>"
                                    min="0"
                                    step="0.01"
                                >
                            </td>
                            <td><?php echo number_format($material["total"], 2, ",", ".");    ?></td>
                        </tr>


                    <?php } ?>

                </tbody>

            </table>

        </div>

        

    </main>

    
<script src="../main/buscar_materiales.js"></script>

</body>

    

</html>