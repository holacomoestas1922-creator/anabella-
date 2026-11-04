<?php
// ==========================================================
// LILA ZEN — CATÁLOGO DEDICADO: SAL DEL HIMALAYA (Graff Style)
// ==========================================================
require_once __DIR__ . '/includes/store_core.php';

$pagina_activa = 'sal-himalaya';
$titulo_pagina = 'Sal del Himalaya & Cristales Sagrados — Lila Zen';
$meta_desc = 'Lámparas escultóricas de sal rosa del Himalaya, cristales energéticos y sales botánicas puras. Purificación iónica y luz zen.';

try {
    $pdo = Database::getConnection();
    // Obtener productos de categoría 6 (Sal de Himalaya)
    $stmtProd = $pdo->prepare("
        SELECT * FROM v_productos_completo 
        WHERE categoria_id = 6 AND estado = 'activo'
        ORDER BY nombre ASC
    ");
    $stmtProd->execute();
    $productos = $stmtProd->fetchAll();
} catch (Exception $e) {
    $productos = [];
}

require_once __DIR__ . '/includes/store_header.php';
?>

<!-- CATEGORY HERO BANNER (GRAFF STYLE) -->
<section class="graff-category-hero">
    <div class="graff-category-hero-bg" style="background-image:url('<?= APP_URL ?>/assets/img/graff_hero_luxury.jpg');"></div>
    <div class="graff-category-hero-overlay"></div>
    <div class="graff-category-hero-content">
        <span class="graff-category-tag">COLECCIÓN N° 06 • MINERALES & CRISTALES</span>
        <h2 class="graff-category-title">Sal del Himalaya & Joyas Minerales</h2>
        <p class="graff-category-desc">
            Bloques puros de sal rosada extraídos de vetas fósiles milenarias a los pies del Himalaya. Lámparas y gemas minerales que ionizan el aire y proyectan un resplandor cálido y sereno.
        </p>
    </div>
</section>

<!-- BREADCRUMBS -->
<nav class="graff-breadcrumbs" aria-label="Navegación secundaria">
    <a href="<?= APP_URL ?>/index.php">Inicio</a>
    <span>/</span>
    <a href="<?= APP_URL ?>/catalogo.php">Catálogos</a>
    <span>/</span>
    <span class="current">Sal de Himalaya</span>
</nav>

<!-- BARRA DE COLECCIONES (DIVIDIDA EN PÁGINAS) -->
<div class="graff-collection-subnav">
    <div class="graff-filter-tabs" style="margin-bottom:0;">
        <a href="<?= APP_URL ?>/catalogo.php" class="graff-tab-btn">Todas las Creaciones</a>
        <a href="<?= APP_URL ?>/conos.php" class="graff-tab-btn">Conos</a>
        <a href="<?= APP_URL ?>/varillas.php" class="graff-tab-btn">Varillas</a>
        <a href="<?= APP_URL ?>/resinas.php" class="graff-tab-btn">Resinas</a>
        <a href="<?= APP_URL ?>/aceites.php" class="graff-tab-btn">Aceites</a>
        <a href="<?= APP_URL ?>/portasahumerios.php" class="graff-tab-btn">Portasahumerios</a>
        <a href="<?= APP_URL ?>/sal-himalaya.php" class="graff-tab-btn active">Sal de Himalaya</a>
        <a href="<?= APP_URL ?>/kits.php" class="graff-tab-btn">Kits & Sets</a>
    </div>
</div>

<!-- TOOLBAR DE CATÁLOGO -->
<div class="graff-catalog-toolbar">
    <div class="graff-toolbar-left">
        <span class="graff-toolbar-count" id="productCountBadge">
            <?= count($productos) ?> Creaciones Disponibles
        </span>
    </div>
    <div class="graff-toolbar-right">
        <div class="graff-search-box" style="max-width:320px;">
            <i class="bi bi-search"></i>
            <input 
                type="text" 
                id="productSearchInput" 
                class="graff-search-input" 
                placeholder="Buscar en minerales..."
                autocomplete="off"
            >
        </div>
        <div class="graff-sort-box">
            <label for="sortSelector">Ordenar:</label>
            <select id="sortSelector" class="graff-sort-select" onchange="ordenarProductos(this.value)">
                <option value="default">Recomendados</option>
                <option value="price-asc">Precio: Menor a Mayor</option>
                <option value="price-desc">Precio: Mayor a Menor</option>
                <option value="name-asc">Nombre: A — Z</option>
            </select>
        </div>
    </div>
</div>

<!-- GRID DE PRODUCTOS -->
<main class="graff-section" style="padding-top:40px;">
    <?php if (empty($productos)): ?>
        <div style="text-align:center; padding:80px 20px;">
            <i class="bi bi-gem" style="font-size:3rem; color:var(--graff-gold); display:block; margin-bottom:16px;"></i>
            <h3 style="font-family:var(--store-serif); font-size:1.8rem; margin-bottom:10px;">Piezas Exclusivas en Atelier</h3>
            <p style="color:#777; max-width:500px; margin:0 auto 24px;">Las creaciones de sal del Himalaya y cristales sagrados son talladas en partidas limitadas. Podés consultar disponibilidad o explorar nuestras otras colecciones.</p>
            <a href="<?= APP_URL ?>/catalogo.php" class="btn-graff-primary">Ver Catálogo Completo</a>
        </div>
    <?php else: ?>
        <div class="graff-products-grid" id="productsGrid">
            <?php foreach ($productos as $p): ?>
                <?php 
                $imgUrl = obtener_imagen_producto($p);
                $stockClass = ($p['stock_actual'] == 0) ? 'graff-badge-stock-none' : (($p['stock_actual'] <= $p['stock_minimo']) ? 'graff-badge-stock-low' : 'graff-badge-stock-ok');
                $stockText = ($p['stock_actual'] == 0) ? 'Agotado' : (($p['stock_actual'] <= $p['stock_minimo']) ? 'Stock Limitado (' . $p['stock_actual'] . ')' : 'Disponible (' . $p['stock_actual'] . ')');
                ?>
                <article 
                    class="graff-product-card" 
                    data-id="<?= $p['id'] ?>"
                    data-name="<?= strtolower(sanitize($p['nombre'])) ?>"
                    data-sku="<?= strtolower(sanitize($p['sku'])) ?>"
                    data-desc="<?= strtolower(sanitize($p['descripcion'] ?? '')) ?>"
                    data-price="<?= floatval($p['precio_venta']) ?>"
                >
                    <div class="graff-card-media">
                        <img src="<?= $imgUrl ?>" alt="<?= sanitize($p['nombre']) ?>" class="graff-card-img" loading="lazy">
                        <div class="graff-card-badges">
                            <span class="graff-badge graff-badge-cat">Sal de Himalaya</span>
                            <span class="graff-badge <?= $stockClass ?>"><?= $stockText ?></span>
                        </div>
                    </div>

                    <div class="graff-card-body">
                        <span class="graff-card-sku"><?= sanitize($p['sku']) ?></span>
                        <h4 class="graff-card-title"><?= sanitize($p['nombre']) ?></h4>
                        <p class="graff-card-desc"><?= sanitize($p['descripcion'] ?? 'Mineral puro tallado para equilibrar la vibración de tu hogar.') ?></p>
                        
                        <div class="graff-card-presentation">
                            <i class="bi bi-box2"></i>
                            <span>Presentación: <?= sanitize($p['unidad_medida'] ?: 'Unidad') ?></span>
                        </div>

                        <div class="graff-card-footer">
                            <span class="graff-card-price"><?= formatear_precio($p['precio_venta']) ?></span>
                        </div>

                        <div class="graff-card-actions">
                            <button 
                                type="button" 
                                class="btn-card-info"
                                onclick='abrirModalInfo(<?= json_encode([
                                    "id" => $p["id"],
                                    "nombre" => $p["nombre"],
                                    "sku" => $p["sku"],
                                    "categoria" => "Sal de Himalaya",
                                    "descripcion" => $p["descripcion"] ?? "Mineral puro tallado para equilibrar la vibración de tu hogar.",
                                    "precio" => formatear_precio($p["precio_venta"]),
                                    "precio_raw" => $p["precio_venta"],
                                    "stock" => $p["stock_actual"],
                                    "unidad" => $p["unidad_medida"] ?: "Unidad",
                                    "proveedor" => $p["proveedor"] ?? "Atelier Lila Zen",
                                    "imagen" => $imgUrl
                                ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                            >
                                <i class="bi bi-info-circle"></i> Info
                            </button>

                            <button 
                                type="button" 
                                class="btn-card-cart"
                                title="Agregar a mi selección"
                                <?= $p['stock_actual'] == 0 ? 'disabled' : '' ?>
                                onclick='agregarAlCarrito(<?= json_encode([
                                    "id" => $p["id"],
                                    "nombre" => $p["nombre"],
                                    "sku" => $p["sku"],
                                    "precio" => formatear_precio($p["precio_venta"]),
                                    "precio_raw" => $p["precio_venta"],
                                    "stock" => $p["stock_actual"],
                                    "imagen" => $imgUrl
                                ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                            >
                                <i class="bi bi-bag-plus"></i> Carrito
                            </button>

                            <button 
                                type="button" 
                                class="btn-card-buy"
                                title="Adquirir y pagar con tarjeta"
                                <?= $p['stock_actual'] == 0 ? 'disabled' : '' ?>
                                onclick='iniciarCompra(<?= json_encode([
                                    "id" => $p["id"],
                                    "nombre" => $p["nombre"],
                                    "sku" => $p["sku"],
                                    "precio" => formatear_precio($p["precio_venta"]),
                                    "precio_raw" => $p["precio_venta"],
                                    "stock" => $p["stock_actual"],
                                    "imagen" => $imgUrl
                                ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                            >
                                <i class="bi bi-credit-card"></i> <?= $p['stock_actual'] == 0 ? 'Agotado' : 'Adquirir' ?>
                            </button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<!-- OTROS CATÁLOGOS -->
<section class="graff-other-collections">
    <div class="graff-other-container">
        <div class="graff-other-header">
            <span class="graff-section-tag">COMPLEMENTOS DE RITUAL</span>
            <h3 class="graff-section-title">Otras Familias de la Maison</h3>
        </div>
        <div class="graff-other-grid">
            <a href="<?= APP_URL ?>/conos.php" class="graff-other-card" style="background-image:url('<?= APP_URL ?>/assets/img/graff_conos_luxury.jpg');">
                <div class="graff-other-card-content">
                    <span class="graff-other-card-tag">Catálogo N° 01</span>
                    <h4 class="graff-other-card-title">Sahumerios en Cono</h4>
                    <span class="graff-other-card-link">Ver Catálogo <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
            <a href="<?= APP_URL ?>/resinas.php" class="graff-other-card" style="background-image:url('<?= APP_URL ?>/assets/img/hero_graff.jpg');">
                <div class="graff-other-card-content">
                    <span class="graff-other-card-tag">Catálogo N° 03</span>
                    <h4 class="graff-other-card-title">Resinas & Botánicos</h4>
                    <span class="graff-other-card-link">Ver Catálogo <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
            <a href="<?= APP_URL ?>/portasahumerios.php" class="graff-other-card" style="background-image:url('<?= APP_URL ?>/assets/img/cat_portasahumerios.jpg');">
                <div class="graff-other-card-content">
                    <span class="graff-other-card-tag">Catálogo N° 05</span>
                    <h4 class="graff-other-card-title">Portasahumerios</h4>
                    <span class="graff-other-card-link">Ver Catálogo <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
            <a href="<?= APP_URL ?>/kits.php" class="graff-other-card" style="background-image:url('<?= APP_URL ?>/assets/img/cat_aceites.jpg');">
                <div class="graff-other-card-content">
                    <span class="graff-other-card-tag">Catálogo N° 07</span>
                    <h4 class="graff-other-card-title">Kits & Sets Rituales</h4>
                    <span class="graff-other-card-link">Ver Catálogo <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
        </div>
    </div>
</section>

<script>
document.getElementById('productSearchInput')?.addEventListener('input', function() {
    const searchVal = this.value.toLowerCase().trim();
    const cards = document.querySelectorAll('.graff-product-card');
    let visibles = 0;

    cards.forEach(card => {
        const cardName = card.getAttribute('data-name');
        const cardSku = card.getAttribute('data-sku');
        const cardDesc = card.getAttribute('data-desc');

        const coincide = !searchVal || cardName.includes(searchVal) || cardSku.includes(searchVal) || cardDesc.includes(searchVal);
        if (coincide) {
            card.style.display = 'flex';
            visibles++;
        } else {
            card.style.display = 'none';
        }
    });

    const badge = document.getElementById('productCountBadge');
    if (badge) {
        badge.textContent = `${visibles} Creaciones Disponibles`;
    }
});

function ordenarProductos(criterio) {
    const grid = document.getElementById('productsGrid');
    if (!grid) return;
    const cards = Array.from(grid.querySelectorAll('.graff-product-card'));

    cards.sort((a, b) => {
        const priceA = parseFloat(a.getAttribute('data-price')) || 0;
        const priceB = parseFloat(b.getAttribute('data-price')) || 0;
        const nameA = a.getAttribute('data-name') || '';
        const nameB = b.getAttribute('data-name') || '';

        switch (criterio) {
            case 'price-asc': return priceA - priceB;
            case 'price-desc': return priceB - priceA;
            case 'name-asc': return nameA.localeCompare(nameB);
            default: return parseInt(a.getAttribute('data-id')) - parseInt(b.getAttribute('data-id'));
        }
    });

    cards.forEach(card => grid.appendChild(card));
}
</script>

<?php require_once __DIR__ . '/includes/store_footer.php'; ?>
