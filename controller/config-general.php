<?php
    require "../config/Env.php";

    $Valor1 = str_replace('.', '', $_POST['Valor1']);
    $Valor2 = str_replace('.', '', $_POST['Valor2']);
    $Valor3 = str_replace('.', '', $_POST['Valor3']);
    $Valor4 = str_replace('.', '', $_POST['Valor4']);
    $Valor5 = str_replace('.', '', $_POST['Valor5']);
    $Valor6 = str_replace('.', '', $_POST['Valor6']);
    $Valor7 = str_replace('.', '', $_POST['Valor7']);
    $Valor8 = str_replace('.', '', $_POST['Valor8']);
    $Valor9 =  str_replace('.', '', $_POST['Valor9']);
    $Valor10 = str_replace('.', '', $_POST['Valor10']);
    $Valor1 = str_replace(',', '', $Valor1);
    $Valor2 = str_replace(',', '', $Valor2);
    $Valor3 = str_replace(',', '', $Valor3);
    $Valor4 = str_replace(',', '', $Valor4);
    $Valor5 = str_replace(',', '', $Valor5);
    $Valor6 = str_replace(',', '', $Valor6);
    $Valor7 = str_replace(',', '', $Valor7);
    $Valor8 = str_replace(',', '', $Valor8);
    $Valor9 =  str_replace(',', '', $Valor9);
    $Valor10 = str_replace(',', '', $Valor10);
    $ID = $_POST['ID'];

    $sql = $conexion->query("UPDATE empresa SET Valor1='".$Valor1."', Valor2='".$Valor2."', Valor3='".$Valor3."', Valor4='".$Valor4."', Valor5='".$Valor5."', Valor6='".$Valor6."', Valor7='".$Valor7."', Valor8='".$Valor8."', Valor9='".$Valor9."', Valor10='".$Valor10."' WHERE ID='".$ID."'");
    if (!mysqli_error($conexion)) { 
        $nueva_url = "../Sistema/Configuraciones/Inicio?A=1";
        header("Location: $nueva_url");
        exit;
    }else{
        $nueva_url = "../Sistema/Configuraciones/Inicio?A=2";
        header("Location: $nueva_url");
        exit;
    }
?>

    