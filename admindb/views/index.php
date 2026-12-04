<?php
require_once __DIR__ . '/../../models/Propiedad.php';
$modelo = new Propiedad();
$propiedades = $modelo->listarConFiltros($_GET);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inmobiliaria Horizonte | Catálogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Inmobiliaria Horizonte</a>
        <div>
            <a href="admin.php" class="btn btn-outline-light btn-sm">Panel Administrativo</a>
        </div>
    </div>
</nav>

<div class="container">
    <!-- Buscador / Filtros -->
    <form method="GET" class="card p-3 shadow-sm mb-4">
        <div class="row g-2">
            <div class="col-md-3">
                <select name="operacion" class="form-select">
                    <option value="">Operación (Todas)</option>
                    <option value="venta" <?= ($_GET['operacion'] ?? '') === 'venta' ? 'selected' : '' ?>>Venta</option>
                    <option value="renta" <?= ($_GET['operacion'] ?? '') === 'renta' ? 'selected' : '' ?>>Renta</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="tipo_id" class="form-select">
                    <option value="">Tipo de Inmueble</option>
                    <option value="1">Casa</option>
                    <option value="2">Departamento</option>
                    <option value="3">Terreno</option>
                    <option value="4">Local Comercial</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="ciudad" class="form-control" placeholder="Ciudad (ej. Guadalajara)" value="<?= htmlspecialchars($_GET['ciudad'] ?? '') ?>">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <input type="number" name="precio_max" class="form-control" placeholder="Precio Máx." value="<?= htmlspecialchars($_GET['precio_max'] ?? '') ?>">
                <button type="submit" class="btn btn-primary">Filtrar</button>
            </div>
        </div>
    </form>

    <!-- Grid de Propiedades -->
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($propiedades as $p): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="../../public/uploads/<?= htmlspecialchars($p['imagen_principal']) ?>" class="card-img-top" alt="Inmueble" style="height: 200px; object-fit: cover;" onerror="this.src='https://placehold.co/600x400?text=Sin+Imagen'">
                    <div class="card-body">
                        <span class="badge bg-<?= $p['operacion'] === 'venta' ? 'success' : 'info' ?> text-uppercase mb-2">
                            <?= htmlspecialchars($p['operacion']) ?> - <?= htmlspecialchars($p['tipo_nombre']) ?>
                        </span>
                        <h5 class="card-title"><?= htmlspecialchars($p['titulo']) ?></h5>
                        <p class="text-muted small mb-2"><?= htmlspecialchars($p['ciudad']) ?> | <?= $p['superficie_m2'] ?> m²</p>
                        <h4 class="text-primary fw-bold">$<?= number_format($p['precio'], 2) ?> MXN</h4>
                        <p class="card-text text-truncate"><?= htmlspecialchars($p['descripcion']) ?></p>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <a href="detalle.php?id=<?= $p['id'] ?>" class="btn btn-outline-primary w-100">Ver detalles y agendar cita</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>