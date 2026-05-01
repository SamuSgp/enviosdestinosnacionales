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
        $sql = $conexion->query("UPDATE clientes SET Estado = 2 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Clientes/Inicio?A=1";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Clientes/Inicio?A=2";
            header("Location: $nueva_url");
            exit;
        }
    }

    //ACTIVAR
    if ($Tipo == 2) {
        $sql = $conexion->query("UPDATE clientes SET Estado = 1 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Clientes/Inicio?A=3";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Clientes/Inicio?A=4";
            header("Location: $nueva_url");
            exit;
        }
    }

    //CREAR
    if ($Tipo == 3) {
        $Nombre1 = $_POST['Nombre1'];
        $Nombre2 = $_POST['Nombre2'];
        $Apellido1 = $_POST['Apellido1'];
        $Apellido2 = $_POST['Apellido2'];
        $Completo = $Nombre1." ".$Nombre2." ".$Apellido1." ".$Apellido2;
        $Cedula = $_POST['Cedula'];
        $Correo = $_POST['Correo'];
        $Telefono = $_POST['Telefono'];
        $Direccion = $_POST['Direccion'];
        $Estado = 1;

        $sql = $conexion->query("SELECT * FROM clientes WHERE Cedula = ".$Cedula." ");
        $existingID = $sql->fetch_assoc();
        if (!$existingID) {
            $sql = $conexion->query("INSERT INTO clientes (Nombre1 ,Nombre2 ,Apellido1 ,Apellido2 ,Completo ,Cedula ,Correo ,Telefono ,Direccion ,Estado) VALUES ('$Nombre1','$Nombre2','$Apellido1','$Apellido2','$Completo','$Cedula','$Correo','$Telefono','$Direccion','$Estado')");
       
            if (!mysqli_error($conexion)) { 
                $nueva_url = "../Sistema/Clientes/Inicio?A=5";
                header("Location: $nueva_url");
                exit;
            }else{
                $nueva_url = "../Sistema/Clientes/Inicio?A=6";
                header("Location: $nueva_url");
                exit;
            }
        } else {
            $nueva_url = "../Sistema/Clientes/Inicio?A=9";
                header("Location: $nueva_url");
                exit;
        }        
    }

    //Editar
    if ($Tipo == 4) {
        $Nombre1 = $_POST['Nombre1'];
        $Nombre2 = $_POST['Nombre2'];
        $Apellido1 = $_POST['Apellido1'];
        $Apellido2 = $_POST['Apellido2'];
        $Completo = $Nombre1." ".$Nombre2." ".$Apellido1." ".$Apellido2;
        $Cedula = $_POST['Cedula'];
        $Correo = $_POST['Correo'];
        $Telefono = $_POST['Telefono'];
        $Direccion = $_POST['Direccion'];
        $Estado = 1;
        $ID = $_POST['ID'];
       
        $sql = $conexion->query("SELECT ID FROM clientes WHERE Cedula = '$Cedula'");
        $existingID = $sql->fetch_assoc();
    
        if (!$existingID || $existingID['ID'] == $ID) {
            $sql = $conexion->query("UPDATE clientes SET Nombre1 = '$Nombre1', Nombre2 = '$Nombre2', Apellido1 = '$Apellido1', Apellido2 = '$Apellido2', Completo='$Completo', Cedula = '$Cedula', Correo = '$Correo', Telefono = '$Telefono', Direccion = '$Direccion', Estado = '$Estado' WHERE ID = '$ID'");
    
            if (!mysqli_error($conexion)) {
                $nueva_url = "../Sistema/Clientes/Inicio?A=7";
            } else {
                $nueva_url = "../Sistema/Clientes/Inicio?A=8";
            }
        } else {
            $nueva_url = "../Sistema/Clientes/Inicio?A=9";
        }
    
        header("Location: $nueva_url");
        exit;

        
    }
?>