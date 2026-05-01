<?php

date_default_timezone_set('America/Bogota');
    require "../config/Env.php";
    if ($_GET) {
        $Tipo = $_GET['Tipo'];
    }   
    if ($_POST) {
        $Tipo = $_POST['Tipo'];
    }

     //Eliminar
     if ($Tipo == 2) {
        $sql = $conexion->query("UPDATE guias SET Estado = 5 WHERE ID = ".$_GET['ID']."");
        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Guias/Inicio?A=1";
            header("Location: $nueva_url");
            exit;
        }else{
            $nueva_url = "../Sistema/Guias/Inicio?A=2";
            header("Location: $nueva_url");
            exit;
        }
    }

    //CREAR
    if ($Tipo == 3) {
        $ID_Letra = 0;
        $ID_Usuario  = $_POST['ID_Usuario'];
        $ID_Cliente  = $_POST['ID_Cliente'];
        if ($ID_Cliente > 0) {
            $Correo = $_POST['CorreoRemitente'];
            $Direccion = $_POST['DireccionRemitente'];
            $Telefono = $_POST['TelefonoRemitente'];
            $sql = $conexion->query("UPDATE clientes SET Correo = '$Correo', Telefono = '$Telefono', Direccion = '$Direccion' WHERE ID = '$ID_Cliente'");
        }
        $ID_Cliente2 = $_POST['ID_Cliente2'];
        if ($ID_Cliente2 > 0) {
            $Correo = $_POST['CorreoDestinatario'];
            $Direccion = $_POST['DireccionDestinatario'];
            $Telefono = $_POST['TelefonoDestinatario'];
            $sql = $conexion->query("UPDATE clientes SET Correo = '$Correo', Telefono = '$Telefono', Direccion = '$Direccion' WHERE ID = '$ID_Cliente2'");
        }
        $ID_Sede = $_POST['ID_Sede'];
        $ID_Ciudad = $_POST['ID_Ciudad'];
        $ID_Aliado = $_POST['ID_Aliado'];
        $Fecha = $_POST['Fecha'];
        $Descripcion = $_POST['Descripcion'];
        $Peso = $_POST['Peso'];
        $ValorDeclarado = $_POST['ValorDeclarado'];
        $TipoDePago = $_POST['TipoDePago'];
        $Manejo = str_replace('.', '', $_POST['Manejo']);
        $Servicios = $_POST['Servicios'];
        $CosteEnvio = $_POST['CosteEnvio'];
        $Descuento = $_POST['Descuento'];
        $SubTotal = $_POST['SubTotal'];
        $RTFuente = $_POST['RTFuente'];
        $IvaAplicado = $_POST['IvaAplicado'];
        $Cantidad = $_POST['Cantidad'];
        $Iva = $_POST['Iva'];
        $Total = str_replace('.', '', $_POST['Total']); 
        $Total = str_replace(',', '.', $Total); 
        $Total = round($Total);
        $Total = number_format($Total);
        $Total = str_replace(',', '.', $Total); 
        $Estado = 1; 
        $Hora = date('h:i A');
        $EstadoRemitente = $_POST['ValidarRemitente'];
        $EstadoDestinatario = $_POST['ValidarDestinatario'];

        $ID_Embalaje2 =str_replace('.', '', $_POST['Embalaje']);
        $sql =  $conexion->query("SELECT * FROM embalaje WHERE Costo=$ID_Embalaje2");
            while($guias=$sql->fetch_object()){
                $ID_Embalaje = $guias->ID;
            }     
        $ID_Recogida2 = str_replace('.', '', $_POST['Recogida']);
        $sql =  $conexion->query("SELECT * FROM recogida WHERE Costo=$ID_Recogida2");
            while($guias=$sql->fetch_object()){
                $ID_Recogida = $guias->ID;
            }  
        $ID_Servicio2 = str_replace('.', '', $_POST['Compras']);
        $sql =  $conexion->query("SELECT * FROM servicios WHERE Costo=$ID_Servicio2");
            while($guias=$sql->fetch_object()){
                $ID_Servicio = $guias->ID;
            }  
        //SACAR LETRA
        $sql = $conexion->query("SELECT * FROM sedes WHERE ID=$ID_Sede");
        while($sede = $sql->fetch_object()){
            $ID_Letra = $sede->ID_Letra;
        }
        //INSERTAR

        // echo "ID_Letra = ".$ID_Letra."<br>";
        // echo "ID_Usuario = ".$ID_Usuario."<br>";
        // echo "ID_Cliente = ".$ID_Cliente."<br>";
        // echo "ID_Cliente2 = ".$ID_Cliente2."<br>";
        // echo "ID_Sede = ".$ID_Sede."<br>";
        // echo "ID_Ciudad = ".$ID_Ciudad."<br>";
        // echo "ID_Aliado = ".$ID_Aliado."<br>";
        // echo "Fecha = ".$Fecha."<br>";
        // echo "Hora = ".$Hora."<br>";
        // echo "Descripcion = ".$Descripcion."<br>";
        // echo "Peso = ".$Peso."<br>";
        // echo "ValorDeclarado = ".$ValorDeclarado."<br>";
        // echo "TipoDePago = ".$TipoDePago."<br>";
        // echo "Manejo = ".$Manejo."<br>";
        // echo "Servicios = ".$Servicios."<br>";
        // echo "CosteEnvio = ".$CosteEnvio."<br>";
        // echo "Descuento = ".$Descuento."<br>";
        // echo "SubTota = l".$SubTotal."<br>";
        // echo "RTFuente = ".$RTFuente."<br>";
        // echo "IvaAplicado = ".$IvaAplicado."<br>";
        // echo "Iva = ".$Iva."<br>";
        // echo "Total = ".$Total."<br>";
        // echo "Estado = ".$Estado."<br>";
        // echo "Cantidad = ".$Cantidad."<br>";
        // echo "EstadoRemitente = ".$EstadoRemitente."<br>";
        // echo "EstadoDestinatario = ".$EstadoDestinatario."<br>";
        if ($EstadoRemitente == 1) {
            $CompletoRemitente =  $_POST['NombreRemitente'];
            $CedulaRemitente =  $_POST['CedulaRemitente'];
            $TelefonoRemitente =  $_POST['TelefonoRemitente'];
            $DireccionRemitente =  $_POST['DireccionRemitente'];
            $CorreoRemitente =  $_POST['CorreoRemitente'];
            $sql =  $conexion->query("UPDATE clientes SET Completo = '$CompletoRemitente' , Cedula = '$CedulaRemitente' , Telefono = '$TelefonoRemitente' , Direccion = '$DireccionRemitente' , Correo = '$CorreoRemitente' WHERE ID = '$ID_Cliente'");  
        }
        if ($EstadoDestinatario == 1) {
            $NombreDestinatario =  $_POST['NombreDestinatario'];
            $CedulaDestinatario =  $_POST['CedulaDestinatario'];
            $TelefonoDestinatario =  $_POST['TelefonoDestinatario'];
            $DireccionDestinatario =  $_POST['DireccionDestinatario'];
            $CorreoDestinatario =  $_POST['CorreoDestinatario'];
            $sql =  $conexion->query("UPDATE clientes SET Completo = '$NombreDestinatario' , Cedula = '$CedulaDestinatario' , Telefono = '$TelefonoDestinatario' , Direccion = '$DireccionDestinatario' , Correo = '$CorreoDestinatario' WHERE ID = '$ID_Cliente2'");  
        }
        if ($EstadoRemitente == 2) {
            $CompletoRemitente =  $_POST['NombreRemitente'];
            $CedulaRemitente =  $_POST['CedulaRemitente'];
            $TelefonoRemitente =  $_POST['TelefonoRemitente'];
            $DireccionRemitente =  $_POST['DireccionRemitente'];
            $CorreoRemitente =  $_POST['CorreoRemitente'];
            $sql = $conexion->query("INSERT INTO clientes (Completo ,Cedula ,Correo ,Telefono ,Direccion ,Estado) VALUES ('$CompletoRemitente','$CedulaRemitente','$CorreoRemitente','$TelefonoRemitente','$DireccionRemitente','1')");
            $sql = $conexion->query("SELECT * FROM clientes WHERE Cedula ='$CedulaRemitente'");
                while($servicios=$sql->fetch_object()){
                    $ID_Cliente = $servicios->ID; 
                }
            
        }
        if ($EstadoDestinatario == 2) {
            $NombreDestinatario =  $_POST['NombreDestinatario'];
            $CedulaDestinatario =  $_POST['CedulaDestinatario'];
            $TelefonoDestinatario =  $_POST['TelefonoDestinatario'];
            $DireccionDestinatario =  $_POST['DireccionDestinatario'];
            $CorreoDestinatario =  $_POST['CorreoDestinatario'];
            $sql = $conexion->query("INSERT INTO clientes (Completo ,Cedula ,Correo ,Telefono ,Direccion ,Estado) VALUES ('$NombreDestinatario','$CedulaDestinatario','$CorreoDestinatario','$TelefonoDestinatario','$DireccionDestinatario','1')");
            $sql = $conexion->query("SELECT * FROM clientes WHERE Cedula ='$CedulaDestinatario'");
                while($servicios=$sql->fetch_object()){
                    $ID_Cliente2 = $servicios->ID; 
                }
        }
        $sql = "INSERT INTO guias (ID_Letra, ID_Usuario, ID_Cliente, ID_Cliente2, ID_Sede, ID_Ciudad, ID_Aliado, Fecha, Hora, Descripcion, Peso, ValorDeclarado, TipoDePago, Manejo, Servicios, CosteEnvio, Descuento, SubTotal, RTFuente, IvaAplicado, Iva, Total, Estado, Cantidad) 
        VALUES ('$ID_Letra', '$ID_Usuario', '$ID_Cliente', '$ID_Cliente2', '$ID_Sede', '$ID_Ciudad', '$ID_Aliado', '$Fecha', '$Hora', '$Descripcion', '$Peso', '$ValorDeclarado', '$TipoDePago', '$Manejo', '$Servicios', '$CosteEnvio', '$Descuento', '$SubTotal', '$RTFuente', '$IvaAplicado', '$Iva', '$Total', '$Estado', '$Cantidad')";
        // echo $sql;
        $conexion->query($sql);
        $sql =  $conexion->query("SELECT * FROM guias");
            while($guias=$sql->fetch_object()){
                $ID_Guia = $guias->ID;
            }       
             $Token = md5($ID_Usuario);
            $sql =  $conexion->query("DELETE FROM embalaje_temp WHERE Token = '".$Token."'");
            $sql =  $conexion->query("DELETE FROM compra_temp WHERE Token = '".$Token."'");
            $sql =  $conexion->query("DELETE FROM despachos_temp WHERE Token = '".$Token."'");
            if ($ID_Servicio > 0) {
                $sql =  $conexion->query("INSERT INTO detallesguias (ID_Guia, ID_Servicio, Tipo) VALUES ('$ID_Guia', '$ID_Servicio', '1')");
            }
            if ($ID_Embalaje > 0) {
                $sql =  $conexion->query("INSERT INTO detallesguias (ID_Guia, ID_Embalaje, Tipo) VALUES ('$ID_Guia', '$ID_Embalaje', '2')");

            }
            if ($ID_Recogida > 0) {
                $sql =  $conexion->query("INSERT INTO detallesguias (ID_Guia, ID_Recogida, Tipo) VALUES ('$ID_Guia', '$ID_Recogida', '3')");

            }
            




        if (!mysqli_error($conexion)) { 
            $nueva_url = "../Sistema/Guias/Inicio?A=5";
            header("Location: $nueva_url");
            exit;
        } else {
            $nueva_url = "../Sistema/Guias/Inicio?A=6";
            header("Location: $nueva_url");
            exit;
        }
    }
?>