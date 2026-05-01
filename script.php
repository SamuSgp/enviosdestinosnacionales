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
if ($fechaActual->format('H:i') == '12:14') {
    // Realiza la inserción diaria en la base de datos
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
