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
        $sql = $conexion->query("UPDATE aliados SET Estado = 2 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Convenios/Inicio?A=1";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Convenios/Inicio?A=2";
            header("Location: $nueva_url");
            exit;
        }
    }

    //ACTIVAR
    if ($Tipo == 2) {
        $sql = $conexion->query("UPDATE aliados SET Estado = 1 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Convenios/Inicio?A=3";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Convenios/Inicio?A=4";
            header("Location: $nueva_url");
            exit;
        }
    }

    //CREAR
    if ($Tipo == 3) {
        $Creado = $_POST['Creador'];
        $Nombre = $_POST['Nombre'];
        $Foto = $_FILES['Foto'];
        $nuevo_nombre = 'convenios_'.$Nombre.".png";
        $nombre_temporal = $_FILES['Foto']['tmp_name'];
        $directorio_destino = '../upload/';
        $ruta_destino = $directorio_destino . $nuevo_nombre;
        move_uploaded_file($nombre_temporal, $ruta_destino);
        $Estado = 1;

        $sql = $conexion->query("SELECT * FROM aliados WHERE Nombre = '$Nombre'");
        $existingID = $sql->fetch_assoc();
            if (!$existingID) {
            $sql = $conexion->query("INSERT INTO aliados (ID_Usuario ,Nombre ,Foto ,Estado) VALUES ('$Creado','$Nombre','$nuevo_nombre','$Estado')");
            if (!mysqli_error($conexion)) { 
                $nueva_url = "../Sistema/Convenios/Inicio?A=5";
                header("Location: $nueva_url");
                exit;
            }else{
                $nueva_url = "../Sistema/Convenios/Inicio?A=6";
                header("Location: $nueva_url");
                exit;
            }
        }else {
            $nueva_url = "../Sistema/Convenios/Inicio?A=7";
            header("Location: $nueva_url");
            exit;
        }  
    }
?>