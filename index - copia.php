<?php
// ==========================================================
// LILA ZEN — MAISON DE HAUTE AROMATHÉRAPIE (Graff Homepage)
// ==========================================================
require_once __DIR__ . '/includes/store_core.php';

$pagina_activa = 'inicio';
$titulo_pagina = 'Lila Zen — Haute Aromathérapie & Joyaux Botaniques | Maison de Haute Parfumerie';
$meta_desc = 'Descubrí las colecciones exclusivas de sahumerios puros, conos geométricos, resinas sagradas y elixires botánicos de la Maison Lila Zen.';

require_once __DIR__ . '/includes/store_header.php';
?>

<!-- HERO SECTION (Graff Style High Jewellery Campaign) -->
<section class="graff-hero">
    <div class="graff-hero-bg"></div>
    <div class="graff-hero-overlay"></div>
    <div class="graff-hero-content">
        <span class="graff-hero-tag">COLECCIÓN DE ALTA DISTINCIÓN • EDICIÓN 2026</span>
        <h2 class="graff-hero-title">EL ARTE SUPREMO DEL AROMA SAGRADO</h2>
        <p class="graff-hero-desc">
            Obras maestras de alta aromaterapia forjadas con la paciencia de la naturaleza y el rigor de la más refinada orfebrería botánica. Cada fragancia consagra tu templo personal.
        </p>
        <div class="graff-hero-btns">
            <a href="<?= APP_URL ?>/catalogo.php" class="btn-graff-primary">
                <i class="bi bi-gem"></i> Explorar Catálogo Exclusivo
            </a>
            <a href="#colecciones" class="btn-graff-ghost">
                Descubrir Colecciones
            </a>
        </div>
    </div>
</section>

<!-- SECCIÓN DE COLECCIONES CURADAS: ENLACES A CATÁLOGOS DEDICADOS (Graff Pillars) -->
<section class="graff-section" id="colecciones">
    <div class="graff-section-header">
        <span class="graff-section-tag">CATÁLOGOS EXCLUSIVOS</span>
        <h3 class="graff-section-title">Los Pilares de Lila Zen</h3>
        <p class="graff-section-subtitle">
            Cada familia olfativa cuenta con su propio catálogo especializado y universo sensorial. Explorá cada colección de forma independiente.
        </p>
    </div>

    <div class="graff-pillars-grid">
        <!-- Pilar 1 -> Catálogo de Conos -->
        <a href="<?= APP_URL ?>/conos.php" class="graff-pillar-card">
            <div class="graff-pillar-img" style="background-image:url('<?= APP_URL ?>/assets/img/graff_conos_luxury.jpg');"></div>
            <div class="graff-pillar-content">
                <span class="graff-pillar-subtitle">Catálogo N° 01 • Formas Geométricas</span>
                <h4 class="graff-pillar-title">Sahumerios en Cono</h4>
                <span class="graff-pillar-link">Entrar al Catálogo <i class="bi bi-arrow-right"></i></span>
            </div>
        </a>

        <!-- Pilar 2 -> Catálogo de Varillas -->
        <a href="<?= APP_URL ?>/varillas.php" class="graff-pillar-card">
            <div class="graff-pillar-img" style="background-image:url('<?= APP_URL ?>/assets/img/cat_varillas.jpg');"></div>
            <div class="graff-pillar-content">
                <span class="graff-pillar-subtitle">Catálogo N° 02 • Tradición Noble</span>
                <h4 class="graff-pillar-title">Varillas Ceremoniales</h4>
                <span class="graff-pillar-link">Entrar al Catálogo <i class="bi bi-arrow-right"></i></span>
            </div>
        </a>

        <!-- Pilar 3 -> Catálogo de Fuentes de Agua -->
        <a href="<?= APP_URL ?>/fuentes.php" class="graff-pillar-card">
            <div class="graff-pillar-img" style="background-image:url('<?= APP_URL ?>/assets/img/productos/fuente_zen.jpg');"></div>
            <div class="graff-pillar-content">
                <span class="graff-pillar-subtitle">Catálogo N° 03 • Flujo & Serenidad</span>
                <h4 class="graff-pillar-title">Fuentes de Agua Zen</h4>
                <span class="graff-pillar-link">Entrar al Catálogo <i class="bi bi-arrow-right"></i></span>
            </div>
        </a>

        <!-- Pilar 4 -> Catálogo de Atrapasueños -->
        <a href="<?= APP_URL ?>/atrapasuenos.php" class="graff-pillar-card">
            <div class="graff-pillar-img" style="background-image:url('<?= APP_URL ?>/assets/img/productos/atrapasuenos.jpg');"></div>
            <div class="graff-pillar-content">
                <span class="graff-pillar-subtitle">Catálogo N° 04 • Protección & Armonía</span>
                <h4 class="graff-pillar-title">Atrapasueños Sagrados</h4>
                <span class="graff-pillar-link">Entrar al Catálogo <i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>

    <!-- BOTÓN VER CATÁLOGO COMPLETO -->
    <div style="text-align:center; margin-top:48px;">
        <a href="<?= APP_URL ?>/catalogo.php" class="btn-graff-primary" style="padding:16px 44px;">
            <i class="bi bi-grid-3x3-gap"></i> Explorar Catálogo Completo (Todas las Creaciones)
        </a>
    </div>
</section>

<!-- SECCIÓN EDITORIAL STORYTELLING ("LA MAISON ZEN" - Graff Style) -->
<section class="graff-story-section" id="universo">
    <div class="graff-story-container">
        <div>
            <span class="graff-section-tag">EL ARTE DE LA CALMA ABSOLUTA</span>
            <h3 class="graff-story-quote">
                “El aroma supremo no solo perfuma un espacio: consagra el instante, apacigua la mente y despierta el templo interior.”
            </h3>
            <p class="graff-story-text">
                En Lila Zen concebimos cada sahumerio y resina como una joya botánica. Guiados por la misma exigencia que los grandes maestros joyeros, seleccionamos maderas nobles de sándalo silvestre, hojas puras de salvia blanca y resinas de copal recolectadas éticamente.
            </p>
            <p class="graff-story-text">
                Nuestras fórmulas no contienen químicos sintéticos ni derivados del petróleo, asegurando un humo sedoso, limpio y profundamente balsámico para tus momentos de contemplación y descanso.
            </p>

            <div class="graff-story-features">
                <div class="graff-feature-item">
                    <div class="graff-feature-icon"><i class="bi bi-flower1"></i></div>
                    <div>
                        <div class="graff-feature-title">Botánica 100% Pura</div>
                        <div class="graff-feature-desc">Esencias y resinas naturales seleccionadas sin conservantes.</div>
                    </div>
                </div>
                <div class="graff-feature-item">
                    <div class="graff-feature-icon"><i class="bi bi-shield-check"></i></div>
                    <div>
                        <div class="graff-feature-title">Elaboración Artesanal</div>
                        <div class="graff-feature-desc">Cada varilla y cono moldeado con paciencia y maestría ancestral.</div>
                    </div>
                </div>
            </div>

            <div style="margin-top:36px;">
                <a href="<?= APP_URL ?>/casa-zen.php" class="btn-graff-outline" style="border-color:rgba(226,201,141,0.6); color:#ffffff;">
                    Conocer la Filosofía de la Maison <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="graff-story-media">
            <img src="<?= APP_URL ?>/assets/img/graff_hero_luxury.jpg" alt="Atelier Maison Lila Zen" loading="lazy">
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/store_footer.php'; ?>
