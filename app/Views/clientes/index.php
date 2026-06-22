<!DOCTYPE html>
<html>
<head>
    <title>Listado de Clientes</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<br>
</head>
<body class="container mt-4">

<h1 class="mb-4">Listado de Clientes</h1>

<a href="<?= base_url('clientes/crear') ?>" class="btn btn-primary mb-3">
    Nuevo Cliente
</a>

<table class="ttable table-bordered table-striped">

    <tr>
        <th>ID</th>
        <th>Código</th>
        <th>Nombre</th>
        <th>Teléfono</th>
        <th>Dirección</th>
        <th>Cédula</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($clientes as $cliente): ?>

    <tr>
        <td><?= $cliente['id_cliente']; ?></td>
        <td><?= $cliente['codigo_cliente']; ?></td>
        <td><?= $cliente['nombre_cliente']; ?></td>
        <td><?= $cliente['telefono']; ?></td>
        <td><?= $cliente['direccion']; ?></td>
        <td><?= $cliente['numero_cc']; ?></td>

        <td>
            <a href="<?= base_url('clientes/editar/'.$cliente['id_cliente']) ?>">
                Editar
            </a>
            |
            <a href="<?= base_url('clientes/eliminar/'.$cliente['id_cliente']) ?>"
               onclick="return confirm('¿Desea eliminar este cliente?')">
                Eliminar
            </a>
        </td>
    </tr>

    <?php endforeach; ?>

</table>

</body>
</html>