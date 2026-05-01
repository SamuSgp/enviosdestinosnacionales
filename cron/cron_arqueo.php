<?php
// ============================================================
// Guarda el arqueo del día ANTERIOR y lo registra en la tabla `arqueo`.
// ============================================================

// Conexión local
$HOST = 'localhost';
$USER = 'root';       
$PASS = '';          
$DATA = 'u714961289_edn';

//Prod
//$USER = 'u714961289_sistema';  // ← ya está en tu config
//$PASS = '!kL#&m6&0J';         // ← ya está en tu config
//$DATA = 'u714961289_edn';      // ← ya está en tu config

$conexion = @mysqli_connect($HOST, $USER, $PASS, $DATA);
if (!$conexion) {
    die("Error de conexion: " . mysqli_connect_error());
}

// Zona horaria Colombia
date_default_timezone_set('America/Bogota');

// La fecha que vamos a guardar
//$Fecha = date("d-m-Y", strtotime('yesterday'));

//Para pruebas
$Fecha = date("d-m-Y"); 

// Obtener todos los usuarios que tienen guías ese día
$sqlUsuarios = $conexion->query("SELECT DISTINCT ID_Usuario FROM guias WHERE Fecha = '$Fecha'");

if ($sqlUsuarios->num_rows == 0) {
    echo "[$Fecha] No hay guias para archivar.\n";
    exit;
}

while ($row = $sqlUsuarios->fetch_object()) {
    $ID_Usuario = $row->ID_Usuario;

    // Verificar si ya existe arqueo para este usuario y fecha (evitar duplicados)
    $existe = $conexion->query("SELECT ID FROM arqueo WHERE ID_Usuario = $ID_Usuario AND Fecha = '$Fecha'");
    if ($existe->num_rows > 0) {
        echo "[$Fecha] Usuario $ID_Usuario ya tiene arqueo guardado. Saltando.\n";
        continue;
    }

    $AEfectivo = 0;
    $ATarjeta  = 0;
    $ACredito  = 0;
    $Entregadas = 0;
    $Generadas  = 0;

    // -- Guias generadas (estado < 5 = no canceladas)
    $sql = $conexion->query("SELECT Estado FROM guias WHERE ID_Usuario = $ID_Usuario AND Fecha = '$Fecha'");
    while ($g = $sql->fetch_object()) {
        if ($g->Estado < 5) {
            $Generadas++;
            if ($g->Estado > 3) {
                $Entregadas++;
            }
        }
    }

    // -- Efectivo (TipoDePago = 1, estado < 5)
    $sql = $conexion->query("SELECT Total FROM guias WHERE ID_Usuario = $ID_Usuario AND TipoDePago = 1 AND Fecha = '$Fecha'");
    while ($g = $sql->fetch_object()) {
        $numeroFinal = (float) str_replace('.', '', $g->Total);
        $AEfectivo += $numeroFinal;
    }

    // -- Tarjeta (TipoDePago = 2, estado < 5)
    $sql = $conexion->query("SELECT Total FROM guias WHERE ID_Usuario = $ID_Usuario AND TipoDePago = 2 AND Fecha = '$Fecha'");
    while ($g = $sql->fetch_object()) {
        $numeroFinal = (float) str_replace('.', '', $g->Total);
        $ATarjeta += $numeroFinal;
    }

    // -- Crédito (TipoDePago = 3, estado < 5)
    $sql = $conexion->query("SELECT Total FROM guias WHERE ID_Usuario = $ID_Usuario AND TipoDePago = 3 AND Fecha = '$Fecha'");
    while ($g = $sql->fetch_object()) {
        $numeroFinal = (float) str_replace('.', '', $g->Total);
        $ACredito += $numeroFinal;
    }

    $Total = $AEfectivo + $ATarjeta + $ACredito;

    // Insertar en tabla arqueo
    $insert = $conexion->query(
        "INSERT INTO arqueo (ID_Usuario, Fecha, AEfectivo, ATarjeta, ACredito, Entregadas, Generadas, Total)
         VALUES ($ID_Usuario, '$Fecha', $AEfectivo, $ATarjeta, $ACredito, $Entregadas, $Generadas, $Total)"
    );

    if ($insert) {
        echo "[$Fecha] Arqueo guardado para usuario $ID_Usuario. Efectivo: $AEfectivo | Tarjeta: $ATarjeta | Credito: $ACredito | Total: $Total\n";
    } else {
        echo "[$Fecha] ERROR al guardar arqueo para usuario $ID_Usuario: " . $conexion->error . "\n";
    }
}

mysqli_close($conexion);
echo "[$Fecha] Proceso completado.\n";
?>