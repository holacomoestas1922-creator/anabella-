<?php
require_once __DIR__ . '/includes/auth.php';
iniciar_sesion_app();

$comprar_id = intval($_GET['comprar_id'] ?? $_POST['comprar_id'] ?? 0);
$redirect   = $_GET['redirect'] ?? $_POST['redirect'] ?? '';

if (esta_logueado()) {
    if ($comprar_id > 0) {
        header('Location: ' . APP_URL . '/index.php?comprar_id=' . $comprar_id . '&comprar_ready=1');
    } elseif (!empty($redirect)) {
        header('Location: ' . $redirect);
    } else {
        header('Location: ' . ($_SESSION['rol'] === 'administrador' ? APP_URL . '/dashboard.php' : APP_URL . '/index.php'));
    }
    exit;
}

$error      = '';
$success    = '';
$lado_activo = $_POST['lado'] ?? $_GET['lado'] ?? 'admin'; // 'admin' | 'cliente'
$producto_comprar = null;

if ($comprar_id > 0) {
    try {
        $pdo = Database::getConnection();
        $s = $pdo->prepare("SELECT id, nombre, precio_venta FROM productos WHERE id = ?");
        $s->execute([$comprar_id]);
        $producto_comprar = $s->fetch();
    } catch (Exception $e) {}
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lado_activo = $_POST['lado'] ?? 'admin';

    if ($lado_activo === 'admin') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if (empty($username) || empty($password)) {
            $error = 'Completá todos los campos.';
        } else {
            $r = login_usuario($username, $password);
            if ($r['exito']) {
                header('Location: ' . ($comprar_id > 0 ? APP_URL.'/index.php?comprar_id='.$comprar_id.'&comprar_ready=1' : (!empty($redirect) ? $redirect : APP_URL.'/dashboard.php')));
                exit;
            } else { $error = $r['mensaje']; }
        }
    } else {
        $email    = trim($_POST['cliente_email'] ?? '');
        $password = $_POST['cliente_password'] ?? '';
        if (empty($email) || empty($password)) {
            $error = 'Completá todos los campos.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Ingresá un email válido.';
        } else {
            $r = login_cliente($email, $password);
            if ($r['exito']) {
                header('Location: ' . ($comprar_id > 0 ? APP_URL.'/index.php?comprar_id='.$comprar_id.'&comprar_ready=1' : (!empty($redirect) ? $redirect : APP_URL.'/index.php')));
                exit;
            } else { $error = $r['mensaje']; }
        }
    }
}

if (isset($_GET['msg']) && $_GET['msg'] === 'logout') {
    $success = '¡Hasta pronto! Sesión cerrada correctamente.';
}

$girado = ($lado_activo === 'cliente') ? 'girado' : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — Lila Zen</title>
    <meta name="description" content="Portal de acceso Lila Zen — Administradores y Clientes">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/main.css">
    <style>
        /* ══════════════════════════════════════════
           RESET & BASE
        ══════════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        .flip-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            position: relative;
            background: #0d0b18;
            overflow: hidden;
        }

        /* Fondo animado */
        .flip-bg-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
        }
        .orb-1 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(139,92,246,0.18), transparent 70%);
            top: -100px; left: -100px;
            animation: orbFloat1 8s ease-in-out infinite alternate;
        }
        .orb-2 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(2,132,199,0.14), transparent 70%);
            bottom: -80px; right: -80px;
            animation: orbFloat2 10s ease-in-out infinite alternate;
        }
        .orb-3 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(236,72,153,0.08), transparent 70%);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            animation: orbFloat3 12s ease-in-out infinite alternate;
        }
        @keyframes orbFloat1 { from { transform: translate(0,0) scale(1); } to { transform: translate(40px, 30px) scale(1.1); } }
        @keyframes orbFloat2 { from { transform: translate(0,0) scale(1); } to { transform: translate(-30px, -40px) scale(1.15); } }
        @keyframes orbFloat3 { from { transform: translate(-50%,-50%) scale(1); } to { transform: translate(-48%,-52%) scale(1.2); } }

        /* ══════════════════════════════════════════
           LOGO SUPERIOR
        ══════════════════════════════════════════ */
        .flip-brand {
            position: relative;
            z-index: 10;
            text-align: center;
            margin-bottom: 32px;
        }
        .flip-brand a {
            text-decoration: none;
            color: var(--text-secondary);
            font-size: 0.78rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 14px;
        }
        .flip-brand-logo {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(139,92,246,0.4);
            box-shadow: 0 0 20px rgba(139,92,246,0.25);
            margin: 0 auto 10px;
            display: block;
        }
        .flip-brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #d8b4fe, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .flip-brand-sub {
            font-size: 0.72rem;
            color: var(--text-muted);
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* ══════════════════════════════════════════
           SELECTOR DE MODO (CÍRCULO QUE GIRA)
        ══════════════════════════════════════════ */
        .modo-selector {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
        }
        .modo-label {
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.4s ease;
            min-width: 90px;
            text-align: center;
        }
        .modo-label.admin-label { color: #d8b4fe; text-align: right; }
        .modo-label.cliente-label { color: #7dd3fc; text-align: left; }
        .modo-label.dim { opacity: 0.35; }

        /* El círculo giratorio */
        .spin-toggle {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            cursor: pointer;
            position: relative;
            flex-shrink: 0;
            background: linear-gradient(135deg, #1a1030, #0f1929);
            border: 2px solid rgba(255,255,255,0.08);
            box-shadow: 0 0 0 4px rgba(139,92,246,0.15), 0 8px 32px rgba(0,0,0,0.5);
            transition: box-shadow 0.4s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .spin-toggle:hover {
            box-shadow: 0 0 0 6px rgba(139,92,246,0.25), 0 12px 40px rgba(0,0,0,0.6);
        }
        .spin-toggle.lado-cliente {
            box-shadow: 0 0 0 4px rgba(2,132,199,0.2), 0 8px 32px rgba(0,0,0,0.5);
        }
        .spin-toggle.lado-cliente:hover {
            box-shadow: 0 0 0 6px rgba(2,132,199,0.3), 0 12px 40px rgba(0,0,0,0.6);
        }

        /* Inner del círculo que gira */
        .spin-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.7s cubic-bezier(0.4, 0.2, 0.2, 1);
            transform-style: preserve-3d;
            position: relative;
        }
        .spin-inner.girado {
            transform: rotateY(180deg);
        }

        .spin-face {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 2px;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }
        .spin-face-front {
            background: linear-gradient(135deg, #7c3aed, #8b5cf6);
        }
        .spin-face-back {
            background: linear-gradient(135deg, #0284c7, #0ea5e9);
            transform: rotateY(180deg);
        }
        .spin-face i {
            font-size: 1.6rem;
            color: #fff;
        }
        .spin-face span {
            font-size: 0.52rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.8);
        }

        /* Flecha de "girar" */
        .spin-hint {
            position: absolute;
            bottom: -22px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 0.62rem;
            color: var(--text-muted);
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 4px;
            pointer-events: none;
        }
        .spin-hint i { font-size: 0.7rem; }

        /* ══════════════════════════════════════════
           FLIP CARD (TARJETA QUE GIRA)
        ══════════════════════════════════════════ */
        .flip-scene {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 430px;
            perspective: 1200px;
            margin-top: 12px;
        }

        .flip-card {
            width: 100%;
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.75s cubic-bezier(0.4, 0.2, 0.2, 1);
        }
        .flip-card.girado {
            transform: rotateY(180deg);
        }

        .flip-face {
            width: 100%;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            background: rgba(22, 18, 40, 0.92);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 32px 28px;
            box-shadow: 0 24px 64px rgba(0,0,0,0.5);
        }
        .flip-face-front {
            border: 1px solid rgba(139,92,246,0.2);
        }
        .flip-face-back {
            position: absolute;
            top: 0; left: 0;
            transform: rotateY(180deg);
            border: 1px solid rgba(2,132,199,0.2);
        }

        /* Acento de color superior de cada cara */
        .flip-face-front::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            border-radius: 24px 24px 0 0;
            background: linear-gradient(90deg, #7c3aed, #8b5cf6, #a78bfa);
        }
        .flip-face-back::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            border-radius: 24px 24px 0 0;
            background: linear-gradient(90deg, #0284c7, #0ea5e9, #38bdf8);
        }

        /* ══════════════════════════════════════════
           CONTENIDO DENTRO DE CADA CARA
        ══════════════════════════════════════════ */
        .face-header {
            text-align: center;
            margin-bottom: 26px;
        }
        .face-icon-badge {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: #fff;
            margin: 0 auto 12px;
        }
        .face-icon-badge.admin-badge { background: linear-gradient(135deg, #7c3aed, #8b5cf6); box-shadow: 0 6px 20px rgba(124,58,237,0.4); }
        .face-icon-badge.cliente-badge { background: linear-gradient(135deg, #0284c7, #0ea5e9); box-shadow: 0 6px 20px rgba(2,132,199,0.4); }

        .face-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 4px;
        }
        .face-subtitle {
            font-size: 0.78rem;
            color: var(--text-muted);
            letter-spacing: 0.5px;
        }

        /* Campos */
        .flip-field {
            margin-bottom: 16px;
        }
        .flip-field-label {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .flip-field-label.lbl-admin { color: #a78bfa; }
        .flip-field-label.lbl-cliente { color: #38bdf8; }

        .flip-input-wrap {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            overflow: hidden;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .flip-input-wrap:focus-within {
            border-color: rgba(139,92,246,0.5);
            box-shadow: 0 0 0 3px rgba(139,92,246,0.1);
        }
        .flip-input-wrap.cliente-focus:focus-within {
            border-color: rgba(2,132,199,0.5);
            box-shadow: 0 0 0 3px rgba(2,132,199,0.1);
        }
        .flip-input-icon {
            padding: 0 14px;
            color: var(--text-muted);
            font-size: 0.95rem;
            flex-shrink: 0;
        }
        .flip-input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            padding: 13px 4px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.88rem;
            color: var(--text-primary);
        }
        .flip-input::placeholder { color: var(--text-muted); opacity: 0.6; }
        .flip-toggle-pass {
            background: transparent;
            border: none;
            padding: 0 14px;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
        }
        .flip-toggle-pass:hover { color: var(--text-primary); }

        /* Botones submit */
        .flip-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 22px;
            transition: all 0.25s ease;
            letter-spacing: 0.3px;
        }
        .flip-btn-admin {
            background: linear-gradient(135deg, #7c3aed, #8b5cf6);
            box-shadow: 0 6px 22px rgba(124,58,237,0.4);
        }
        .flip-btn-admin:hover {
            box-shadow: 0 8px 28px rgba(124,58,237,0.55);
            transform: translateY(-1px);
        }
        .flip-btn-cliente {
            background: linear-gradient(135deg, #0284c7, #0ea5e9);
            box-shadow: 0 6px 22px rgba(2,132,199,0.4);
        }
        .flip-btn-cliente:hover {
            box-shadow: 0 8px 28px rgba(2,132,199,0.55);
            transform: translateY(-1px);
        }

        /* Demo badge */
        .flip-demo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 18px;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 0.79rem;
        }
        .flip-demo.demo-admin {
            background: rgba(139,92,246,0.1);
            border: 1px solid rgba(139,92,246,0.2);
            color: #c4b5fd;
        }
        .flip-demo.demo-cliente {
            background: rgba(2,132,199,0.1);
            border: 1px solid rgba(2,132,199,0.2);
            color: #7dd3fc;
        }
        .flip-demo-info { flex: 1; line-height: 1.5; }
        .flip-demo-btn {
            flex-shrink: 0;
            padding: 5px 11px;
            border: none;
            border-radius: 7px;
            font-size: 0.73rem;
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
            transition: all 0.2s;
        }
        .flip-demo-btn.btn-admin {
            background: rgba(139,92,246,0.25);
            color: #d8b4fe;
        }
        .flip-demo-btn.btn-admin:hover { background: rgba(139,92,246,0.45); color:#fff; }
        .flip-demo-btn.btn-cliente {
            background: rgba(2,132,199,0.25);
            color: #7dd3fc;
        }
        .flip-demo-btn.btn-cliente:hover { background: rgba(2,132,199,0.45); color:#fff; }

        /* Mensajes */
        .flip-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 0.83rem;
            margin-bottom: 18px;
            line-height: 1.4;
        }
        .flip-alert-error {
            background: rgba(239,68,68,0.12);
            border: 1px solid rgba(239,68,68,0.25);
            color: #fca5a5;
        }
        .flip-alert-success {
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.2);
            color: #86efac;
        }
        .flip-alert i { font-size: 1rem; margin-top: 1px; flex-shrink: 0; }

        /* Alerta de producto a comprar */
        .flip-product-banner {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            background: rgba(245,158,11,0.1);
            border: 1px solid rgba(245,158,11,0.25);
            border-radius: 10px;
            color: #fef3c7;
            font-size: 0.82rem;
            margin-bottom: 18px;
        }
        .flip-product-banner i { color: #f59e0b; font-size: 1.2rem; flex-shrink:0; }

        /* Footer */
        .flip-footer-note {
            position: relative;
            z-index: 10;
            margin-top: 24px;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        /* Animación de giro al hacer click */
        @keyframes pulseRing {
            0% { box-shadow: 0 0 0 0 rgba(139,92,246,0.4); }
            70% { box-shadow: 0 0 0 14px rgba(139,92,246,0); }
            100% { box-shadow: 0 0 0 0 rgba(139,92,246,0); }
        }
        .spin-toggle.pulse { animation: pulseRing 0.6s ease-out; }

        @keyframes spin360 { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .spinning { animation: spin360 0.7s cubic-bezier(0.4, 0.2, 0.2, 1) !important; }
    </style>
</head>
<body>
<div class="flip-page">
    <!-- Fondo -->
    <div class="flip-bg-orb orb-1"></div>
    <div class="flip-bg-orb orb-2"></div>
    <div class="flip-bg-orb orb-3"></div>

    <!-- Logo / Marca -->
    <div class="flip-brand">
        <a href="<?= APP_URL ?>/index.php">
            <i class="bi bi-arrow-left"></i> Volver a la Tienda
        </a>
        <img src="<?= APP_URL ?>/assets/logo.jpg" alt="Lila Zen Logo" class="flip-brand-logo">
        <div class="flip-brand-name">Lila Zen</div>
        <div class="flip-brand-sub">Boutique &amp; Inventario de Alta Gama</div>
    </div>

    <!-- ══ SELECTOR CIRCULAR QUE GIRA ══ -->
    <div class="modo-selector">
        <!-- Etiqueta Admin -->
        <div class="modo-label admin-label <?= $lado_activo === 'cliente' ? 'dim' : '' ?>" id="lblAdmin">
            <i class="bi bi-shield-lock-fill"></i> Administrador
        </div>

        <!-- El círculo giratorio -->
        <div style="position:relative; display:flex; flex-direction:column; align-items:center;">
            <div class="spin-toggle <?= $lado_activo === 'cliente' ? 'lado-cliente' : '' ?>"
                 id="spinToggle"
                 onclick="girarTodo()"
                 title="Click para cambiar de modo">
                <div class="spin-inner <?= $girado ?>" id="spinInner">
                    <div class="spin-face spin-face-front">
                        <i class="bi bi-shield-lock-fill"></i>
                        <span>Admin</span>
                    </div>
                    <div class="spin-face spin-face-back">
                        <i class="bi bi-person-circle"></i>
                        <span>Cliente</span>
                    </div>
                </div>
            </div>
            <span class="spin-hint">
                <i class="bi bi-arrow-repeat"></i> click para girar
            </span>
        </div>

        <!-- Etiqueta Cliente -->
        <div class="modo-label cliente-label <?= $lado_activo === 'admin' ? 'dim' : '' ?>" id="lblCliente">
            Cliente <i class="bi bi-person-circle"></i>
        </div>
    </div>

    <!-- ══ TARJETA QUE GIRA ══ -->
    <div class="flip-scene">
        <div class="flip-card <?= $girado ?>" id="flipCard">

            <!-- ▸ CARA FRENTE: ADMINISTRADOR -->
            <div class="flip-face flip-face-front">

                <?php if ($producto_comprar && $lado_activo === 'admin'): ?>
                <div class="flip-product-banner">
                    <i class="bi bi-bag-check-fill"></i>
                    <div>Iniciá sesión para comprar: <strong><?= sanitize($producto_comprar['nombre']) ?></strong> (<?= formatear_precio($producto_comprar['precio_venta']) ?>)</div>
                </div>
                <?php endif; ?>
                <?php if ($error && $lado_activo === 'admin'): ?>
                <div class="flip-alert flip-alert-error"><i class="bi bi-exclamation-triangle-fill"></i><?= sanitize($error) ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                <div class="flip-alert flip-alert-success"><i class="bi bi-check-circle-fill"></i><?= sanitize($success) ?></div>
                <?php endif; ?>

                <div class="face-header">
                    <div class="face-icon-badge admin-badge"><i class="bi bi-shield-lock-fill"></i></div>
                    <div class="face-title">Panel de Administración</div>
                    <div class="face-subtitle">Ingresá con tu usuario y contraseña</div>
                </div>

                <form method="POST" action="" id="formAdmin">
                    <input type="hidden" name="lado" value="admin">
                    <?php if ($comprar_id > 0): ?><input type="hidden" name="comprar_id" value="<?= $comprar_id ?>"><?php endif; ?>
                    <?php if (!empty($redirect)): ?><input type="hidden" name="redirect" value="<?= sanitize($redirect) ?>"><?php endif; ?>

                    <div class="flip-field">
                        <div class="flip-field-label lbl-admin"><i class="bi bi-person-fill"></i> Usuario</div>
                        <div class="flip-input-wrap">
                            <span class="flip-input-icon"><i class="bi bi-person"></i></span>
                            <input type="text" id="adminUser" name="username" class="flip-input"
                                   placeholder="Ingresá tu usuario"
                                   value="<?= sanitize($_POST['username'] ?? '') ?>"
                                   required autocomplete="username">
                        </div>
                    </div>

                    <div class="flip-field">
                        <div class="flip-field-label lbl-admin"><i class="bi bi-lock-fill"></i> Contraseña</div>
                        <div class="flip-input-wrap">
                            <span class="flip-input-icon"><i class="bi bi-lock"></i></span>
                            <input type="password" id="adminPass" name="password" class="flip-input"
                                   placeholder="Tu contraseña" required autocomplete="current-password">
                            <button type="button" class="flip-toggle-pass" onclick="toggleVer('adminPass', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="flip-btn flip-btn-admin" id="btnSubmitAdmin">
                        <i class="bi bi-shield-check"></i> Ingresar al Panel
                    </button>
                </form>

                <div class="flip-demo demo-admin">
                    <i class="bi bi-person-badge" style="font-size:1.1rem; flex-shrink:0;"></i>
                    <div class="flip-demo-info">
                        Usuario: <strong>admin</strong><br>Contraseña: <strong>123456</strong>
                    </div>
                    <button type="button" class="flip-demo-btn btn-admin" onclick="autoAdmin()">
                        <i class="bi bi-lightning-fill"></i> Usar
                    </button>
                </div>
            </div>

            <!-- ▸ CARA TRASERA: CLIENTE -->
            <div class="flip-face flip-face-back">

                <?php if ($producto_comprar && $lado_activo === 'cliente'): ?>
                <div class="flip-product-banner">
                    <i class="bi bi-bag-check-fill"></i>
                    <div>Iniciá sesión para comprar: <strong><?= sanitize($producto_comprar['nombre']) ?></strong> (<?= formatear_precio($producto_comprar['precio_venta']) ?>)</div>
                </div>
                <?php endif; ?>
                <?php if ($error && $lado_activo === 'cliente'): ?>
                <div class="flip-alert flip-alert-error"><i class="bi bi-exclamation-triangle-fill"></i><?= sanitize($error) ?></div>
                <?php endif; ?>

                <div class="face-header">
                    <div class="face-icon-badge cliente-badge"><i class="bi bi-person-circle"></i></div>
                    <div class="face-title">Portal de Clientes</div>
                    <div class="face-subtitle">Ingresá con tu correo y contraseña</div>
                </div>

                <form method="POST" action="" id="formCliente">
                    <input type="hidden" name="lado" value="cliente">
                    <?php if ($comprar_id > 0): ?><input type="hidden" name="comprar_id" value="<?= $comprar_id ?>"><?php endif; ?>
                    <?php if (!empty($redirect)): ?><input type="hidden" name="redirect" value="<?= sanitize($redirect) ?>"><?php endif; ?>

                    <div class="flip-field">
                        <div class="flip-field-label lbl-cliente"><i class="bi bi-envelope-fill"></i> Correo Electrónico</div>
                        <div class="flip-input-wrap cliente-focus">
                            <span class="flip-input-icon"><i class="bi bi-envelope"></i></span>
                            <input type="email" id="clienteEmail" name="cliente_email" class="flip-input"
                                   placeholder="tu@correo.com"
                                   value="<?= sanitize($_POST['cliente_email'] ?? '') ?>"
                                   required autocomplete="email">
                        </div>
                    </div>

                    <div class="flip-field">
                        <div class="flip-field-label lbl-cliente"><i class="bi bi-lock-fill"></i> Contraseña</div>
                        <div class="flip-input-wrap cliente-focus">
                            <span class="flip-input-icon"><i class="bi bi-lock"></i></span>
                            <input type="password" id="clientePass" name="cliente_password" class="flip-input"
                                   placeholder="Tu contraseña" required autocomplete="current-password">
                            <button type="button" class="flip-toggle-pass" onclick="toggleVer('clientePass', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="flip-btn flip-btn-cliente" id="btnSubmitCliente">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <?= $producto_comprar ? 'Iniciar Sesión y Comprar' : 'Ingresar a mi Cuenta' ?>
                    </button>
                </form>

                <div class="flip-demo demo-cliente">
                    <i class="bi bi-envelope" style="font-size:1.1rem; flex-shrink:0;"></i>
                    <div class="flip-demo-info">
                        Email: <strong>cliente@lilazen.com</strong><br>Contraseña: <strong>123456</strong>
                    </div>
                    <button type="button" class="flip-demo-btn btn-cliente" onclick="autoCliente()">
                        <i class="bi bi-lightning-fill"></i> Usar
                    </button>
                </div>
            </div>

        </div><!-- /flip-card -->
    </div><!-- /flip-scene -->

    <div class="flip-footer-note">
        <i class="bi bi-shield-lock"></i> Acceso seguro con sesión encriptada
    </div>
</div>

<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<script>
// ── Estado actual ───────────────────────────────
let ladoActual = '<?= $lado_activo ?>';

// Ajustar altura del flip-scene al panel más alto
function ajustarAltura() {
    const card    = document.getElementById('flipCard');
    const front   = card.querySelector('.flip-face-front');
    const back    = card.querySelector('.flip-face-back');
    // Hacer ambas visibles momentáneamente para medir
    back.style.visibility = 'hidden';
    back.style.position   = 'relative';
    back.style.transform  = 'none';
    const hFront = front.offsetHeight;
    const hBack  = back.offsetHeight;
    back.style.visibility = '';
    back.style.position   = '';
    back.style.transform  = '';
    card.style.height = Math.max(hFront, hBack) + 'px';
}

// ── GIRO PRINCIPAL ──────────────────────────────
function girarTodo() {
    const card      = document.getElementById('flipCard');
    const spinInner = document.getElementById('spinInner');
    const spinBall  = document.getElementById('spinToggle');
    const lblAdmin  = document.getElementById('lblAdmin');
    const lblCliente = document.getElementById('lblCliente');

    // Pulse ring
    spinBall.classList.add('pulse');
    setTimeout(() => spinBall.classList.remove('pulse'), 700);

    if (ladoActual === 'admin') {
        // → girar a cliente
        ladoActual = 'cliente';
        card.classList.add('girado');
        spinInner.classList.add('girado');
        spinBall.classList.add('lado-cliente');
        lblAdmin.classList.add('dim');
        lblCliente.classList.remove('dim');
    } else {
        // → girar a admin
        ladoActual = 'admin';
        card.classList.remove('girado');
        spinInner.classList.remove('girado');
        spinBall.classList.remove('lado-cliente');
        lblCliente.classList.add('dim');
        lblAdmin.classList.remove('dim');
    }
}

// ── Ver / Ocultar contraseña ────────────────────
function toggleVer(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

// ── Autocompletar Admin ─────────────────────────
function autoAdmin() {
    document.getElementById('adminUser').value = 'admin';
    document.getElementById('adminPass').value = '123456';
    const btn = event.currentTarget;
    btn.innerHTML = '<i class="bi bi-check-lg"></i> ¡Listo!';
    btn.style.background = 'rgba(34,197,94,0.35)';
    btn.style.color = '#86efac';
    setTimeout(() => document.getElementById('formAdmin').submit(), 650);
}

// ── Autocompletar Cliente ───────────────────────
function autoCliente() {
    document.getElementById('clienteEmail').value = 'cliente@lilazen.com';
    document.getElementById('clientePass').value  = '123456';
    const btn = event.currentTarget;
    btn.innerHTML = '<i class="bi bi-check-lg"></i> ¡Listo!';
    btn.style.background = 'rgba(34,197,94,0.35)';
    btn.style.color = '#86efac';
    setTimeout(() => document.getElementById('formCliente').submit(), 650);
}

// ── Loading al submit ───────────────────────────
document.getElementById('formAdmin')?.addEventListener('submit', () => {
    const btn = document.getElementById('btnSubmitAdmin');
    btn.innerHTML = '<i class="bi bi-arrow-repeat" style="animation:spin 1s linear infinite;display:inline-block"></i> Verificando...';
    btn.disabled = true;
});
document.getElementById('formCliente')?.addEventListener('submit', () => {
    const btn = document.getElementById('btnSubmitCliente');
    btn.innerHTML = '<i class="bi bi-arrow-repeat" style="animation:spin 1s linear infinite;display:inline-block"></i> Ingresando...';
    btn.disabled = true;
});

// Animación spin
const sty = document.createElement('style');
sty.textContent = '@keyframes spin{from{transform:rotate(0)}to{transform:rotate(360deg)}}';
document.head.appendChild(sty);

// Ajustar altura al cargar
window.addEventListener('load', ajustarAltura);
window.addEventListener('resize', ajustarAltura);
</script>
</body>
</html>
