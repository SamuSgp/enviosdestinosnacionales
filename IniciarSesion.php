<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Envíos Destinos Nacionales | Iniciar sesión</title>
    <link rel="stylesheet" href="css/master.css">
    <link rel="icon" type="image/x-icon" href="img/Logos/Logo1.png">    
  </head>
  <body>

    <div class="login-box">
      <img src="img/logo.png" class="avatar" alt="Avatar Image">
      <h1>Iniciar sesión</h1>
      <form action="controller/login.php" method="POST">
        <!-- USERNAME INPUT -->
        <label for="username">Usuario</label>
        <input type="text" placeholder="Ingrese su usuario" name="usuario">
        <!-- PASSWORD INPUT -->
        <label for="password">Contraseña</label>
        <input type="password" placeholder="Ingrese su contraseña" name="contrasena">
        <input type="submit" value="Iniciar sesión">
      </form>
    </div>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <?php
      if ($_GET) {
        $Alerta = $_GET['A'];
        if ($Alerta == 1) {
          echo "
          <script>
            Swal.fire({
              title: 'Error!',
              text: 'El usuario o contraseña son incorrectos.',
              icon: 'error',
              confirmButtonText: 'Continuar.'
            })
          </script>
          ";
        }
        if ($Alerta == 2) {
          echo "
          <script>
            Swal.fire({
              title: 'Error!',
              text: 'Debes iniciar sesión primero.',
              icon: 'error',
              confirmButtonText: 'Continuar.'
            })
          </script>
          ";
        }
        if ($Alerta == 3) {
          echo "
          <script>
            Swal.fire({
              title: 'Vuelve pronto!',
              text: 'Sesión cerrada correctamente.',
              icon: 'success',
              confirmButtonText: 'Continuar.'
            })
          </script>
          ";
        }
      }
    ?>
<?php
// Conecta a la base de datos (reemplaza con tus propios datos)
include "config/Env.php";

// Configura la zona horaria a Bogotá
date_default_timezone_set('America/Bogota');
// Obtiene la fecha actual
$fechaActual = new DateTime();


$DIA = date("d");
$MES = date("m");
$ANO = date("Y");

$Fecha = date("d-m-Y");

// Verifica si es un nuevo día

$ValidarDia = 1;
$sql = $conexion->query("SELECT * FROM informes WHERE Fecha='".$Fecha."'");
while($descuentos=$sql->fetch_object()){
    $ValidarDia = $ValidarDia - 1;
  }
  
if ($ValidarDia == 1) {
  $sql = "INSERT INTO informes (Fecha, FechaFin ,Tipo) VALUES ('$Fecha','$Fecha','1')";
  $conexion->query($sql);
}


// Verifica si es una nueva semana (suponiendo que la semana comienza el lunes)
if ($fechaActual->format('N') == 1) {
    // Calcula el número de días hasta el final de la semana
    $dias_hasta_el_final = 7 - $fechaActual->format('N');

    // Obtiene la fecha actual
    $fecha_actual = new DateTime();

    // Añade el número de días hasta el final de la semana
    $fecha_final_semana = $fecha_actual->modify("+$dias_hasta_el_final days");

    $FechaFin = $fecha_final_semana->format('d-m-Y');
    // Realiza la inserción semanal en la base de datos
    $sql = "INSERT INTO informes (Fecha, FechaFin ,Tipo) VALUES ('$Fecha','$FechaFin','2')";
    $conexion->query($sql);
}

// Verifica si es un nuevo mes
if ($fechaActual->format('d') == '01') {
    $ultimo_dia_mes = new DateTime($fechaActual->format('Y-m-t'));
    $FechaFin = $ultimo_dia_mes->format('d-m-Y');
    // Realiza la inserción mensual en la base de datos
    $sql = "INSERT INTO informes (Fecha, FechaFin ,Tipo) VALUES ('$Fecha','$FechaFin','3')";
    $conexion->query($sql);
}

// Verifica si es un nuevo año
if ($fechaActual->format('m-d') == '01-01') {
    $ultimo_dia_anio = new DateTime($fechaActual->format('Y-12-31'));
    $FechaFin = $ultimo_dia_anio->format('d-m-Y');
    // Realiza la inserción anual en la base de datos
    $sql = "INSERT INTO informes (Fecha, FechaFin ,Tipo) VALUES ('$Fecha','$FechaFin','4')";
    $conexion->query($sql);
}

// Cierra la conexión a la base de datos
$conexion->close();
?>


  </body>
</html>