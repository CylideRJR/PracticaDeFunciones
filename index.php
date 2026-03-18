<?php
require_once 'includes/database/conexion.php';
require_once 'backend/productos/select.php';
$productos = obtenerProductos(conexion);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Practica CRUD</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>
    <div class="conteiner">
        <div class="Header">
            <?php if (count($productos) > 0): ?>
    <table class="table table-dark table-striped-columns">
        <thead>
            <tr>
                <th>Clave producto</th>
                <th>Nombre producto</th>
                <th>Costo producto</th>
                <th>Descripcion producto</th>
                <th>Actualizar</th>
                <th>Eliminar</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $producto): ?>
            <tr>
                <td><?php echo $producto['clave_producto']; ?></td>
                <td><?php echo $producto['nombre_producto']; ?></td>
                <td><?php echo $producto['costo_producto']; ?></td>
                <td><?php echo $producto['descripcion_producto']; ?></td>
                <td>Actualizar</td>
                <td>Eliminar</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <div class="alert alert-info" role="alert">
            No se encontraron productos.
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
     integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>