<?php
require_once 'includes/database/conexion.php';

function obtenerProductos($conexion) {
    $query = "SELECT clave_producto, nombre_producto, costo_producto, descripcion_producto
                FROM productos ORDER BY nombre_producto ASC";

    $resultado = mysqli_query($conexion, $query);
    $productos = [];

    while ($fila = mysqli_fetch_assoc($resultado)) {
        $productos[] = $fila;
    }
    
    return $productos;
}
?>