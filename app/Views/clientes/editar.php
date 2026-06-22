<!DOCTYPE html>
<html>
<head>
    <title>Editar Cliente</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<h1 class="mb-4">Editar Cliente</h1>

<form action="<?= base_url('clientes/actualizar/'.$cliente['id_cliente']) ?>" method="post">

    <div class="mb-3">
        <label class="form-label">Código</label>
        <input type="text" name="codigo_cliente" class="form-control"
               value="<?= $cliente['codigo_cliente'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre_cliente" class="form-control"
               value="<?= $cliente['nombre_cliente'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control"
               value="<?= $cliente['telefono'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Dirección</label>
        <input type="text" name="direccion" class="form-control"
               value="<?= $cliente['direccion'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Cédula</label>
        <input type="text" name="numero_cc" class="form-control"
               value="<?= $cliente['numero_cc'] ?>" required>
    </div>

    <button type="submit" class="btn btn-warning">
        Actualizar
    </button>

    <a href="<?= base_url('clientes') ?>" class="btn btn-secondary">
        Volver
    </a>

</form>

</body>
</html>