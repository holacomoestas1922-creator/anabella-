<?php
// ==========================================================
// LILA ZEN — CATÁLOGO EXCLUSIVO COMPLETO (Graff Style)
// ==========================================================
require_once __DIR__ . '/includes/store_core.php';

$pagina_activa = 'catalogo';
$titulo_pagina = 'Catálogo Exclusivo — Todas las Creaciones | Lila Zen';
$meta_desc = 'Explorá la colección completa de alta aromaterapia, sahumerios ceremoniales, resinas ancestrales y aceites botánicos de Lila Zen.';

// Categoría seleccionada por URL si viene con parámetro (?categoria=ID o ?cat=ID)
$cat_filtro = intval($_GET['categoria'] ?? $_GET['cat'] ?? 0);

try {
    $pdo = Database::getConnection();

    // Categorías activas
    $stmtCat = $pdo->query("SELECT id, nombre, color, icono FROM categorias WHERE estado = 'activa' ORDER BY id ASC");
    $categorias = $stmtCat->fetchAll();

    // Traer todos los productos activos para filtrado ágil por pestañas
    $sql = "SELECT * FROM v_productos_completo WHERE estado = 'activo' ORDER BY categoria_id ASC, nombre ASC";
    $stmtProd = $pdo->query($sql);
    $productos = $stmtProd->fetchAll();

    // Contar productos por categoría
    $catCounts = [];
    foreach ($productos as $p) {
        $cid = $p['categoria_id'];
        $catCounts[$cid] = ($catCounts[$cid] ?? 0) + 1;
    }
} catch (Exception $e) {
    $categorias = [];
    $productos = [];
    $catCounts = [];
}

require_once __DIR__ . '/includes/store_header.php';
?>

<!-- CATEGORY HERO BANNER (GRAFF STYLE) -->
<section class="graff-category-hero">
    <div class="graff-category-hero-bg" style="background-image:url('<?= APP_URL ?>/assets/img/graff_hero_luxury.jpg');"></div>
    <div class="graff-category-hero-overlay"></div>
    <div class="graff-category-hero-content">
        <span class="graff-category-tag">GRAN COLECCIÓN DE AUTOR</span>
        <h2 class="graff-category-title">Catálogo de Creaciones Exclusivas</h2>
        <p class="graff-category-desc">
            Cada pieza encarna la devoción por la pureza aromática. Seleccioná cualquier creación para consultar sus notas sensoriales o solicitarla con nuestro empaque de cortesía.
        </p>
    </div>
</section>

<!-- BREADCRUMBS -->
<nav class="graff-breadcrumbs" aria-label="Navegación secundaria">
    <a href="<?= APP_URL ?>/index.php">Inicio</a>
    <span>/</span>
    <span class="current">Catálogo Completo</span>
</nav>

<!-- CATALOGUE MAIN SECTION -->
<main class="graff-section" style="padding-top:40px;">
    <!-- HEADER CREACIONES EMBLEMÁTICAS (SELECCIÓN DE LA MAISON) -->
    <div class="graff-section-header">
        <span class="graff-section-tag">SELECCIÓN DE LA MAISON</span>
        <h3 class="graff-section-title">Creaciones Emblemáticas</h3>
        <p class="graff-section-subtitle">
            Una curaduría de piezas insignes preparadas artesanalmente con empaque de firma y envío de cortesía.
        </p>
    </div>

    <!-- Pestañas de Navegación por Categoría -->
    <div class="graff-filter-container">
        <div class="graff-filter-tabs">
            <button class="graff-tab-btn <?= $cat_filtro === 0 ? 'active' : '' ?>" data-cat="all" onclick="filtrarCategoria('all')">
                Todas las Seleccionadas
            </button>
            <?php foreach ($categorias as $c): ?>
            <button class="graff-tab-btn <?= $cat_filtro === intval($c['id']) ? 'active' : '' ?>" data-cat="<?= $c['id'] ?>" onclick="filtrarCategoria(<?= $c['id'] ?>)">
                <?= sanitize($c['nombre']) ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Barra de Control: Buscador y Ordenamiento -->
        <div class="graff-filter-controls">
            <div class="graff-search-box">
                <i class="bi bi-search"></i>
                <input 
                    type="text" 
                    id="productSearchInput" 
                    class="graff-search-input" 
                    placeholder="Buscar por nombre, nota aromática o SKU..."
                    autocomplete="off"
                >
            </div>

            <div class="graff-sort-box">
                <label for="sortSelector"><i class="bi bi-filter"></i> Ordenar:</label>
                <select id="sortSelector" class="graff-sort-select" onchange="ordenarProductos(this.value)">
                    <option value="default">Recomendados</option>
                    <option value="price-asc">Precio: Menor a Mayor</option>
                    <option value="price-desc">Precio: Mayor a Menor</option>
                    <option value="name-asc">Nombre: A — Z</option>
                </select>
            </div>

            <div class="graff-count-badge" id="productCountBadge">
                Mostrando <?= count($productos) ?> creaciones
            </div>
        </div>
    </div>

    <!-- Cuadrícula de Productos Graff Style -->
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
                data-cat="<?= $p['categoria_id'] ?>"
                data-name="<?= strtolower(sanitize($p['nombre'])) ?>"
                data-sku="<?= strtolower(sanitize($p['sku'])) ?>"
                data-desc="<?= strtolower(sanitize($p['descripcion'] ?? '')) ?>"
                data-price="<?= floatval($p['precio_venta']) ?>"
            >
                <div class="graff-card-media">
                    <img src="<?= $imgUrl ?>" alt="<?= sanitize($p['nombre']) ?>" class="graff-card-img" loading="lazy">
                    <div class="graff-card-badges">
                        <span class="graff-badge graff-badge-cat"><?= sanitize($p['categoria']) ?></span>
                        <span class="graff-badge <?= $stockClass ?>"><?= $stockText ?></span>
                    </div>
                </div>

                <div class="graff-card-body">
                    <span class="graff-card-sku"><?= sanitize($p['sku']) ?></span>
                    <h4 class="graff-card-title"><?= sanitize($p['nombre']) ?></h4>
                    <p class="graff-card-desc"><?= sanitize($p['descripcion'] ?? 'Aroma puro y equilibrado para ambientes armoniosos.') ?></p>
                    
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
                            title="Ver detalles"
                            onclick='abrirModalInfo(<?= json_encode([
                                "id" => $p["id"],
                                "nombre" => $p["nombre"],
                                "sku" => $p["sku"],
                                "categoria" => $p["categoria"],
                                "descripcion" => $p["descripcion"] ?? "Composición aromática con notas botánicas naturales.",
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
</main>

<!-- EXPLORAR CATÁLOGOS INDIVIDUALES (CROSS-PROMOTION) -->
<section class="graff-other-collections">
    <div class="graff-other-container">
        <div class="graff-other-header">
            <span class="graff-section-tag">CATÁLOGOS DEDICADOS</span>
            <h3 class="graff-section-title">Explorá por Familia Olfativa</h3>
        </div>
        <div class="graff-other-grid">
            <a href="<?= APP_URL ?>/conos.php" class="graff-other-card" style="background-image:url('<?= APP_URL ?>/assets/img/graff_conos_luxury.jpg');">
                <div class="graff-other-card-content">
                    <span class="graff-other-card-tag">Catálogo N° 01</span>
                    <h4 class="graff-other-card-title">Sahumerios en Cono</h4>
                    <span class="graff-other-card-link">Ver Catálogo <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
            <a href="<?= APP_URL ?>/varillas.php" class="graff-other-card" style="background-image:url('<?= APP_URL ?>/assets/img/cat_varillas.jpg');">
                <div class="graff-other-card-content">
                    <span class="graff-other-card-tag">Catálogo N° 02</span>
                    <h4 class="graff-other-card-title">Varillas Ceremoniales</h4>
                    <span class="graff-other-card-link">Ver Catálogo <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
            <a href="<?= APP_URL ?>/fuentes.php" class="graff-other-card" style="background-image:url('<?= APP_URL ?>/assets/img/productos/fuente_zen.jpg');">
                <div class="graff-other-card-content">
                    <span class="graff-other-card-tag">Catálogo N° 03</span>
                    <h4 class="graff-other-card-title">Fuentes de Agua Zen</h4>
                    <span class="graff-other-card-link">Ver Catálogo <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
            <a href="<?= APP_URL ?>/atrapasuenos.php" class="graff-other-card" style="background-image:url('<?= APP_URL ?>/assets/img/productos/atrapasuenos.jpg');">
                <div class="graff-other-card-content">
                    <span class="graff-other-card-tag">Catálogo N° 04</span>
                    <h4 class="graff-other-card-title">Atrapasueños</h4>
                    <span class="graff-other-card-link">Ver Catálogo <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
        </div>
    </div>
</section>

<script>
// FILTRADO INTERACTIVO
function filtrarCategoria(catId) {
    const tabs = document.querySelectorAll('.graff-tab-btn');
    tabs.forEach(tab => {
        if (tab.getAttribute('data-cat') == catId) {
            tab.classList.add('active');
        } else {
            tab.classList.remove('active');
        }
    });

    const url = new URL(window.location.href);
    if (catId === 'all') {
        url.searchParams.delete('cat');
        url.searchParams.delete('categoria');
    } else {
        url.searchParams.set('cat', catId);
    }
    window.history.replaceState({}, '', url.toString());

    aplicarFiltros();
}

document.addEventListener('DOMContentLoaded', function() {
    <?php if ($cat_filtro > 0): ?>
    filtrarCategoria('<?= $cat_filtro ?>');
    <?php else: ?>
    aplicarFiltros();
    <?php endif; ?>
});

document.getElementById('productSearchInput')?.addEventListener('input', aplicarFiltros);

function aplicarFiltros() {
    const activeTab = document.querySelector('.graff-tab-btn.active');
    const selectedCat = activeTab ? activeTab.getAttribute('data-cat') : 'all';
    const searchVal = (document.getElementById('productSearchInput')?.value || '').toLowerCase().trim();

    const cards = document.querySelectorAll('.graff-product-card');
    let visibles = 0;

    cards.forEach(card => {
        const cardCat = card.getAttribute('data-cat');
        const cardName = card.getAttribute('data-name');
        const cardSku = card.getAttribute('data-sku');
        const cardDesc = card.getAttribute('data-desc');

        const coincideCat = (selectedCat === 'all' || cardCat === selectedCat);
        const coincideSearch = !searchVal || cardName.includes(searchVal) || cardSku.includes(searchVal) || cardDesc.includes(searchVal);

        if (coincideCat && coincideSearch) {
            card.style.display = 'flex';
            visibles++;
        } else {
            card.style.display = 'none';
        }
    });

    const badge = document.getElementById('productCountBadge');
    if (badge) {
        badge.textContent = `Mostrando ${visibles} de ${cards.length} creaciones`;
    }
}

// ORDENAMIENTO DE PRODUCTOS
function ordenarProductos(criterio) {
    const grid = document.getElementById('productsGrid');
    const cards = Array.from(grid.querySelectorAll('.graff-product-card'));

    cards.sort((a, b) => {
        const priceA = parseFloat(a.getAttribute('data-price')) || 0;
        const priceB = parseFloat(b.getAttribute('data-price')) || 0;
        const nameA = a.getAttribute('data-name') || '';
        const nameB = b.getAttribute('data-name') || '';

        switch (criterio) {
            case 'price-asc':
                return priceA - priceB;
            case 'price-desc':
                return priceB - priceA;
            case 'name-asc':
                return nameA.localeCompare(nameB);
            default:
                return parseInt(a.getAttribute('data-id')) - parseInt(b.getAttribute('data-id'));
        }
    });

    cards.forEach(card => grid.appendChild(card));
}
</script>

<?php require_once __DIR__ . '/includes/store_footer.php'; ?>
