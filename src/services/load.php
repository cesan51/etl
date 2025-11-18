<?php

//nombre,categoria,precio,stock,fecha,sku

require_once __DIR__. '/../helpers/logger.php';
require_once __DIR__. '/extract.php';
require_once __DIR__. '/transform.php';
require_once __DIR__. '/../config/database.php';

$ruta_salida = __DIR__. '/../../output/productos_limpios.csv';

$fp = fopen($ruta_salida, 'w');

fputcsv($fp, array_keys($datos_limpios[0]));

foreach($datos_limpios as $fila){

    fputcsv($fp, $fila);
}

echo "Proceso creación CSV terminado";


// Almacenar en base de datos

$db = new Database;
$conn = $db->getConnection();

$sql= "INSERT INTO productos (nombre, categoria, precio, stock, fecha, sku) VALUES
        (:nombre, :categoria, :precio, :stock, :fecha, :sku)
        ON DUPLICATE KEY UPDATE
        nombre = VALUES(nombre),
        categoria = VALUES(categoria),
        precio = VALUES(precio),
        stock = VALUES(stock),
        fecha = VALUES(fecha)
";

$stmt = $conn->prepare($sql);

foreach($datos_limpios as $producto){
    try{

        $stmt->execute([
            ':nombre' => $producto['nombre'],
            ':categoria' => $producto['categoria'],
            ':precio' => $producto['precio'],
            ':stock' => $producto['stock'],
            ':fecha' => $producto['fecha'],
            ':sku' => $producto['sku']
        ]);

    } catch(Exception $e){
        log_errors("Probema al almacenar datos limpios en la DB ". $e->getMessage());
    }
}

echo " SQL Finalizado";

?>