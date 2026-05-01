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
        $sql = $conexion->query("UPDATE usuarios SET Estado = 2 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Usuarios/Inicio?A=1";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Usuarios/Inicio?A=2";
            header("Location: $nueva_url");
            exit;
        }
    }

    //ACTIVAR
    if ($Tipo == 2) {
        $sql = $conexion->query("UPDATE usuarios SET Estado = 1 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Usuarios/Inicio?A=3";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Usuarios/Inicio?A=4";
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
        $Cedula = $_POST['Cedula'];
        $Correo = $_POST['Correo'];
        $Telefono = $_POST['Telefono'];
        $Usuario = $_POST['Usuario'];
        $Clave = md5(md5($Cedula));
        $ID_Sede = $_POST['Sedes'];
        $Estado = 1;
        $Ingreso = 2;

        $sql = $conexion->query("SELECT * FROM usuarios WHERE Cedula = ".$Cedula." ");
        $existingID = $sql->fetch_assoc();
        if (!$existingID) {
            $sql = "INSERT INTO usuarios (ID_Sede ,Usuario ,Nombre1 ,Nombre2 ,Apellido1 ,Apellido2 ,Contrasena ,Cedula ,Correo ,Telefono ,Estado) VALUES ('$ID_Sede','$Usuario','$Nombre1','$Nombre2','$Apellido1','$Apellido2','$Clave','$Cedula','$Correo','$Telefono','$Estado')";
            $conexion->query($sql);
            $sql = $conexion->query("SELECT * FROM usuarios WHERE Cedula = ".$Cedula." ");
            while ($usuario = $sql->fetch_object()) {
                $ID = $usuario->ID;
            }
            $sql = "INSERT INTO permisos (ID_Usuario ,Configuraciones ,Descuentos ,Servicios ,Recogida ,Embalaje ,Convenios ,Ciudades ,Sedes ,Clientes ,Usuarios ,Cancelar ,Despachos ,Dashboard , DespachosCrear, Calculadora , Guias ,Recibidos ,RecibidosCrear ,Entregados ,EntregadosCrear ,InformeDia ,InformeSemana ,InformeMes , InformeAno ,InformeQuiere) 
                    VALUES ('$ID','2','2','2','2','2','2','2','2','2','2','2','2','2','2','2','2','2','2','2','2','2','2','2','2','2',)";
            $conexion->query($sql);
            if (!mysqli_error($conexion)) { 
                $nueva_url = "../Sistema/Usuarios/Inicio?A=5";
                header("Location: $nueva_url");
                exit;
            }else{
                $nueva_url = "../Sistema/Usuarios/Inicio?A=6";
                header("Location: $nueva_url");
                exit;
            }
        }else {
            $nueva_url = "../Sistema/Usuarios/Inicio?A=9";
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
        $Cedula = $_POST['Cedula'];
        $Correo = $_POST['Correo'];
        $Telefono = $_POST['Telefono'];
        $Usuario = $_POST['Usuario'];
        $ID = $_POST['ID'];

        $sql = $conexion->query("SELECT * FROM usuarios WHERE Cedula = ".$Cedula." ");
        $existingID = $sql->fetch_assoc();
        if (!$existingID || $existingID['ID'] == $ID) {
            $sql = $conexion->query("UPDATE usuarios SET Usuario='$Usuario' ,Nombre1='$Nombre1' ,Nombre2='$Nombre2' ,Apellido1='$Apellido1' ,Apellido2='$Apellido2' ,Cedula='$Cedula' ,Correo='$Correo' ,Telefono='$Telefono' WHERE ID='$ID'");
            if (!mysqli_error($conexion)) {
                $nueva_url = "../Sistema/Inicio/Perfil?A=7";
            } else {
                $nueva_url = "../Sistema/Inicio/Perfil?A=8";
            }
        } else {
            $nueva_url = "../Sistema/Inicio/Perfil?A=9";
        }
    
        header("Location: $nueva_url");
        exit;
    }
    //Editar
    if ($Tipo ==5) {
        $ID = $_GET['ID'];
        $Caso = $_GET['Caso'];
        $Estado = $_GET['Estado'];

        switch ($Caso) {
            case '1':
                $Caso = "Configuraciones";
                break;
            case '2':
                $Caso = "Descuentos";
                break;   
            case '3':
                $Caso = "Servicios";
                break;
            case '4':
                $Caso = "Recogida";
                break;  
            case '5':
                $Caso = "Embalaje";
                break;
            case '6':
                $Caso = "Convenios";
                break;   
            case '7':
                $Caso = "Ciudades";
                break;
            case '8':
                $Caso = "Sedes";
                break; 
            case '9':
                $Caso = "Clientes";
                break;
            case '10':
                $Caso = "Usuarios";
                break; 
            case '11':
                $Caso = "Cancelar";
                break;
            case '12':
                $Caso = "Despachos";
                break;   
            case '13':
                $Caso = "Dashboard";
                break;
            case '14':
                $Caso = "DespachosCrear";
                break;  
            case '15':
                $Caso = "Calculadora";
                break;
            case '16':
                $Caso = "Guias";
                break;   
            case '17':
                $Caso = "Recibidos";
                break;
            case '18':
                $Caso = "RecibidosCrear";
                break; 
            case '19':
                $Caso = "Entregados";
                break;
            case '20':
                $Caso = "EntregadosCrear";
                break; 
            case '21':
                $Caso = "InformeDia";
                break;
            case '22':
                $Caso = "InformeSemana";
                break;   
            case '23':
                $Caso = "InformeMes";
                break;
            case '24':
                $Caso = "InformeAno";
                break;  
            case '25':
                $Caso = "InformeQuiere";
                break;
        }
        $sql = "UPDATE permisos SET $Caso=".$Estado." WHERE ID_Usuario='$ID'";
        $conexion->query($sql);
        $nueva_url = "../Sistema/Usuarios/Permisos?ID=".$ID."";
        header("Location: $nueva_url");
        exit;
    }


        //Editar contraseña
        if ($Tipo == 6) {
            $ContraseñaAntigua = $_POST['ContraseñaAntigua'];
            $ContraseñaNueva = $_POST['ContraseñaNueva'];
            $ConfirmarContraseña = $_POST['ConfirmarContraseña'];
            $ID = $_POST['ID'];    

            $sql = $conexion->query("SELECT * FROM usuarios WHERE ID = ".$ID." ");
            while ($usuario = $sql->fetch_object()) {
                $ContraseñaActual = $usuario->Contrasena;
            }

            if (md5(md5($ContraseñaAntigua)) == $ContraseñaActual) {
                if ($ContraseñaNueva == $ConfirmarContraseña) {
                    $ContraseñaNueva = md5(md5($ContraseñaNueva));
                    $sql = $conexion->query("UPDATE usuarios SET Contrasena='$ContraseñaNueva' WHERE ID='$ID'");
                    if (!mysqli_error($conexion)) {
                        $nueva_url = "../Sistema/Inicio/Cambio?A=7";
                    } else {
                        $nueva_url = "../Sistema/Inicio/Cambio?A=8";
                    }
                }
                else {
                    $nueva_url = "../Sistema/Inicio/Cambio?A=8";
                }
            }
            else {
                $nueva_url = "../Sistema/Inicio/Cambio?A=8";
            }
            
                

            header("Location: $nueva_url");
            exit;
        }
?>