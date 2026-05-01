<?php
require "config/Env.php";
$sql= $conexion->query("SELECT * FROM empresa");
while($general=$sql->fetch_object()){
    $Numero = $general->Valor9;
}

$Tipo = $_POST['Tipo'];
$Origen = $_POST['Origen'];
$Destino = $_POST['Destino'];

$nueva_url = "https://wa.me/".$Numero."?text=Hola,%20estoy%20interesado%20en%20un%20".$Tipo."%20desde%20la%20ciudad%20de%20".$Origen."%20hasta%20la%20ciudad%20de%20".$Destino.".";
header("Location: $nueva_url");
exit;
?>
