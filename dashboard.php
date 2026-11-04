<?php
$titulo_pagina = 'Dashboard';
require_once __DIR__ . '/includes/header.php';

$pdo = Database::getConnection();

// ---- KPIs ----
$total_productos    = $pdo->query("SELECT COUNT(*) FROM productos WHERE estado='activo'")->fetchColumn();
$valor_inventario   = $pdo->query("SELECT SUM(precio_venta * stock_actual) FROM productos WHERE estado='activo'")->fetchColumn() ?? 0;
$stock_bajo         = $pdo->query("SELECT COUNT(*) FROM v_productos_completo WHERE estado_stock='stock_bajo' AND estado='activo'")->fetchColumn();
$sin_stock          = $pdo->query("SELECT COUNT(*) FROM v_productos_completo WHERE estado_stock='sin_stock' AND estado='activo'")->fetchColumn();
$total_categorias   = $pdo->query("SELECT COUNT(*) FROM categorias WHERE estado='activa'")->fetchColumn();
$total_proveedores  = $pdo->query("SELECT COUNT(*) FROM proveedores WHERE estado='activo'")->fetchColumn();
$mov_hoy            = $pdo->query("SELECT COUNT(*) FROM movimientos_stock WHERE DATE(created_at)=CURDATE()")->fetchColumn();

// ---- Productos con alerta ----
$alertas = $pdo->query("
    SELECT * FROM v_productos_completo 
    WHERE estado_stock != 'ok' AND estado='activo' 
    ORDER BY estado_stock DESC, stock_actual ASC 
    LIMIT 8
")->fetchAll();

// ---- Últimos movimientos ----
$ultimos_movimientos = $pdo->query("
    SELECT m.*, p.nombre AS producto_nombre, p.sku,
           u.nombre AS usuario_nombre, u.apellido AS usuario_apellido
    FROM movimientos_stock m
    JOIN productos p ON m.producto_id = p.id
    JOIN usuarios u ON m.usuario_id = u.id
    ORDER BY m.created_at DESC
    LIMIT 8
")->fetchAll();

// ---- Distribución por categoría ----
$por_categoria = $pdo->query("
    SELECT c.nombre, c.color, COUNT(p.id) AS total, SUM(p.stock_actual) AS stock
    FROM categorias c
    LEFT JOIN productos p ON c.id = p.categoria_id AND p.estado='activo'
    WHERE c.estado='activa'
    GROUP BY c.id
    ORDER BY total DESC
")->fetchAll();
?>

<!-- KPI STATS -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple"><i class="bi bi-box-seam-fill"></i></div>
        <div class="stat-value"><?= number_format($total_productos) ?></div>
        <div class="stat-label">Productos Activos</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon gold"><i class="bi bi-currency-dollar"></i></div>
        <div class="stat-value" style="font-size:1.4rem"><?= '$' . number_format($valor_inventario, 0, ',', '.') ?></div>
        <div class="stat-label">Valor del Inventario</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <div class="stat-value" style="color:<?= $sin_stock > 0 ? 'var(--danger)' : 'var(--text-primary)' ?>"><?= $sin_stock ?></div>
        <div class="stat-label">Sin Stock</div>
        <?php if ($sin_stock > 0): ?>
        <div class="stat-change down"><i class="bi bi-arrow-down"></i> Requieren reposición urgente</div>
        <?php endif; ?>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,0.2);color:var(--warning)"><i class="bi bi-arrow-down-circle-fill"></i></div>
        <div class="stat-value" style="color:<?= $stock_bajo > 0 ? 'var(--warning)' : 'var(--text-primary)' ?>"><?= $stock_bajo ?></div>
        <div class="stat-label">Stock Bajo (bajo mínimo)</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="bi bi-arrow-left-right"></i></div>
        <div class="stat-value"><?= $mov_hoy ?></div>
        <div class="stat-label">Movimientos Hoy</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="bi bi-truck"></i></div>
        <div class="stat-value"><?= $total_proveedores ?></div>
        <div class="stat-label">Proveedores Activos</div>
    </div>
</div>

<!-- DASHBOARD GRID -->
<div class="dashboard-grid">
    <!-- ALERTAS DE STOCK -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-exclamation-triangle-fill" style="color:var(--warning)"></i>
                Alertas de Stock
            </h3>
            <a href="<?= APP_URL ?>/modules/productos/lista.php?filtro=alertas" class="btn btn-sm btn-secondary">
                Ver todos <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <?php if (empty($alertas)): ?>
        <div class="empty-state">
            <i class="bi bi-check-circle" style="color:var(--success);font-size:2.5rem;margin-bottom:12px;display:block;"></i>
            <h3 style="color:var(--success)">¡Inventario saludable!</h3>
            <p>Todos los productos tienen stock suficiente.</p>
        </div>
        <?php else: ?>
        <div class="alert-row">
            <?php foreach ($alertas as $p): ?>
            <div class="alert-item">
                <div class="alert-icon <?= $p['estado_stock'] === 'sin_stock' ? 'red' : '' ?>" 
                     style="background:<?= $p['estado_stock'] === 'sin_stock' ? 'rgba(239,68,68,0.2)' : 'rgba(245,158,11,0.2)' ?>;
                            color:<?= $p['estado_stock'] === 'sin_stock' ? 'var(--danger)' : 'var(--warning)' ?>">
                    <i class="bi bi-<?= $p['estado_stock'] === 'sin_stock' ? 'x-circle-fill' : 'exclamation-circle-fill' ?>"></i>
                </div>
                <div class="alert-text">
                    <div class="alert-name" title="<?= sanitize($p['nombre']) ?>"><?= sanitize($p['nombre']) ?></div>
                    <div class="alert-sub">
                        Stock: <strong style="color:<?= $p['estado_stock'] === 'sin_stock' ? 'var(--danger)' : 'var(--warning)' ?>"><?= $p['stock_actual'] ?></strong>
                        / Mín: <?= $p['stock_minimo'] ?> — <?= sanitize($p['categoria']) ?>
                    </div>
                </div>
                <a href="<?= APP_URL ?>/modules/productos/editar.php?id=<?= $p['id'] ?>" class="btn btn-icon btn-secondary btn-sm" data-tooltip="Editar">
                    <i class="bi bi-pencil-fill"></i>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- DISTRIBUCIÓN POR CATEGORÍA -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="bi bi-pie-chart-fill"></i> Por Categoría</h3>
        </div>
        <div class="card-body" style="padding:16px;">
            <?php foreach ($por_categoria as $cat): ?>
            <?php if ($cat['total'] == 0) continue; ?>
            <div style="margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                    <span style="font-size:0.85rem;font-weight:600;color:var(--text-secondary)"><?= sanitize($cat['nombre']) ?></span>
                    <span style="font-size:0.8rem;color:var(--text-muted)"><?= $cat['total'] ?> prod.</span>
                </div>
                <div style="height:6px;background:rgba(255,255,255,0.05);border-radius:3px;overflow:hidden;">
                    <?php $pct = $total_productos > 0 ? ($cat['total'] / $total_productos * 100) : 0; ?>
                    <div style="height:100%;width:<?= $pct ?>%;background:<?= sanitize($cat['color']) ?>;border-radius:3px;transition:width 0.8s ease;"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ÚLTIMOS MOVIMIENTOS -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="bi bi-clock-history"></i> Últimos Movimientos de Stock</h3>
        <a href="<?= APP_URL ?>/modules/inventario/movimientos.php" class="btn btn-sm btn-secondary">
            Ver todos <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <?php if (empty($ultimos_movimientos)): ?>
    <div class="empty-state">
        <i class="bi bi-inbox"></i>
        <h3>Sin movimientos registrados</h3>
        <p>Aún no hay movimientos de stock en el sistema.</p>
    </div>
    <?php else: ?>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Stock Anterior</th>
                    <th>Stock Nuevo</th>
                    <th>Motivo / Observaciones</th>
                    <th>Usuario</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ultimos_movimientos as $m): ?>
                <tr>
                    <td>
                        <strong><?= sanitize($m['producto_nombre']) ?></strong><br>
                        <span class="sku-code"><?= sanitize($m['sku']) ?></span>
                    </td>
                    <td>
                        <?php
                        $tipos = [
                            'entrada'    => ['badge-success', 'bi-plus-circle-fill', 'Entrada'],
                            'salida'     => ['badge-danger',  'bi-dash-circle-fill', 'Salida'],
                            'ajuste'     => ['badge-warning', 'bi-sliders',          'Ajuste'],
                            'devolucion' => ['badge-info',    'bi-arrow-return-left','Devolución'],
                        ];
                        [$cls, $ico, $lbl] = $tipos[$m['tipo']] ?? ['badge-muted','bi-question','N/A'];
                        ?>
                        <span class="badge <?= $cls ?>"><i class="bi <?= $ico ?>"></i> <?= $lbl ?></span>
                    </td>
                    <td><strong><?= $m['tipo'] === 'salida' ? '-' : '+' ?><?= $m['cantidad'] ?></strong></td>
                    <td><?= $m['stock_anterior'] ?></td>
                    <td><strong><?= $m['stock_nuevo'] ?></strong></td>
                    <td><?= !empty($m['observaciones']) ? sanitize($m['observaciones']) : ($m['motivo'] ? sanitize($m['motivo']) : '<span class="text-muted">—</span>') ?></td>
                    <td><?= sanitize($m['usuario_nombre']) ?> <?= sanitize($m['usuario_apellido']) ?></td>
                    <td class="text-muted"><?= tiempo_relativo($m['created_at']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
