<?php

require_once __DIR__. '/../helpers/logger.php';

$ruta_entrada = __DIR__. '/../../data/productos.csv';
$datos = [];


if(($handle = fopen($ruta_entrada, 'r')) !== false){

    $cabeceras = fgetcsv($handle);

    while(($fila = fgetcsv($handle)) !== false){

        if(count($fila) < count($cabeceras)){

            $faltantes = count($cabeceras) - count($fila);

            $fila = array_merge($fila, array_fill(0, $faltantes, NULL));

            log_errors("Se encontraron menos filas que columnas, se lleno con NULL {$fila[0]}");

        }

        if(count($fila) > count($cabeceras)){

            $fila = array_slice($fila, 0, count($cabeceras));

            log_errors("Se encontraron mas filas que columnas, se elminaron filas {$fila[0]}");
        }

        $datos[] = array_combine($cabeceras, $fila);

    }

    fclose($handle);
}


?>