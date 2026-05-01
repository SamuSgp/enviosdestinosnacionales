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
        $sql = $conexion->query("UPDATE embalaje SET Estado = 2 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Embalaje/Inicio?A=1";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Embalaje/Inicio?A=2";
            header("Location: $nueva_url");
            exit;
        }
    }

    //ACTIVAR
    if ($Tipo == 2) {
        $sql = $conexion->query("UPDATE embalaje SET Estado = 1 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Embalaje/Inicio?A=3";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Embalaje/Inicio?A=4";
            header("Location: $nueva_url");
            exit;
        }
    }

    //CREAR
    if ($Tipo == 3) {
        $Creado = $_POST['Creador'];
        $Nombre = $_POST['Nombre'];
        $Valor = $_POST['Valor'];
        $Estado = 1;

        $sql = $conexion->query("SELECT * FROM embalaje WHERE Nombre = '$Nombre'");
        $existingID = $sql->fetch_assoc();
        if (!$existingID) {

            $sql = $conexion->query("INSERT INTO embalaje (ID_Usuario ,Nombre , Costo,Estado) VALUES ('$Creado','$Nombre', '$Valor','$Estado')");
            if (!mysqli_error($conexion)) { 
                $nueva_url = "../Sistema/Embalaje/Inicio?A=5";
                header("Location: $nueva_url");
                exit;
            }else{
                $nueva_url = "../Sistema/Embalaje/Inicio?A=6";
                header("Location: $nueva_url");
                exit;
            }
        }else {
            $nueva_url = "../Sistema/Embalaje/Inicio?A=7";
            header("Location: $nueva_url");
            exit;
        }  
    }
?>