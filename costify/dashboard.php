<?php

    session_start();


    if(!isset($_SESSION["id_usuario"])) {
        header("Location: login.html");
        exit;
    }

    require_once("config/conexion.php");

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["guardar_proyecto"])) {
        $nombre = trim($_POST["nombre"]);
        $descripcion = trim($_POST["descripcion"]);
        $cliente = trim($_POST["cliente"]);
        $ubicacion = trim($_POST["ubicacion"]);
        $presupuesto_general = trim($_POST["presupuesto_general"] ?? "");

        if(empty($nombre)) {
            $error = "El nombre del proyecto es obligatorio.";
        } else {

            $consulta = $conexion->prepare(
                "INSERT INTO proyecto (id_usuario, nombre, descripcion, cliente, ubicacion, presupuesto_general)
                VALUES (?, ?, ?, ?, ?, ?)
            "
            );
            
            $presupuesto = ($presupuesto_general === "")
                ? null
                : (float) $presupuesto_general;

            $consulta->bind_param(
                "issssd",
                $_SESSION["id_usuario"],
                $nombre,
                $descripcion,
                $cliente,
                $ubicacion,
                $presupuesto
            );

            if ($consulta->execute()) {
                    $id_proyecto = $conexion->insert_id;
                    $mensaje = "Proyecto registrado correctamente";

            } else {
                $error = "No fue posible guardar el proyecto.";
            }

        }
               
    }

    $consulta_nombre = $conexion->prepare(
        "SELECT nombre FROM usuario WHERE id_usuario = ?"
    );

    $consulta_nombre->bind_param(
        "i",
        $_SESSION["id_usuario"]
    );
        
    $consulta_nombre->execute();

    $resultado = $consulta_nombre->get_result();

    $datos_usuario = $resultado->fetch_assoc();
    
    $nombre_usuario = $datos_usuario["nombre"];

    $consulta_proyecto = $conexion->prepare(
        "SELECT * FROM proyecto WHERE id_usuario = ?"
    );

    $consulta_proyecto->bind_param(
        "i",
        $_SESSION["id_usuario"]
    );

    $consulta_proyecto->execute();

    $resultado_proyecto = $consulta_proyecto->get_result();



?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Costify</title>
    <link rel="stylesheet" href="style/dashboard.css">
    <link rel="stylesheet" href="style/modales.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>
    
    <div class="dashboard_container">

        <aside class="sidebar">

            <div class="sidebar_logo">
                <img src="assets/costify_logo_transparente.png" alt="Logo de costify">
            </div>

            <nav class="sidebar_menu">
                <a href="#">
                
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
                <a href="cerrar_sesion.php">

                    <i class="fa-solid fa-right-from-bracket"></i>
                    Cerrar sesión
                
                </a>
            </div>

        </aside>

        <main class="dashboard_main">

        <?php if(isset($mensaje)) { ?>

            <p><?php echo htmlspecialchars($mensaje); ?></p>

        <?php } elseif (isset($error)) { ?>

            <p><?php echo htmlspecialchars($error); ?></p>

        <?php } ?>

        

            <section class="welcome_banner">

                <div class="welcome_content">

                    <span>PLATAFORMA DE GESTIÓN DE COSTOS</span>
                
                    <h1> !Bienvenido, <?php echo htmlspecialchars($nombre_usuario); ?></h1>

                    <p>
                    Gestiona tus proyectos y mantén el control de tus costos
                    </p>

                </div>

            </section>

            <section class="dashboard_indicators">

                <article class="indicator_card indicator_blue">
            
                    <div class="indicator_icon">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>

                    <div class="indicator_info">
                        <h2>0</h2>
                        <h3>Estudios de costos</h3>
                        <p>Registrados</p>
                    </div>

                </article>

                <article class="indicator_card indicator_orange">
            
                    <div class="indicator_icon">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>

                    <div class="indicator_info">
                        <h2>0</h2>
                        <h3>Costos e historial de viajes</h3>
                        <p>Calculados</p>
                    </div>

                </article>

                <article class="indicator_card indicator_green">
            
                    <div class="indicator_icon">
                        <i class="fa-solid fa-chart-column"></i>
                    </div>

                    <div class="indicator_info">
                        <h2>0</h2>
                        <h3>Proyectos activos</h3>
                        <p>En seguimiento</p>
                    </div>

                </article>

                <article class="indicator_card indicator_purple">
            
                    <div class="indicator_icon">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>

                    <div class="indicator_info">
                        <h2>0</h2>
                        <h3>Costo total estimado</h3>
                        <p>Suma de estudios</p>
                    </div>

                </article>

            </section>

            <section class="projects">

                <div class="project_header">

                    <div class="project_title">
                        <h2>Mis proyectos</h2>
                        <p>Consulta el estado de tus proyectos</p>
                    </div>

                    <button type="button" class="btn_new_project">
                        <i class="fa-solid fa-plus"></i>
                        Nuevo proyecto
                    </button>
    
                </div>

                

                <div class="project_table">
                    <table>

                    <thead>

                        <tr>
                            <th>Proyecto</th>
                            <th>Fecha</th>
                            <th>Costo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                         </tr>

                    </thead>
                    

                <tbody>

                    <?php 
                    
                        if ($resultado_proyecto->num_rows > 0) {
                                 while ($datos_proyecto = $resultado_proyecto->fetch_assoc()){

                    ?>

                                    <tr>
                                        <td><?php echo htmlspecialchars($datos_proyecto["nombre"]); ?></td>

                                        <td><?php echo htmlspecialchars($datos_proyecto["fecha_creacion"]); ?></td>

                                        <td>—</td>

                                        <td><?php echo htmlspecialchars($datos_proyecto["estado"]); ?></td>

                                        <td>
                                            <a href="proyectos/ver_proyecto.php?id=<?php echo $datos_proyecto['id_proyecto']; ?>" class="btn_ver">
                                                <i class="fa-solid fa-eye"></i>
                                                Ver
                                            </a>
                                        </td>
                                    </tr>


                    <?php
                                 } 

                                

                      
                        } else {

                        ?>

                            <tr>
                                <td colspan="5">
                                    <div class="empty_projects">
                                        <i class="fa-solid fa-folder-open"></i>
                                        Aún no tienes proyectos registrados
                                    </div>
                                </td>
                            </tr>

                        
                    
                        <?php

                        }

                        ?>

                    

                    
                   
                

                </tbody>

                    
                    

                </table>
                </div>      

                
            </section>

<!-- Modal -->

<div class="modal_overlay" id="modalProyecto">

    <div class="modal_container">

                <div class="modal_header">

                        <div>
                            <h2>Crear proyecto</h2>
                            <p>Registra un nuevo proyecto</p>
                        </div>

                        <button type="button" class="btn_close" id="cerrarModal">
                            <i class="fa-solid fa-xmark"></i>
                        </button>

                </div>


        <form action="" method="POST">

            <div class="form_group">

                <label for="nombre">
                    <i class="fa-solid fa-folder"></i>
                    Nombre del proyecto
                </label>

                <input 
                
                type="text"
                id="nombre"
                name="nombre"
                placeholder="EJ. Remodelación ascensor"
                required
                maxlength="150"
                
                >

                <label for="descripcion">
                    <i class="fa-solid fa-file-lines"></i>
                    Descripción del proyecto
                </label>

                <textarea                 
                id="descripcion"
                name="descripcion"
                placeholder="Describe tu proyecto de manera breve"
                rows="4"    
                maxlength="500"           
                ></textarea> 
                
                <label for="cliente">
                    <i class="fa-solid fa-building"></i>
                    Cliente o empresa
                </label>

                <input 
                
                type="text"
                id="cliente"
                name="cliente"
                placeholder="Nombre del cliente o empresa"
                maxlength="150"  

                >
                
                <label for="ubicacion">
                    <i class="fa-solid fa-location-dot"></i>
                    Ubicación
                </label>

                <input 
                
                type="text"
                id="ubicacion"
                name="ubicacion"
                placeholder="Ej. Bogota, Colombia" 
                maxlength="150"       
                >

                <label for="presupuesto_general">presupuesto general (COP)</label>
                <input

                type="number"
                id="presupuesto_general"
                name="presupuesto_general"
                min="0"
                step="0.01"
                placeholder="Ej. 5000000"

                >
                
            </div>

            <div class="form_actions">


                    <button type="button" class="btn_cancel" id="cancelarModal">
                        Cancelar
                    </button>

                    <button type="submit" name="guardar_proyecto">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Guardar proyecto
                    </button>

            </div>
            

        </form>

    </div>

</div>


        </main>

    </div>

<script src="main/modales.js"></script>

</body>