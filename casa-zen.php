<?php
// ==========================================================
// LILA ZEN — LA MAISON ZEN & ATELIER (Graff Style Heritage)
// ==========================================================
require_once __DIR__ . '/includes/store_core.php';

$pagina_activa = 'casa-zen';
$titulo_pagina = 'La Maison Zen — Filosofía, Atelier & Compromiso | Lila Zen';
$meta_desc = 'Conocé el origen, la filosofía botánica y la excelencia artesanal detrás de las creaciones aromáticas de la Maison Lila Zen.';

require_once __DIR__ . '/includes/store_header.php';
?>

<!-- HERITAGE HERO BANNER -->
<section class="graff-category-hero">
    <div class="graff-category-hero-bg" style="background-image:url('<?= APP_URL ?>/assets/img/graff_hero_luxury.jpg');"></div>
    <div class="graff-category-hero-overlay"></div>
    <div class="graff-category-hero-content">
        <span class="graff-category-tag">HISTORIA & HERENCIA DE FIRMA</span>
        <h2 class="graff-category-title">La Maison Lila Zen</h2>
        <p class="graff-category-desc">
            Nacida de la veneración por la naturaleza y la búsqueda de los aromas más nobles de la tierra. Un atelier consagrado a la alta orfebrería botánica.
        </p>
    </div>
</section>

<!-- BREADCRUMBS -->
<nav class="graff-breadcrumbs" aria-label="Navegación secundaria">
    <a href="<?= APP_URL ?>/index.php">Inicio</a>
    <span>/</span>
    <span class="current">La Maison Zen</span>
</nav>

<!-- EDITORIAL SECTION 1: EL ORIGEN -->
<section class="graff-story-section" style="border:none; padding:100px 48px;">
    <div class="graff-story-container">
        <div>
            <span class="graff-section-tag">EL ARTE DE LA CALMA ABSOLUTA</span>
            <h3 class="graff-story-quote">
                “El verdadero aroma no se limita a perfumar un espacio: consagra el instante, apacigua la mente y despierta el templo interior.”
            </h3>
            <p class="graff-story-text">
                En Lila Zen concebimos cada sahumerio, resina y elixir como una joya viva. Guiados por la misma paciencia y disciplina que los legendarios maestros orfebres, recorremos regiones sagradas para seleccionar ingredientes de pureza irrepetible: maderas nobles de sándalo de Mysore, lágrimas de copal blanco silvestre y aceites puros extraídos de cosechas sustentables.
            </p>
            <p class="graff-story-text">
                Nuestras fórmulas prescinden rigurosamente de derivados del petróleo, combustiones sintéticas y fragancias artificiales, garantizando un humo sedoso, limpio y profundamente balsámico.
            </p>

            <div class="graff-story-features">
                <div class="graff-feature-item">
                    <div class="graff-feature-icon"><i class="bi bi-flower1"></i></div>
                    <div>
                        <div class="graff-feature-title">Botánica 100% Pura</div>
                        <div class="graff-feature-desc">Esencias y resinas silvestres seleccionadas sin aditivos sintéticos.</div>
                    </div>
                </div>
                <div class="graff-feature-item">
                    <div class="graff-feature-icon"><i class="bi bi-shield-check"></i></div>
                    <div>
                        <div class="graff-feature-title">Maestría de Autor</div>
                        <div class="graff-feature-desc">Cada varilla y cono esculpido con devoción en lotes limitados.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="graff-story-media">
            <img src="<?= APP_URL ?>/assets/img/graff_hero_luxury.jpg" alt="Atelier Maison Lila Zen" loading="lazy">
        </div>
    </div>
</section>

<!-- SECTION 2: PILARES DE EXCELENCIA -->
<section class="graff-section" style="background:#ffffff; border-top:1px solid var(--store-border); border-bottom:1px solid var(--store-border);">
    <div class="graff-section-header">
        <span class="graff-section-tag">COMPROMISOS DE LA MAISON</span>
        <h3 class="graff-section-title">Nuestros Cuatro Pilares</h3>
        <p class="graff-section-subtitle">
            Estándares inflexibles en cada etapa, desde la recolección botánica hasta la entrega de cortesía en tu residencia.
        </p>
    </div>

    <div class="graff-services-grid">
        <div class="graff-service-card">
            <i class="bi bi-gem graff-service-icon"></i>
            <h4 class="graff-service-title">Selección de Gemas Botánicas</h4>
            <p class="graff-service-desc">Solo aceptamos resinas y maderas de grado ceremonial superior, recolectadas en su momento astrológico y botánico óptimo.</p>
        </div>
        <div class="graff-service-card">
            <i class="bi bi-box-seam graff-service-icon"></i>
            <h4 class="graff-service-title">Empaque de Firma Graff Style</h4>
            <p class="graff-service-desc">Cajas rígidas verde esmeralda con sellos caligráficos en lacre dorado y lazo de seda hecho a mano.</p>
        </div>
        <div class="graff-service-card">
            <i class="bi bi-patch-check graff-service-icon"></i>
            <h4 class="graff-service-title">Trazabilidad Total</h4>
            <p class="graff-service-desc">Respeto absoluto por las comunidades de origen y reforestación de especies aromáticas en peligro.</p>
        </div>
        <div class="graff-service-card">
            <i class="bi bi-headset graff-service-icon"></i>
            <h4 class="graff-service-title">Concierge Privado</h4>
            <p class="graff-service-desc">Asesoramiento personalizado para curar el perfil olfativo de residencias particulares, yates y estudios holísticos.</p>
        </div>
    </div>
</section>

<!-- CTA SECTION TO CATALOGUES -->
<section class="graff-section" style="text-align:center; padding:90px 24px; background:var(--store-bg-cream);">
    <span class="graff-section-tag">EL VIAJE SENSORIAL COMIENZA</span>
    <h3 class="graff-section-title">Descubrí Nuestras Creaciones</h3>
    <p class="graff-section-subtitle" style="margin-bottom:36px;">
        Navegá por nuestros catálogos especializados y encontrá la pieza indicada para tu santuario.
    </p>
    <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
        <a href="<?= APP_URL ?>/catalogo.php" class="btn-graff-primary">
            <i class="bi bi-gem"></i> Ver Catálogo Completo
        </a>
        <a href="<?= APP_URL ?>/conos.php" class="btn-graff-outline">
            Catálogo de Conos
        </a>
        <a href="<?= APP_URL ?>/varillas.php" class="btn-graff-outline">
            Catálogo de Varillas
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/store_footer.php'; ?>
