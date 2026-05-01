<?php
    require "../config/Env.php";

    $Usuario = $_POST['usuario'];
    $Contrasena = md5(md5($_POST['contrasena']));

    $Validar = 0;

    $sql = $conexion->query("SELECT * FROM usuarios WHERE Contrasena ='".$Contrasena."' AND Usuario ='".$Usuario."' AND Estado = 1");
        while($usuarios=$sql->fetch_object()){
            $Validar = $Validar + 1;
            $ID = $usuarios->ID;
        }
    if($Validar > 0){
        session_start();        
        $_SESSION['id'] = $ID;
        $nueva_url = "../Sistema/Inicio/Menu";
        header("Location: $nueva_url");
        exit;
    }else {
        $nueva_url = "../IniciarSesion?A=1";
        header("Location: $nueva_url");
        exit;
    }
?>