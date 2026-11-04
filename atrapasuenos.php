<?php
// ==========================================================
// LILA ZEN — CATÁLOGO DEDICADO: ATRAPASUEÑOS (Graff Style)
// ==========================================================
require_once __DIR__ . '/includes/store_core.php';

$pagina_activa = 'atrapasuenos';
$titulo_pagina = 'Atrapasueños Artesanales & Mandalas Sagrados — Lila Zen';
$meta_desc = 'Atrapasueños artesanales tejidos con plumas sagradas, cuentas de madera y cristales. Filtra tus energías y protege tu descanso.';

try {
    $pdo = Database::getConnection();
    // Obtener productos de categoría 4 (Atrapasueños)
    $stmtProd = $pdo->prepare("
        SELECT * FROM v_productos_completo 
        WHERE categoria_id = 4 AND estado = 'activo'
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
    <div class="graff-category-hero-bg" style="background-image:url('<?= APP_URL ?>/assets/img/productos/atrapasuenos.jpg');"></div>
    <div class="graff-category-hero-overlay"></div>
    <div class="graff-category-hero-content">
        <span class="graff-category-tag">COLECCIÓN EXCLUSIVA • PROTECCIÓN & SUEÑOS</span>
        <h2 class="graff-category-title">Atrapasueños Artesanales & Mandalas</h2>
        <p class="graff-category-desc">
            Tejidos sagrados inspirados en tradiciones ancestrales. Aros de madera noble engarzados con redes de precisión, plumas ceremoniales y gemas semipreciosas que filtran el flujo sutil y protegen tu santuario.
        </p>
    </div>
</section>

<!-- BREADCRUMBS -->
<nav class="graff-breadcrumbs" aria-label="Navegación secundaria">
    <a href="<?= APP_URL ?>/index.php">Inicio</a>
    <span>/</span>
    <a href="<?= APP_URL ?>/catalogo.php">Catálogos</a>
    <span>/</span>
    <span class="current">Atrapasueños</span>
</nav>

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
                placeholder="Buscar en atrapasueños..."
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
            <i class="bi bi-circle" style="font-size:3rem; color:var(--graff-gold); display:block; margin-bottom:16px;"></i>
            <h3 style="font-family:var(--store-serif); font-size:1.8rem; margin-bottom:10px;">Próximas Piezas en Confección</h3>
            <p style="color:#777; max-width:500px; margin:0 auto 24px;">Nuestros artesanos están tejiendo una nueva serie de atrapasueños sagrados. Podés explorar las demás colecciones de la Maison.</p>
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
                            <span class="graff-badge graff-badge-cat">Atrapasueños</span>
                            <span class="graff-badge <?= $stockClass ?>"><?= $stockText ?></span>
                        </div>
                    </div>

                    <div class="graff-card-body">
                        <span class="graff-card-sku"><?= sanitize($p['sku']) ?></span>
                        <h4 class="graff-card-title"><?= sanitize($p['nombre']) ?></h4>
                        <p class="graff-card-desc"><?= sanitize($p['descripcion'] ?? 'Atrapasueños artesanal para armonizar y proteger el espacio sagrado.') ?></p>
                        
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
                                    "categoria" => "Atrapasueños",
                                    "descripcion" => $p["descripcion"] ?? "Atrapasueños artesanal para armonizar y proteger el espacio sagrado.",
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
            <span class="graff-section-tag">COMPLEMENTOS DE BIENESTAR</span>
            <h3 class="graff-section-title">Otras Familias de la Maison</h3>
        </div>
        <div class="graff-other-grid">
            <a href="<?= APP_URL ?>/fuentes.php" class="graff-other-card" style="background-image:url('<?= APP_URL ?>/assets/img/productos/fuente_zen.jpg');">
                <div class="graff-other-card-content">
                    <span class="graff-other-card-tag">Catálogo N° 03</span>
                    <h4 class="graff-other-card-title">Fuentes de Agua Zen</h4>
                    <span class="graff-other-card-link">Ver Catálogo <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
            <a href="<?= APP_URL ?>/conos.php" class="graff-other-card" style="background-image:url('<?= APP_URL ?>/assets/img/productos/cono_sahumerio.jpg');">
                <div class="graff-other-card-content">
                    <span class="graff-other-card-tag">Catálogo N° 01</span>
                    <h4 class="graff-other-card-title">Sahumerios en Cono</h4>
                    <span class="graff-other-card-link">Ver Catálogo <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
            <a href="<?= APP_URL ?>/varillas.php" class="graff-other-card" style="background-image:url('<?= APP_URL ?>/assets/img/productos/incense_smoke.jpg');">
                <div class="graff-other-card-content">
                    <span class="graff-other-card-tag">Catálogo N° 02</span>
                    <h4 class="graff-other-card-title">Varillas Ceremoniales</h4>
                    <span class="graff-other-card-link">Ver Catálogo <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
            <a href="<?= APP_URL ?>/catalogo.php" class="graff-other-card" style="background-image:url('<?= APP_URL ?>/assets/img/graff_hero_luxury.jpg');">
                <div class="graff-other-card-content">
                    <span class="graff-other-card-tag">Gran Colección</span>
                    <h4 class="graff-other-card-title">Catálogo Completo</h4>
                    <span class="graff-other-card-link">Explorar Todo <i class="bi bi-arrow-right"></i></span>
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
