<?php

    session_start();

    if(!isset($_SESSION["id_usuario"])) {
        header("Location: ../login.html");
        exit;
    }

    require_once("../config/conexion.php");


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear proyecto | Costify</title>
    <link rel="stylesheet" href="../style/crear_proyecto.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    
    <main class="create_project">

        <div class="form_header">
            <h1>Crear nuevo proyecto</h1>
            <p>Registra un nuevo proyecto</p>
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
                >
                
            </div>

            <div class="form_actions">

                <a href="../dashboard.php" class="btn_cancel">
                    Cancelar
                </a>

                <button type="submit" name="guardar_proyecto">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Guardar proyecto
                </button>

            </div>
            

        </form>

    </main>


</body>
</html>