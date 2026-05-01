<?php
    require "../config/Env.php";
    if ($_GET) {
        $Tipo = $_GET['Tipo'];
    }   
    if ($_POST) {
        $Tipo = $_POST['Tipo'];
    }
    //Eliminar
    if ($Tipo == 1) {
        $sql = $conexion->query("UPDATE ciudades SET Estado = 2 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/ciudades/Inicio?A=1";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/ciudades/Inicio?A=2";
            header("Location: $nueva_url");
            exit;
        }
    }

    //ACTIVAR
    if ($Tipo == 2) {
        $sql = $conexion->query("UPDATE ciudades SET Estado = 1 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/ciudades/Inicio?A=3";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/ciudades/Inicio?A=4";
            header("Location: $nueva_url");
            exit;
        }
    }

    //CREAR
    if ($Tipo == 3) {
        $Nombre = $_POST['Nombre'];
        $Origen = $_POST['Origen'];
        $Destino = $_POST['Destino'];
        $Pasajes = $_POST['Pasajes'];
        $Estado = 1;

        $sql = $conexion->query("SELECT * FROM ciudades WHERE Nombre = '$Nombre'");
        $existingID = $sql->fetch_assoc();
        if (!$existingID) {
            $sql = $conexion->query("INSERT INTO ciudades (Nombre ,Origen ,Destino ,Pasajes ,Estado) VALUES ('$Nombre','$Origen','$Destino','$Pasajes','$Estado')");
                if (!mysqli_error($conexion)) { 
                    $nueva_url = "../Sistema/Ciudades/Inicio?A=5";
                    header("Location: $nueva_url");
                    exit;
                }else{
                    $nueva_url = "../Sistema/Ciudades/Inicio?A=6";
                    header("Location: $nueva_url");
                    exit;
                }
        }else {
            $nueva_url = "../Sistema/Ciudades/Inicio?A=19";
            header("Location: $nueva_url");
            exit;
        }     
    }

    //Eliminar origen
    if ($Tipo == 4) {
        $sql = $conexion->query("UPDATE ciudades SET Origen = 2 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/ciudades/Inicio?A=7";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/ciudades/Inicio?A=8";
            header("Location: $nueva_url");
            exit;
        }
    }

    //ACTIVAR origen
    if ($Tipo == 5) {
        $sql = $conexion->query("UPDATE ciudades SET Origen = 1 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/ciudades/Inicio?A=9";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/ciudades/Inicio?A=10";
            header("Location: $nueva_url");
            exit;
        }
    }

    //Eliminar destino
    if ($Tipo == 6) {
        $sql = $conexion->query("UPDATE ciudades SET Destino = 2 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/ciudades/Inicio?A=11";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/ciudades/Inicio?A=12";
            header("Location: $nueva_url");
            exit;
        }
    }

    //ACTIVAR destino
    if ($Tipo == 7) {
        $sql = $conexion->query("UPDATE ciudades SET Destino = 1 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/ciudades/Inicio?A=13";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/ciudades/Inicio?A=14";
            header("Location: $nueva_url");
            exit;
        }
    }

     //Eliminar pasajes
     if ($Tipo == 8) {
        $sql = $conexion->query("UPDATE ciudades SET Pasajes = 2 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/ciudades/Inicio?A=15";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/ciudades/Inicio?A=16";
            header("Location: $nueva_url");
            exit;
        }
    }

    //ACTIVAR pasajes
    if ($Tipo == 9) {
        $sql = $conexion->query("UPDATE ciudades SET Pasajes = 1 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/ciudades/Inicio?A=17";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/ciudades/Inicio?A=18";
            header("Location: $nueva_url");
            exit;
        }
    }
?>