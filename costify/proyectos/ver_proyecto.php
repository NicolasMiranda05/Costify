<?php 

session_start();    



if(!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.html");
    exit;
}

require_once("../config/conexion.php");

$id_proyecto = isset($_GET["id"]) ? (int) $_GET["id"] : 0;


if ($id_proyecto <= 0) {
    header("Location: ../dashboard.php");
    exit;
}

$consulta = $conexion->prepare(
    "SELECT * FROM proyecto WHERE id_proyecto = ? AND id_usuario = ?"
);

$id_usuario = $_SESSION["id_usuario"];

$consulta->bind_param(
    "ii",
    $id_proyecto,
    $id_usuario
);

$consulta->execute();

$resultado = $consulta->get_result();

$proyecto = $resultado->fetch_assoc();

if(empty($proyecto)) {
    header("Location: ../dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["guardar_estudio"])) {
    
    $nombre_estudio = trim($_POST["nombre_estudio"]);

    if(!empty($nombre_estudio)) {

        $consulta = $conexion->prepare(

        "INSERT INTO estudio_costo (id_proyecto, nombre_estudio) VALUES (?, ?)"

        );

        $consulta->bind_param(
            "is",
            $id_proyecto,
            $nombre_estudio
        );

        $consulta->execute();

        header("Location: ver_proyecto.php?id=" . $id_proyecto);
        exit;
    }

}
 
    
    $consulta = $conexion->prepare(
        "SELECT * FROM estudio_costo WHERE id_proyecto = ?"
    );

    $consulta->bind_param(
        "i",
        $id_proyecto
    );

    $consulta->execute();

    $resultado_estudios = $consulta->get_result();


    // barras

    $consulta_barras = $conexion->prepare(
        "SELECT nombre_estudio, costo_total FROM estudio_costo WHERE id_proyecto = ?"
    );

    $consulta_barras->bind_param(
        "i",
        $id_proyecto
    );

    $consulta_barras->execute();
    $resultado_barras = $consulta_barras->get_result();

    $estudios_barras = [];
    $costo_maximo = 0;

    while ($estudio = $resultado_barras->fetch_assoc()) {

        $estudios_barras[] = $estudio;

        if($estudio["costo_total"] > $costo_maximo) {

            $costo_maximo = $estudio["costo_total"];

        }

    }


    // consumo (estudio costo)

    $consulta_consumo = $conexion->prepare(
        "SELECT COALESCE (SUM(costo_total), 0) AS total_consumido
        FROM estudio_costo 
        WHERE id_proyecto = ?
        
        "
    ); 

    $consulta_consumo->bind_param(
        "i",
        $id_proyecto
    );

    $consulta_consumo->execute();

    $resultado_consumo = $consulta_consumo->get_result();
    $datos_consumo = $resultado_consumo->fetch_assoc();

    $total_consumido = $datos_consumo["total_consumido"];

    if ($proyecto["presupuesto_general"] !== NULL) {
        $presupuesto_disponible = $proyecto["presupuesto_general"] - $total_consumido;
    } else {
        $presupuesto_disponible = null;
    }

    $porcentaje_consumido = 0;

    if($proyecto["presupuesto_general"] !== NULL && $proyecto["presupuesto_general"] > 0) {
        $porcentaje_consumido = ($total_consumido / $proyecto["presupuesto_general"]) * 100;
    } 

    $porcentaje_grafica = min($porcentaje_consumido, 100);


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de proyecto | Costifys</title>

    <link rel="stylesheet" href="../style/dashboard.css">
    <link rel="stylesheet" href="../style/proyecto.css">
    <link rel="stylesheet" href="../style/modales.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>



<body>

<div class="dashboard_container">

    <aside class="sidebar">

        <div class="sidebar_logo">
            <img src="../assets/costify_logo_transparente.png" alt="Logo de Costify">
        </div>

        <nav class="sidebar_menu">

            <a href="../dashboard.php">
                <i class="fa-solid fa-house"></i>
                Inicio
            </a>

            <a href="#">
                <i class="fa-solid fa-calculator"></i>
                Estudios de costos
            </a>

            <a href="#">
                <i class="fa-solid fa-truck-fast"></i>
                Costos de viaje
            </a>

            <a href="#">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Historial
            </a>

            <a href="#">
                <i class="fa-solid fa-user"></i>
                Perfil
            </a>

        </nav>

        <div class="sidebar_logout">
            <a href="../cerrar_sesion.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                Cerrar sesión
            </a>
        </div>

    </aside>

    <main class="dashboard_main">

        <div class="proyecto_contenido">

            <h1><?php echo htmlspecialchars($proyecto["nombre"]); ?></h1>

<div class="proyecto_info">

    <div class="info_item">
        <i class="fa-solid fa-user-tie"></i>
        <div>
            <span>Cliente</span>
            <p><?php echo htmlspecialchars($proyecto["cliente"] ?? "Sin especificar"); ?></p>
        </div>
    </div>

    <div class="info_item">
        <i class="fa-solid fa-file-lines"></i>
        <div>
            <span>Descripción</span>
            <p><?php echo htmlspecialchars($proyecto["descripcion"] ?? "Sin descripción"); ?></p>
        </div>
    </div>

    <div class="info_item">
        <i class="fa-solid fa-location-dot"></i>
        <div>
            <span>Ubicación</span>
            <p><?php echo htmlspecialchars($proyecto["ubicacion"] ?? "No especificada"); ?></p>
        </div>
    </div>

    <div class="info_item">
        <i class="fa-solid fa-wallet"></i>
        <div>
            <span>Presupuesto general</span>
            <p>
                <?php if ($proyecto["presupuesto_general"] !== null) { ?>
                    $<?php echo number_format((float)$proyecto["presupuesto_general"], 2, ",", "."); ?> COP
                <?php } else { ?>
                    Pendiente por definir
                <?php } ?>
            </p>
        </div>
    </div>

</div>

    <section class="resumen_presupuesto">

        <h2>Resumen presupuesto</h2>

        <div class="presupuesto_cards">

            <div class="presupuesto_card">

                <span>Presupuesto general</span>
                <h3>
                    
                    <?php 
                
                        echo $proyecto["presupuesto_general"] !== NULL
                        ? "$" . number_format($proyecto["presupuesto_general"], 0, ",", ".") . " COP"
                        : "Por definir";

                    ?>

                </h3>

            </div>

            <div class="presupuesto_card">

                <span>Total consumido</span>
                <h3>
                    
                    <?php 
                
                        echo number_format($total_consumido, 0, ",", "."); ?>  COP

                    

                </h3>

            </div>

            <div class="presupuesto_card">

                <span>Presupuesto disponible</span>
                <h3>

                    <?php 
                
                        echo $presupuesto_disponible !== NULL
                        ? "$" . number_format($presupuesto_disponible, 0, ",", ".") . " COP"
                        : "Por definir";

                    ?>  

                </h3>

            </div>

        </div>

    </section>

    <div class="graficas_presupuesto">

        <div class="grafica_circular">

            <h3>Consumo del presupuesto</h3>
        
                <?php  if($proyecto["presupuesto_general"] !== null && $proyecto["presupuesto_general"] > 0): ?>

            <div class="circulo_presupuesto"
                        style="--porcentaje: <?php echo $porcentaje_grafica; ?>%;">

                <div class="circulo_centro">

                <strong>
                    <?php echo number_format($porcentaje_consumido, 1);?> %
                </strong>
                <span>Consumido</span>
                
                </div>

                

            </div>

            <div class="leyenda_presupuesto">

                <div class="leyenda_item">

                    <span class="color_consumido"></span>
                    <span>Consumido</span>

                </div>

                <div class="leyenda_item">

                    <span class="color_disponible"></span>
                    <span>Disponible</span>

                </div>

            </div>

            <?php else: ?>

            <p class="sin_presupuesto">
                Define el presupuesto general de tu presupuesto.
            </p>    

            <?php endif; ?>


        </div>

        <div class="grafica_barras">

            <h3>Consumo por estudio</h3>

            <div class="contenedor_barras">

            <?php if(count($estudios_barras) > 0): ?>

                <?php foreach ($estudios_barras as $estudio): ?>

                <?php 
                
                    $ancho_barra = $costo_maximo > 0
                    ? ($estudio["costo_total"] / $costo_maximo) * 100
                    : 0;

                ?>

                <div class="barra_item">

                    <div class="barra_info">

                            <span>
                                <?php 
                                
                                    echo htmlspecialchars($estudio["nombre_estudio"]); 

                                ?>
                            </span>

                            <strong>
                                $<?php 
                                
                                    echo number_format($estudio["costo_total"], 0, ",", "."); 

                                ?>
                            </strong>

                    </div>

                    <div class="barra_fondo">

                        <div class="barra_progreso"
                             style="width: <?php echo $ancho_barra; ?>%;">
                        >
                        </div>

                    </div>

                </div>

                <?php endforeach; ?>

                <?php else: ?>

                <p class="sin_estudios">

                    Aún no hay estudios.

                </p>

                <?php endif ?>

            </div>

        </div>

    </div>

    <section class="estudios_proyecto">

    <div class="estudios_header">

            <h2>Estudios de costos</h2>

            <button type="button" class="btn_nuevo_estudio">
                <i class="fa-solid fa-plus"></i>
                Nuevo estudio
            </button>

    </div>


        <table>
                

                    <thead>

                        <tr>

                        <th>ID</th>
                        <th>Nombre del estudio</th>
                        <th>Costo total</th>
                        <th>Acciones</th>

                        </tr>

                    </thead>

                
                

                <tbody>

                <?php if( $resultado_estudios->num_rows > 0) {  ?>

                <?php
                
                while ($datos_estudio = $resultado_estudios -> fetch_assoc()) {

                ?>

                    <tr>

                        <td><?php echo htmlspecialchars($datos_estudio["id_estudio"]);?></td>
                        <td><?php echo htmlspecialchars($datos_estudio["nombre_estudio"]); ?></td>
                        <td><?php echo htmlspecialchars($datos_estudio["costo_total"]);?></td>
                        <td></td>

                    </tr>
                <?php 
                
                }

                ?>

                <?php } else { ?>
            
                <tr>
                    <td colspan="4">
                        Aún no tienes estudios en este proyecto
                    </td>
                </tr>
                    
                
                <?php } ?>


                </tbody>
                
            </table>

    </section>


</div>

            

        </div>

    <div class="modal_overlay" id="modalEstudio">

    <div class="modal_container">

        <div class="modal_header">

            <div>
                <h2>Crear estudio de costos</h2>
                <p>Registra un nuevo estudio para este proyecto</p>
            </div>

            <button type="button" class="btn_close" id="cerrarModalEstudio">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <form action="" method="POST">

            <div class="form_group">

                <label for="nombre_estudio">
                    <i class="fa-solid fa-folder"></i>
                    Nombre del estudio
                </label>

                <input
                    type="text"
                    id="nombre_estudio"
                    name="nombre_estudio"
                    placeholder="Ej. Estudio de costos de instalación"
                    required
                    maxlength="150"
                >

            </div>

            <div class="form_actions">

                <button type="button" class="btn_cancel" id="cancelarModalEstudio">
                    Cancelar
                </button>

                <button type="submit" name="guardar_estudio">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Guardar estudio
                </button>

            </div>

        </form>

    </div>

</div>

    </main>

</div>



    <script src="../main/modales.js"></script>

</body>
</html>