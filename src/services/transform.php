<?php

//nombre,categoria,precio,stock,fecha,sku

require_once __DIR__. '/../helpers/logger.php';
require_once __DIR__. '/../helpers/sanitize.php';
require_once __DIR__. '/extract.php';

foreach($datos as &$producto){

    $producto = array_map('trim', $producto);

    $producto['nombre'] = empty($producto['nombre']) ? "SIN PRODUCTO" : mb_strtoupper($producto['nombre'], 'UTF-8');
    $producto['categoria'] = empty($producto['categoria']) ? "SIN CATEGORIA" : mb_strtoupper($producto['categoria'], 'UTF-8');
    $producto['precio'] = normalizarNumero($producto['precio']);
    $producto['precio'] = is_float($producto['precio']) ? floatval($producto['precio']) : 0;
    $producto['sku'] = empty($producto['sku']) ? "SIN SKU" : mb_strtoupper($producto['sku'], 'UTF-8');

    $producto['stock'] = is_numeric($producto['stock']) ? intval($producto['stock']) : 0;

    $fecha = DateTime::createFromFormat('Y-m-d', $producto['fecha'])
    ?: DateTime::createFromFormat('d-m-Y', $producto['fecha'])
    ?: DateTime::createFromFormat('d/m/Y', $producto['fecha'])
    ?: DateTime::createFromFormat('Y/m/d', $producto['fecha']);

    if($fecha){
        $producto['fecha'] = $fecha->format('Y-m-d');
    } else {
        log_errors("Fecha de producto {$producto['nombre']} es invalida");

        continue;
    }


    $datos_limpios[] = $producto;


}

?>