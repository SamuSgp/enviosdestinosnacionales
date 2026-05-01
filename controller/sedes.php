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
        $sql = $conexion->query("UPDATE sedes SET Estado = 2 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Sedes/Inicio?A=1";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Sedes/Inicio?A=2";
            header("Location: $nueva_url");
            exit;
        }
    }

    //ACTIVAR
    if ($Tipo == 2) {
        $sql = $conexion->query("UPDATE sedes SET Estado = 1 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Sedes/Inicio?A=3";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Sedes/Inicio?A=4";
            header("Location: $nueva_url");
            exit;
        }
    }

    //CREAR
    if ($Tipo == 3) {
        $ID_Letra = $_POST['Letra'];
        $ID_Ciudad = $_POST['Ciudad'];
        $ID_Departamento = $_POST['Departamento'];
        $Nombre = $_POST['Nombre'];
        $Direccion = $_POST['Direccion'];
        $Telefono  = $_POST['Telefono'];
        $Estado = 1;

        $sql = $conexion->query("INSERT INTO sedes (ID_Letra ,ID_Ciudad ,ID_Departamento ,Nombre ,Direccion ,Telefono ,Estado) VALUES ('$ID_Letra','$ID_Ciudad','$ID_Departamento','$Nombre','$Direccion','$Telefono','$Estado')");
        $sql = $conexion->query("UPDATE letras SET Estado = 2 WHERE ID = ".$ID_Letra."");
        
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Sedes/Inicio?A=5";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Sedes/Inicio?A=6";
            header("Location: $nueva_url");
            exit;
        }
    }

    //Editar
    if ($Tipo == 4) {
        $ID_Letra = $_POST['Letra'];
        $ID_Ciudad = $_POST['Ciudad'];
        $ID_Departamento = $_POST['Departamento'];
        $Nombre = $_POST['Nombre'];
        $Direccion = $_POST['Direccion'];
        $Telefono  = $_POST['Telefono'];
        $Estado = 1;
        $ID = $_POST['ID'];

        $sql = $conexion->query("UPDATE sedes SET ID_Letra = '$ID_Letra' ,ID_Ciudad = '$ID_Ciudad',ID_Departamento = '$ID_Departamento' ,Nombre = '$Nombre',Direccion = '$Direccion' ,Telefono = '$Telefono' ,Estado = '$Estado' WHERE ID='$ID'");
        echo $sql;
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Sedes/Inicio?A=7";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Sedes/Inicio?A=8";
            header("Location: $nueva_url");
            exit;
        }
    }
?>