<?php
    require "../config/Env.php";
    session_start();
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
        $sql = $conexion->query("DELETE FROM despachos_temp WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Despachos/Nuevo";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Despachos/Nuevo";
            header("Location: $nueva_url");
            exit;
        }
    }

    //CREAR
    if ($Tipo == 3) {
        $Token = $_GET['Token'];
        $Estado = 1;
        date_default_timezone_set("America/Bogota");
        $Fecha = date("d-m-Y");
        $ID_Usuario = $_SESSION['id'];
        $Cantidad = 0;

        $sql = $conexion->query("SELECT * FROM usuarios WHERE ID = $ID_Usuario ");
            while($servicios=$sql->fetch_object()){
                $ID_Sede = $servicios->ID_Sede;
            }        

        $sql = $conexion->query("SELECT * FROM despachos_temp WHERE Token = '$Token' ");
            while($servicios=$sql->fetch_object()){
                $Cantidad = $Cantidad+1;                
                $sql2 = $conexion->query("UPDATE guias SET Estado = ".$servicios->Estado." WHERE ID=".$servicios->ID_Guia."");
            }  

        $sql = $conexion->query("INSERT INTO despachos (Fecha ,ID_Usuario ,ID_Sede ,Cantidad ,Estado) VALUES ('$Fecha','$ID_Usuario','$ID_Sede','$Cantidad','$Estado')");
            $sql = $conexion->query("SELECT * FROM despachos");
            while($servicios=$sql->fetch_object()){
                $ID_Despacho = $servicios->ID;
            }            
            $sql2 = $conexion->query("SELECT * FROM despachos_temp WHERE Token = '$Token' ");
            while($servicios=$sql2->fetch_object()){
                $sql = $conexion->query("INSERT INTO despachos_items (ID_Despacho,ID_Guia, Estado) VALUES ('$ID_Despacho','$servicios->ID_Guia', '$servicios->Estado')");
            }  
            
            $sql = $conexion->query("DELETE FROM despachos_temp WHERE Token = '$Token'");
                if (!mysqli_error($conexion)) { 
                    $nueva_url = "../Sistema/Despachos/Inicio?A=5";
                    header("Location: $nueva_url");
                    exit;
                }else{
                    $nueva_url = "../Sistema/Despachos/Inicio?A=6";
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