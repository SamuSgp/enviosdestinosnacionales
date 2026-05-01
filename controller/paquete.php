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
        $sql = $conexion->query("UPDATE paquete SET Estado = 2 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Configuraciones/Paquetes?A=1";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Configuraciones/Paquetes?A=2";
            header("Location: $nueva_url");
            exit;
        }
    }

    //ACTIVAR
    if ($Tipo == 2) {
        $sql = $conexion->query("UPDATE servicios SET Estado = 1 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Configuraciones/Paquetes?A=3";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Configuraciones/Paquetes?A=4";
            header("Location: $nueva_url");
            exit;
        }
    }

    //CREAR
    if ($Tipo == 3) {
        $PrecioK = $_POST['PrecioK'];
        $PrecioP = $_POST['PrecioP'];        
        $Creado = $_POST['Creador'];
        $Estado = 1;

            $sql = $conexion->query("INSERT INTO paquete (ID_Usuario ,PrecioInicial ,PrecioMas ,Estado) VALUES ('$Creado','$PrecioK','$PrecioP','$Estado')");
            if (!mysqli_error($conexion)) { 
                $nueva_url = "../Sistema/Configuraciones/Paquetes?A=5";
                header("Location: $nueva_url");
                exit;
            }else{
                $nueva_url = "../Sistema/Configuraciones/Paquetes?A=6";
                header("Location: $nueva_url");
                exit;
            }        
    }
?>