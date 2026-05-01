<?php
    //$HOST = 'localhost';
    //$USER = 'u714961289_root';
    //$PASS = 'Sebas23026@';
    //$DATA = 'u714961289_edn';

     $HOST = 'localhost';
     $USER = 'root';
     $PASS = '';
     $DATA = 'u714961289_edn';

    $conexion = @mysqli_connect($HOST,$USER,$PASS,$DATA);

    if (!$conexion) {
        echo "Error en la conexion";
    }
?>