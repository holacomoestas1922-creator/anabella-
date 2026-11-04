-- ============================================
-- LILA ZEN - Sistema de Inventario
-- Base de Datos: lila_zen
-- ============================================

CREATE DATABASE IF NOT EXISTS lila_zen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lila_zen;

-- ============================================
-- TABLA: roles
-- ============================================
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO roles (nombre, descripcion) VALUES
('administrador', 'Acceso total al sistema'),
('operador', 'Acceso limitado a operaciones de inventario'),
('cliente', 'Cliente registrado de la tienda');

-- ============================================
-- TABLA: usuarios
-- ============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol_id INT NOT NULL DEFAULT 2,
    estado ENUM('activo','inactivo','suspendido') DEFAULT 'activo',
    ultimo_login DATETIME NULL,
    token_reset VARCHAR(255) NULL,
    token_expira DATETIME NULL,
    avatar VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (rol_id) REFERENCES roles(id)
) ENGINE=InnoDB;

-- Usuario administrador por defecto (usuario: admin / contrasena: 123456)
INSERT INTO usuarios (nombre, apellido, email, username, password, rol_id, estado) VALUES
('Admin', 'Lila Zen', 'admin@lilazen.com', 'admin', '$2y$12$hTjqrnJh.Qv.uG/x8V/5reZLIvbc8q4X1ZOB9c9GpVttghJlrErTe', 1, 'activo');

-- ============================================
-- TABLA: sesiones_activas
-- ============================================
CREATE TABLE IF NOT EXISTS sesiones_activas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    session_token VARCHAR(255) NOT NULL UNIQUE,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- TABLA: clientes
-- ============================================
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(30) NULL,
    direccion TEXT NULL,
    ciudad VARCHAR(100) NULL,
    provincia VARCHAR(100) NULL,
    estado ENUM('activo','inactivo','suspendido') DEFAULT 'activo',
    ultimo_login DATETIME NULL,
    token_reset VARCHAR(255) NULL,
    token_expira DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Cliente de ejemplo (email: cliente@lilazen.com / contrasena: 123456)
INSERT INTO clientes (nombre, apellido, email, password, telefono, ciudad, provincia, estado) VALUES
('María', 'González', 'cliente@lilazen.com', '$2y$12$hTjqrnJh.Qv.uG/x8V/5reZLIvbc8q4X1ZOB9c9GpVttghJlrErTe', '011-5555-9999', 'Buenos Aires', 'Buenos Aires', 'activo');

-- ============================================
-- TABLA: pedidos_clientes
-- ============================================
CREATE TABLE IF NOT EXISTS pedidos_clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    referencia VARCHAR(30) NOT NULL,
    cliente_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    precio_unitario DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    metodo_pago VARCHAR(50) DEFAULT 'tarjeta_credito',
    tarjeta_tipo VARCHAR(30) NULL,
    tarjeta_ultimos4 VARCHAR(4) NULL,
    cuotas INT DEFAULT 1,
    direccion TEXT NULL,
    notas TEXT NULL,
    estado ENUM('pendiente','confirmado','enviado','entregado','cancelado') DEFAULT 'pendiente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_referencia (referencia),
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB;

-- ============================================
-- TABLA: categorias
-- ============================================
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT,
    color VARCHAR(7) DEFAULT '#8b5cf6',
    icono VARCHAR(50) DEFAULT 'bi-tag',
    estado ENUM('activa','inactiva') DEFAULT 'activa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO categorias (nombre, descripcion, color, icono) VALUES
('Sahumerios en Cono', 'Sahumerios en forma de cono', '#8b5cf6', 'bi-triangle'),
('Sahumerios en Varilla', 'Sahumerios en varilla tradicional', '#a855f7', 'bi-rulers'),
('Fuentes de Agua', 'Fuentes de agua zen y cascadas para armonizar tu espacio', '#0284c7', 'bi-water'),
('Atrapasueños', 'Atrapasueños artesanales tejidos con plumas sagradas y gemas naturales', '#8b5cf6', 'bi-circle'),
('Portasahumerios', 'Soportes y quemadores', '#c4b5fd', 'bi-star'),
('Sal de Himalaya', 'Productos de sal himalaya', '#d8b4fe', 'bi-gem'),
('Kits y Sets', 'Conjuntos y combos especiales', '#ede9fe', 'bi-gift'),
('Kits Aromanza', 'Kits especiales de aromaterapia y momentos sagrados', '#8b5cf6', 'bi-gift'),
('Línea Mágicos', 'Sahumerios de notas florales y místicas para la paz y armonía', '#a855f7', 'bi-stars'),
('Palo Santo', 'Madera sagrada de Palo Santo con esencias naturales combinadas', '#d97706', 'bi-tree'),
('Tibetanos Premium', 'Sahumerios artesanales de tradición tibetana y materias primas puras', '#7c3aed', 'bi-fire'),
('Línea Elixir / Luxury', 'Creaciones olfativas de alta gama inspiradas en perfumería fina', '#c026d3', 'bi-gem'),
('Yagra', 'Resinas puras de Yagra de atracción y consagración botánica', '#9333ea', 'bi-sparkles'),
('Línea Emociones', 'Aromaterapia emocional para armonizar estados del alma', '#ec4899', 'bi-heart'),
('Formatos Especiales', 'Esferas mágicas orgánicas y bombitas de defumación activa', '#06b6d4', 'bi-circle'),
('Ambientadores', 'Difusores ambientales y envases cilíndricos de formulación exclusiva', '#10b981', 'bi-wind'),
('Accesorios', 'Portasahumerios, soportes, quemadores y piezas circulares de madera', '#64748b', 'bi-box-seam');

-- ============================================
-- TABLA: proveedores
-- ============================================
CREATE TABLE IF NOT EXISTS proveedores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    razon_social VARCHAR(200) NULL,
    cuit VARCHAR(20) NULL,
    contacto_nombre VARCHAR(100) NULL,
    email VARCHAR(150) NULL,
    telefono VARCHAR(30) NULL,
    direccion TEXT NULL,
    ciudad VARCHAR(100) NULL,
    provincia VARCHAR(100) NULL,
    pais VARCHAR(100) DEFAULT 'Argentina',
    web VARCHAR(255) NULL,
    notas TEXT NULL,
    estado ENUM('activo','inactivo') DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO proveedores (nombre, contacto_nombre, email, telefono, ciudad, provincia) VALUES
('Aromas del Mundo', 'Carlos Sanchez', 'carlos@aromasdelmundo.com', '011-4555-1234', 'Buenos Aires', 'Buenos Aires'),
('Zen Import S.A.', 'Maria Lopez', 'ventas@zenimport.com.ar', '351-456-7890', 'Cordoba', 'Cordoba'),
('Naturaleza Mistica', 'Ana Gomez', 'ana@naturalezamistica.com', '0261-789-0123', 'Mendoza', 'Mendoza');

-- ============================================
-- TABLA: productos
-- ============================================
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(50) NOT NULL UNIQUE,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT NULL,
    categoria_id INT NOT NULL,
    proveedor_id INT NULL,
    precio_compra DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    precio_venta DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock_actual INT NOT NULL DEFAULT 0,
    stock_minimo INT NOT NULL DEFAULT 5,
    unidad_medida VARCHAR(30) DEFAULT 'unidad',
    imagen VARCHAR(255) NULL,
    codigo_barras VARCHAR(100) NULL,
    peso DECIMAL(8,3) NULL,
    estado ENUM('activo','inactivo') DEFAULT 'activo',
    fecha_alta DATE NOT NULL,
    notas TEXT NULL,
    created_by INT NULL,
    updated_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id),
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES usuarios(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO productos (sku, nombre, descripcion, categoria_id, proveedor_id, precio_compra, precio_venta, stock_actual, stock_minimo, unidad_medida, imagen, fecha_alta, created_by) VALUES
('SAH-CON-001', 'Cono Sandalo Premium', 'Sahumerio en cono de sandalo natural, aroma relajante y duradero', 1, 1, 150.00, 350.00, 45, 10, 'caja x12', 'cono_momentos.webp', CURDATE(), 1),
('SAH-CON-002', 'Cono Lavanda Zen', 'Cono de lavanda con propiedades calmantes, ideal para meditacion', 1, 1, 120.00, 280.00, 30, 10, 'caja x12', 'conos_cascada.jpg', CURDATE(), 1),
('SAH-CON-003', 'Conos Cascada Humo Invertido Palo Santo', 'Conos especialmente perforados para fuentes de reflujo. Densas estelas de humo blanco con la sagrada vibración del Palo Santo y toques de vainilla.', 1, 1, 220.00, 480.00, 35, 8, 'Caja x10', 'cono_cascada_humo.jpg', CURDATE(), 1),
('SAH-CON-004', 'Conos Aromáticos Ramillete de Rosas & Miel', 'Alquimia dulce y floral formulada con pétalos triturados de rosa damascena y extracto melífero. Atrae afecto, calma y templanza al hogar.', 1, 2, 180.00, 390.00, 25, 5, 'Caja x12', 'cono_sahumerio.jpg', CURDATE(), 1),
('SAH-CON-005', 'Conos Tibetanos Mirra & Copal Ceremonial', 'Resinas puras prensadas según métodos ancestrales tibetanos. Humo balsámico de combustión lenta para meditación profunda y limpieza áurica.', 1, 3, 260.00, 560.00, 40, 10, 'Caja x10', 'incense_smoke.jpg', CURDATE(), 1),
('SAH-CON-006', 'Conos Alquimia Zen Siete Chakras', 'Variedad armonizadora de conos formulados para cada centro energético. Notas amaderadas, florales y cítricas que equilibran los meridianos sutiles.', 1, 1, 290.00, 620.00, 30, 8, 'Caja x14', 'cono_momentos.webp', CURDATE(), 1),
('SAH-CON-DEF', 'Conos de Defumación Activa Salvia Blanca & Ruda', 'Conos densos de resinas botánicas, ruda y salvia blanca para purificación y descarga energética en el hogar.', 1, 1, 200.00, 450.00, 30, 8, 'Caja x10', 'cono_cascada_humo.jpg', CURDATE(), 1),
('SAH-CON-SAN', 'Conos Cascada de Humo Sándalo Hindú & Vainilla', 'Conos perforados para cascada de humo inverso con aroma aterciopelado de sándalo oriental y vainilla dulce.', 1, 2, 220.00, 490.00, 28, 6, 'Caja x12', 'conos_cascada.jpg', CURDATE(), 1),
('SAH-CON-YAG', 'Conos Botánicos Yagra & Canela de la Abundancia', 'Fórmula ceremonial de resina pura de Yagra combinada con canela de Ceilán para invocar la energía de la prosperidad.', 1, 3, 240.00, 520.00, 35, 8, 'Caja x10', 'cono_sahumerio.jpg', CURDATE(), 1),
('SAH-CON-JAZ', 'Conos Aromáticos Flor de Jazmín & Azahares de la Paz', 'Notas florales de jazmín nocturno y azahares frescos. Ideal para crear una atmósfera relajante antes del descanso.', 1, 1, 190.00, 420.00, 40, 8, 'Caja x12', 'cono_momentos.webp', CURDATE(), 1),
('SAH-VAR-001', 'Varilla Nag Champa', 'Varilla clasica Nag Champa, la mas popular del mundo', 2, 2, 80.00, 200.00, 120, 20, 'caja x20', 'sahumerio_chakras_real.jpg', CURDATE(), 1),
('SAH-VAR-002', 'Varilla Mirra y Oro', 'Varilla de mirra con toques dorados, aroma sagrado', 2, 2, 90.00, 220.00, 85, 15, 'caja x20', 'sahumerio_varillas_real.jpg', CURDATE(), 1),
('SAH-VAR-003', 'Varillas Salvia Blanca Sagrada & Romero Silvestre', 'Hojas secas de salvia blanca americana y flores de romero de montaña sobre alma de bambú. Poderosa defumación herbal para despejar densidades.', 2, 3, 140.00, 320.00, 60, 12, 'Caja x15', 'varillas_salvia_sandalo.jpg', CURDATE(), 1),
('SAH-VAR-004', 'Varillas Flor de Loto & Jazmín de Medianoche', 'Ramillete floral exquisito con aceites esenciales destilados al vapor. Despierta la serenidad, la dulzura y el descanso reparador.', 2, 1, 130.00, 290.00, 50, 10, 'Caja x20', 'sahumerio_flores.jpg', CURDATE(), 1),
('SAH-VAR-005', 'Varillas Tibetanas Oro Puro & Sándalo Blanco', 'Varillas artesanales sin alma de madera, prensadas en monasterio con sándalo blanco puro de Mysore y toques áureos botánicos.', 2, 2, 220.00, 490.00, 40, 8, 'Caja x15', 'tibetanos_oro.jpg', CURDATE(), 1),
('SAH-VAR-006', 'Varillas Palo Santo Puro & Yagra Consagrada', 'Fusión botánica de madera sagrada recolectada de forma sostenible y resina de Yagra hindú, invocando prosperidad y bendiciones.', 2, 3, 160.00, 360.00, 45, 10, 'Caja x12', 'palo_santo.jpg', CURDATE(), 1),
('SAH-VAR-MAS', 'Varillas Masala Artesanal Patchouli & Ámbar Místico', 'Varillas masala prensadas a mano con resina pura de patchouli oriental y notas cálidas de ámbar sagrado.', 2, 1, 170.00, 380.00, 50, 10, 'Caja x15', 'sahumerio_chakras_real.jpg', CURDATE(), 1),
('SAH-VAR-EUC', 'Varillas Defumación Sagrada Eucalipto & Menta Silvestre', 'Esencias frescas de eucalipto medicinal y hojas de menta para despejar vías respiratorias y oxigenar el entorno.', 2, 2, 150.00, 340.00, 55, 10, 'Caja x15', 'varillas_salvia_sandalo.jpg', CURDATE(), 1),
('FUE-ZEN-CAS', 'Fuente de Agua Zen Cascada Iluminada', 'Fuente escultórica de agua en cascada con iluminación LED cálida y bomba silenciosa.', 3, 1, 6500.00, 14500.00, 12, 3, 'Pieza', 'fuente_zen_cascada.jpg', CURDATE(), 1),
('FUE-BUD-SIL', 'Fuente de Agua Buda Meditación Silenciosa', 'Escultura de Buda en meditación con cuenco de agua vertedora y sonido relajante.', 3, 1, 8200.00, 18900.00, 8, 3, 'Pieza', 'fuente_buda_luz.jpg', CURDATE(), 1),
('FUE-PDR-NAT', 'Fuente de Agua Rocas de Río & Cuenco Cerámico', 'Composición orgánica con piedras naturales de río pulidas y bomba de recirculación ultrasilenciosa. Armoniza ambientes con el sonido del agua cristalina.', 3, 2, 5200.00, 11900.00, 10, 3, 'Pieza', 'fuente_rocas_zen.jpg', CURDATE(), 1),
('FUE-LOT-CRIS', 'Fuente de Agua Flor de Loto con Esfera de Cristal LED', 'Escultura en resina noble símil arenisca con flor de loto central y esfera de cristal facetada que gira con el flujo continuo del agua, iluminada por LED cálido.', 3, 1, 7400.00, 16800.00, 7, 2, 'Pieza', 'fuente_buda.jpg', CURDATE(), 1),
('FUE-BAM-MIN', 'Fuente Zen Minimalista Bambú Sagrado de Mesa', 'Diseño minimalista de inspiración japonesa con cañas de bambú natural tratadas y base esmaltada. El murmullo del agua induce una relajación instantánea.', 3, 2, 4800.00, 10500.00, 12, 3, 'Pieza', 'fuente_zen.jpg', CURDATE(), 1),
('FUE-CAN-DOB', 'Fuente Cascada Doble Cántaros Místicos', 'Fuente vertical con tres niveles de cántaros cerámicos rústicos que vierten agua en cascada suave y continua. Ideal para salas de yoga, spas y salas de estar.', 3, 3, 6900.00, 15400.00, 6, 2, 'Pieza', 'fuente_zen_cascada.jpg', CURDATE(), 1),
('ATR-ART-PLU', 'Atrapasueños Artesanal Plumas Naturales y Cuarzo', 'Tejido circular ancestral con aro de sauce, cuarzo blanco central y plumas naturales.', 4, 1, 1900.00, 4200.00, 18, 3, 'Unidad', 'atrapasuenos.jpg', CURDATE(), 1),
('ATR-MAC-BLA', 'Atrapasueños Sagrado Mandala Macramé Blanco', 'Diseño bohemio contemporáneo en hilo de algodón puro con flecos suaves y cuentas de madera.', 4, 1, 2200.00, 4800.00, 15, 3, 'Unidad', 'atrapasuenos_blanco.jpg', CURDATE(), 1),
('ATR-CHK-SEM', 'Atrapasueños Siete Chakras Piedras Semipreciosas', 'Aro armonizador con siete gemas minerales correspondientes a los centros energéticos.', 4, 1, 2500.00, 5200.00, 14, 3, 'Unidad', 'atrapasuenos_chakras.jpg', CURDATE(), 1),
('ATR-LUN-AMA', 'Atrapasueños Luna Creciente & Geoda de Amatista', 'Diseño celestial en aro con forma de medialuna recubierto de terciopelo morado, red tejida a mano con chip de amatista natural y plumas lilas y blancas.', 4, 3, 2400.00, 5400.00, 16, 4, 'Unidad', 'atrapasuenos_lunar.jpg', CURDATE(), 1),
('ATR-ARB-VID', 'Atrapasueños Árbol de la Vida Cobre & Piedras Naturales', 'Tejido central que representa las raíces y ramas del Árbol de la Vida en alambre de cobre puro, adornado con hojas de cuarzo verde y jade.', 4, 1, 2800.00, 6100.00, 12, 3, 'Unidad', 'atrapasuenos_chakras.jpg', CURDATE(), 1),
('ATR-TUR-PAV', 'Atrapasueños Bohemio Turquesa & Plumas de Pavo Real', 'Aro de mimbre natural con hilo turquesa y cuentas de madera talladas. Caída de plumas ceremoniales con tonos iridiscentes verdes y azules.', 4, 2, 2100.00, 4700.00, 18, 4, 'Unidad', 'atrapasuenos_blanco.jpg', CURDATE(), 1),
('ATR-MIN-DOR', 'Atrapasueños Miniatura Coche & Altar Dorado Solar', 'Pieza pequeña compacta de 7 cm de diámetro para vehículos, cabeceras o altares personales. Aro metálico bañado en oro con piedra solar central.', 4, 1, 1200.00, 2800.00, 25, 5, 'Unidad', 'atrapasuenos.jpg', CURDATE(), 1),
-- Colección Oficial Instagram @lilazen.deco
('CON-CAS-CUE', 'Portasahumerio Cerámico Cascada de Conos con Humo Descendente', 'Pieza artesanal de cerámica esmaltada en tonos arcilla para conos de reflujo. El humo denso desciende como una cascada mágica serenando el espacio.', 5, 1, 1700.00, 3800.00, 20, 4, 'Set con 5 conos', 'ig_cono_cascada_cuenco.jpg', CURDATE(), 1),
('CON-LUN-RAN', 'Quemador de Conos & Varillas Luna de Madera Ranurada', 'Base circular de madera maciza grabada a láser con motivos botánicos y ranuras zen para conos y varillas. Diseño exclusivo Lila Zen.', 5, 2, 1300.00, 2900.00, 24, 5, 'Unidad', 'ig_portaconos_luna_madera.jpg', CURDATE(), 1),
('CON-SET-COF', 'Cofre Regalo Cascada Zen Cerámica con Conos Aromáticos', 'Presentación especial de regalo en cofre con viruta natural. Incluye quemador de cascada cerámico, caja de conos aromáticos y amuleto protector.', 7, 1, 2200.00, 4900.00, 15, 3, 'Cofre x1', 'ig_set_cascada_conos.jpg', CURDATE(), 1),
('CON-HOR-OJO', 'Hornillo Cerámico Calado Ojo Turco para Conos & Aceites', 'Hornillo artesanal en cerámica beige con orificios geométricos iluminados por vela y grabado protector del Ojo Turco. Apto para conos y esencias.', 17, 3, 1600.00, 3500.00, 18, 4, 'Pieza', 'ig_hornillo_ojo_turco.jpg', CURDATE(), 1),
('VAR-MAG-ARO', 'Sahumerios Mágicos Aromanza — Edición Alquimia Mística', 'Sahumerios de alta pureza botánica con fragancias consagradas a la transmutación y paz mental. Ilustración clásica de magos alquímicos.', 2, 1, 380.00, 850.00, 55, 10, 'Caja x10', 'ig_sahumerios_magicos_aromanza.jpg', CURDATE(), 1),
('VAR-NUN-NAT', 'Sahumerios Nuna Naturales Aromaterapia Emocional', 'Línea botánica Nuna elaborada con hierbas serranas, maderas finas y resinas puras. Humo sedoso y prolongado para armonizar momentos de quietud.', 2, 2, 340.00, 750.00, 60, 12, 'Caja x8', 'ig_varillas_nuna_alquimia.jpg', CURDATE(), 1),
('VAR-POR-LUN', 'Portasahumerio Luna Creciente en Madera Grabada a Fuego', 'Portasahumerio en forma de medialuna tallado con delicados ramilletes de lavanda y flores silvestres. Calidez artesanal para tu altar personal.', 5, 3, 1150.00, 2600.00, 25, 5, 'Unidad', 'ig_varilla_luna_madera.jpg', CURDATE(), 1),
('VAR-ESP-CHK', 'Portasahumerio Espiral Metálico Siete Chakras & Ojo Turco', 'Estructura espiralada de metal plateado con piedras energéticas de los 7 centros y talismán de ojo turco. Incluye varillas botánicas de regalo.', 5, 1, 1400.00, 3200.00, 22, 5, 'Unidad', 'ig_varilla_espiral_chakras.jpg', CURDATE(), 1),
('FUE-ROC-ESC', 'Fuente de Agua Zen Rocas Escalonadas con Cuencos', 'Piedras oscuras superpuestas con tres cuencos que vierten agua suavemente en circuito cerrado. Base circular negra con bomba silenciosa.', 3, 2, 7500.00, 16500.00, 8, 2, 'Pieza', 'ig_fuente_rocas_cascada.jpg', CURDATE(), 1),
('FUE-GRU-ROC', 'Fuente de Agua Gruta Rocosa de la Montaña Iluminada', 'Monolito escultórico simulando una cueva de piedra natural con cortina de agua iluminada por LED. Sonido envolvente de arroyo de montaña.', 3, 1, 9000.00, 19800.00, 6, 2, 'Pieza', 'ig_fuente_gruta_rocosa.jpg', CURDATE(), 1),
('FUE-LUN-MED', 'Fuente de Agua Zen Luna Llena con Silueta Meditadora', 'Diseño contemporáneo con aro de luna blanco nacarado iluminado, figura estilizada en postura zen y piedras de río que reciben el agua.', 3, 3, 8200.00, 18400.00, 7, 2, 'Pieza', 'ig_fuente_luna_silueta.jpg', CURDATE(), 1),
('FUE-BUD-ESF', 'Fuente Zen Buda Negro con Esfera de Cristal Iluminada', 'Escultura de Buda en piedra negra frente a una esfera de cristal giratoria que dispersa reflejos dorados y cálidos al fluir el agua.', 3, 2, 9800.00, 21500.00, 5, 2, 'Pieza', 'ig_fuente_buda_esfera.jpg', CURDATE(), 1),
('FUE-PIZ-TRI', 'Fuente Cascada de Pizarra Tres Niveles con Luz Superior', 'Torre escultórica de piedra pizarra gris con tres cuencos vertedores y foco superior de luz mística. Ideal para entradas y espacios de relax.', 3, 1, 8000.00, 17900.00, 6, 2, 'Pieza', 'ig_fuente_pizarra_cuencos.jpg', CURDATE(), 1),
('ATR-SOL-DOR', 'Atrapasol Místico Soles Dorados & Cristales Facetados', 'Móvil colgante para ventana o balcón con soles de bronce, cuentas de cuarzo verde y prismas de cristal que reflejan destellos luminosos.', 4, 1, 2100.00, 4800.00, 18, 4, 'Unidad', 'ig_atrapasol_soles_dorados.jpg', CURDATE(), 1),
('ATR-PLU-MAN', 'Atrapasueños Pluma Sagrada Mandala Azul Noche', 'Pieza artesanal única tejida con filigrana de mandala circular sobre pluma ceremonial negra y azul índigo. Simboliza protección y sueños lúcidos.', 4, 2, 2500.00, 5600.00, 14, 3, 'Unidad', 'ig_atrapasuenos_pluma_mandala.jpg', CURDATE(), 1),
('ATR-PRI-ARC', 'Atrapasol Prisma Mandala Multicolor Arcoíris', 'Colgante circular de vidrio tallado con efecto tornasolado iridiscente que proyecta arcoíris en toda la habitación al recibir la luz del sol.', 4, 3, 1900.00, 4300.00, 20, 5, 'Unidad', 'ig_atrapasol_prisma_arcoiris.jpg', CURDATE(), 1),
('ATR-LLA-ANG', 'Llamador de Ángeles Cascada de Gotas de Cristal & Oro', 'Lujosa cortina de cristales facetados colgantes en aro dorado, coronada por una gema central. Emite un suave murmullo y brillo celestial.', 4, 1, 2800.00, 6200.00, 12, 3, 'Unidad', 'ig_llamador_gotas_cristal.jpg', CURDATE(), 1),
('ATR-COL-CAM', 'Móvil Colibrí Esmaltado Tornasolado con Campanilla Azul', 'Figura de colibrí en metal labrado con esmaltes tornasolados azul, verde y fucsia. Campanilla inferior de sonido suave y relajante.', 4, 2, 2000.00, 4600.00, 16, 4, 'Unidad', 'ig_atrapasuenos_colibri_campanilla.jpg', CURDATE(), 1),
('ATR-ARB-CIN', 'Móvil Cinético Giratorio Árbol de la Vida Tornasolado', 'Escultura cinética de acero inoxidable con corte láser del Árbol de la Vida y espiral inferior con gema de ámbar. Gira mágicamente con la brisa.', 4, 1, 2300.00, 5200.00, 15, 3, 'Unidad', 'ig_movil_arbol_vida_cinetico.jpg', CURDATE(), 1),
('ATR-OJO-CAM', 'Atrapasueños Protector Ojo Turco con Campanas Azules', 'Amuleto de pared con gran ojo turco central tejido en macramé y cinco campanas metálicas azul cobalto para disipar energías densas.', 4, 3, 2250.00, 5100.00, 15, 4, 'Unidad', 'ig_atrapasuenos_ojo_turco_campanas.jpg', CURDATE(), 1),
('POR-001', 'Portasahumerio Madera Tallada', 'Portasahumerio artesanal de madera con diseno mandala', 5, 1, 180.00, 420.00, 8, 3, 'unidad', 'portasahumerio_madera_real.jpg', CURDATE(), 1),
('KIT-001', 'Kit Relajacion Total', 'Set completo: varillas, cono, aceite y portasahumerio', 7, 2, 500.00, 1200.00, 3, 5, 'kit', 'aromanza_momentos_surt.jpg', CURDATE(), 1),
-- Kits Aromanza
('KIT-ARO-FEL', 'Kit Aromanza Momentos — Felicidad', 'Cofre exclusivo de alta vibración con sahumerios botánicos y elementos consagrados para despertar la dicha, el optimismo y la luminosidad en tu espacio sagrado.', 8, 1, 1800.00, 3900.00, 25, 5, 'Cofre x1', 'aromanza_momentos.jpg', CURDATE(), 1),
('KIT-ARO-MED', 'Kit Aromanza Momentos — Meditación', 'Curaduría ceremonial con maderas nobles y esencias puras para calmar la mente, profundizar la respiración y consagrar momentos de silencio interior.', 8, 1, 1800.00, 3900.00, 30, 5, 'Cofre x1', 'aromanza_momentos.jpg', CURDATE(), 1),
('KIT-ARO-DUL', 'Kit Aromanza Momentos — Dulzura', 'Combinación envolvente de notas florales melíferas y bálsamos cálidos que armonizan el templo hogareño con ternura y confort absoluto.', 8, 1, 1800.00, 3900.00, 20, 5, 'Cofre x1', 'aromanza_momentos_surt.jpg', CURDATE(), 1),
('KIT-ARO-BIE', 'Kit Aromanza Momentos — Bienestar', 'Selección equilibrada para revitalizar el cuerpo y la energía vital, depurando el entorno con un velo aromático restaurador.', 8, 1, 1800.00, 3900.00, 28, 5, 'Cofre x1', 'aromanza_momentos.jpg', CURDATE(), 1),
-- Línea Mágicos
('MAG-VAR-FLO', 'Sahumerios Mágicos — Variedad Floral', 'Bouquet alquímico de pétalos frescos y resinas botánicas selectas, desprendiendo una fragancia etérea y revitalizante que renueva el aura.', 9, 1, 350.00, 850.00, 60, 10, 'Caja x10', 'aromanza_magicos.webp', CURDATE(), 1),
('MAG-PAZ-ARM', 'Sahumerios Mágicos — Paz y Armonía', 'Composición serena a base de lavanda silvestre y notas herbales ancestrales para disipar tensiones y reinstaurar la paz en el hogar.', 9, 1, 350.00, 850.00, 55, 10, 'Caja x10', 'aromanza_magicos.webp', CURDATE(), 1),
-- Palo Santo
('PAL-BUE-OND', 'Sahumerios Palo Santo — Buena Onda', 'Madera sagrada de Palo Santo combinada con notas frescas y estimulantes para transmutar energías densas y atraer vibraciones luminosas.', 10, 1, 400.00, 950.00, 70, 10, 'Caja x8', 'aromanza_palo_santo.jpg', CURDATE(), 1),
('PAL-FRU-ROJ', 'Sahumerios Palo Santo — Frutos Rojos', 'El calor amaderado del Palo Santo enriquecido con el magnetismo seductor de bayas silvestres y frutos rojos confitados.', 10, 1, 400.00, 950.00, 50, 10, 'Caja x8', 'aromanza_palo_santo.jpg', CURDATE(), 1),
('PAL-DUL-FRU', 'Sahumerios Palo Santo — Dulces Frutillas', 'Acordes acaramelados de frutilla dulce sobre un fondo profundo de resina sagrada de palo santo, creando una atmósfera festiva y acogedora.', 10, 1, 400.00, 950.00, 45, 10, 'Caja x8', 'aromanza_palo_santo.jpg', CURDATE(), 1),
('PAL-NAR-PIM', 'Sahumerios Palo Santo — Naranja Pimienta', 'Fusión especiada y cítrica de aceites esenciales de naranja dulce con destellos chispeantes de pimienta negra y madera sagrada.', 10, 1, 400.00, 950.00, 40, 10, 'Caja x8', 'aromanza_palo_santo.jpg', CURDATE(), 1),
-- Tibetanos Premium
('TIB-MYS-GAR', 'Sahumerios Tibetanos Premium — Mystic Garden', 'Aromas místicos de jardines orientales milenarios con sutiles toques de loto sagrado, hierbas del Himalaya y resinas puras.', 11, 1, 500.00, 1200.00, 40, 10, 'Caja x10', 'aromanza_tibetanos.jpg', CURDATE(), 1),
('TIB-SAN-HIN', 'Sahumerios Tibetanos Premium — Sándalo Hindú', 'Sándalo noble de Mysore prensado con técnicas centenarias de monasterio. Humo aterciopelado que induce a la contemplación profunda.', 11, 1, 500.00, 1200.00, 50, 10, 'Caja x10', 'aromanza_tibetanos_gold.jpg', CURDATE(), 1),
('TIB-JAZ-REA', 'Sahumerios Tibetanos Premium — Jazmín', 'Esencia nocturna de flor de jazmín cosechada a mano. Fragancia sensual, magnética y reconfortante que embriaga el ambiente.', 11, 1, 500.00, 1200.00, 35, 10, 'Caja x10', 'aromanza_tibetanos_prem.jpg', CURDATE(), 1),
('TIB-AMO-AMO', 'Sahumerios Tibetanos Premium — Amour Amor', 'Notas aterciopeladas de rosa damascena y vainilla de Madagascar formuladas para invocar la energía del amor puro y la calidez afectiva.', 11, 1, 500.00, 1200.00, 30, 10, 'Caja x10', 'aromanza_tibetanos.jpg', CURDATE(), 1),
-- Línea Elixir / Luxury
('LUX-OPI-YAL', 'Línea Elixir Luxury — Opium de Yal', 'Fragancia de alta perfumería con notas ahumadas orientales, bálsamos de mirra y especias exóticas. Una joya olfativa de gran distinción.', 12, 1, 650.00, 1550.00, 25, 5, 'Caja x8', 'aromanza_elixir.jpg', CURDATE(), 1),
('LUX-NUM-CIN', 'Línea Elixir Luxury — N°5', 'Homenaje a la más elegante orfebrería aromática. Acordes aldehídicos florales sobre maderas blancas y almizcles limpios.', 12, 1, 650.00, 1550.00, 30, 5, 'Caja x8', 'aromanza_elixir_slim.jpg', CURDATE(), 1),
('LUX-FEN-CHI', 'Línea Elixir Luxury — Fendy', 'Sofisticación botánica con acordes de cuero noble, bergamota italiana y maderas preciosas para residencias exclusivas.', 12, 1, 650.00, 1550.00, 25, 5, 'Caja x8', 'aromanza_elixir.jpg', CURDATE(), 1),
('LUX-FLO-HAU', 'Línea Elixir Luxury — Flowers', 'Un ramillete floral suntuoso de peonías, orquídeas salvajes y toques de iris florentino en una combustión impecable.', 12, 1, 650.00, 1550.00, 25, 5, 'Caja x8', 'aromanza_elixir_slim.jpg', CURDATE(), 1),
-- Yagra
('YAG-VIO-PUR', 'Sahumerios Yagra — Violetas', 'Resina hindú de Yagra de brillo nacarado combinada con el misterio suave de las violetas silvestres para atraer prosperidad y claridad mental.', 13, 1, 450.00, 1050.00, 40, 10, 'Caja x8', 'yagra_real.webp', CURDATE(), 1),
('YAG-LAV-ZEN', 'Sahumerios Yagra — Lavanda', 'Poderosa sinergia de apertura de caminos con el sosiego balsámico de la flor de lavanda, limpiando el cuerpo sutil.', 13, 1, 450.00, 1050.00, 45, 10, 'Caja x8', 'yagra_real.webp', CURDATE(), 1),
('YAG-ORQ-LOU', 'Sahumerios Yagra — Orquídeas de Lourdes', 'Consagración de resina pura de Yagra con notas sacras de orquídeas blancas, creando una frecuencia devocional y de abundancia.', 13, 1, 450.00, 1050.00, 35, 10, 'Caja x8', 'yagra_real.webp', CURDATE(), 1),
-- Línea Emociones
('EMO-RIQ-PRO', 'Línea Emociones — Riqueza', 'Aroma suntuoso a canela de Ceilán, laurel dorado y resina de benjuí, formulado para atraer la abundancia material y espiritual.', 14, 1, 380.00, 890.00, 50, 10, 'Caja x8', 'aromanza_emociones.jpg', CURDATE(), 1),
('EMO-ESP-LUZ', 'Línea Emociones — Esperanza', 'Notas luminosas de azahares en flor y té verde que disipan la pesadumbre y renuevan la fe en nuevos comienzos.', 14, 1, 380.00, 890.00, 50, 10, 'Caja x8', 'aromanza_emociones.jpg', CURDATE(), 1),
('EMO-SAT-PLN', 'Línea Emociones — Satisfacción', 'Acordes amaderados nobles con notas ambaradas que transmiten plenitud, sosiego y gratitud por los logros alcanzados.', 14, 1, 380.00, 890.00, 40, 10, 'Caja x8', 'aromanza_emociones.jpg', CURDATE(), 1),
('EMO-GRA-COR', 'Línea Emociones — Gratitud', 'Bálsamo suave de rosas silvestres y cedro del Líbano que reconforta el corazón y celebra la bendición del presente.', 14, 1, 380.00, 890.00, 45, 10, 'Caja x8', 'aromanza_emociones.jpg', CURDATE(), 1),
('EMO-CAL-SER', 'Línea Emociones — Calma', 'Extractos florales de manzanilla, tilo y lavanda diseñados para aquietar los pensamientos y favorecer un descanso sereno.', 14, 1, 380.00, 890.00, 60, 10, 'Caja x8', 'aromanza_emociones.jpg', CURDATE(), 1),
('EMO-ALE-VIT', 'Línea Emociones — Alegría', 'Explosión chispeante de bergamota, mandarina madura y flor de naranjo que inunda los ambientes de vitalidad y sonrisas.', 14, 1, 380.00, 890.00, 50, 10, 'Caja x8', 'aromanza_emociones.jpg', CURDATE(), 1),
('EMO-ABU-MAG', 'Línea Emociones — Abundancia', 'Mezcla tradicional de copal, mirra y sándalo indio para activar la energía de recepción y multiplicación de bendiciones.', 14, 1, 380.00, 890.00, 55, 10, 'Caja x8', 'aromanza_emociones.jpg', CURDATE(), 1),
-- Formatos Especiales
('ESP-MAG-ORG', 'Formatos Especiales — Esferas Mágicas Orgánicas', 'Esferas artesanales orgánicas compactadas con resinas puras, carbón vegetal de cáscara de coco y hierbas sagradas para una defumación profunda sin necesidad de carbón adicional.', 15, 1, 600.00, 1400.00, 35, 5, 'Caja x4', 'aromanza_esferas_magicas.jpg', CURDATE(), 1),
-- Ambientadores
('AMB-EXQ-RAT', 'Ambientador Exquisite Ratnama — Envase Cilíndrico', 'Envase cilíndrico de diseño contemporáneo con varillas de ratán de absorción prolongada y concentrado aromático de alta fijación Exquisite Ratnama.', 16, 1, 900.00, 2100.00, 25, 5, 'Envase 250ml', 'aromanza_difusor.jpg', CURDATE(), 1),
-- Accesorios
('ACC-POR-CIR', 'Portasahumerio Circular Decorativo de Madera', 'Pieza circular tallada a mano en madera noble con grabados sagrados y ranuras de precisión para varillas y conos aromáticos.', 17, 1, 550.00, 1300.00, 20, 5, 'Unidad', 'portasahumerio_madera_real.jpg', CURDATE(), 1),
('ACC-QUE-ESC', 'Quemador Escultural para Sahumerios & Conos', 'Quemador cerámico con base de madera aislante, diseñado para una defumación segura y estilizada de resinas e inciensos.', 17, 1, 850.00, 1950.00, 15, 5, 'Unidad', 'quemador_ganesh.webp', CURDATE(), 1),
('ACC-SOP-ZEN', 'Soporte Artesanal de Incienso en Madera Tallada', 'Soporte lineal minimalista de madera pulida con canal recolector de cenizas para una experiencia limpia y meditativa.', 17, 1, 450.00, 1100.00, 25, 5, 'Unidad', 'portasahumerio_madera_real.jpg', CURDATE(), 1);

-- ============================================
-- TABLA: movimientos_stock
-- ============================================
CREATE TABLE IF NOT EXISTS movimientos_stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    tipo ENUM('entrada','salida','ajuste','devolucion') NOT NULL,
    cantidad INT NOT NULL,
    stock_anterior INT NOT NULL,
    stock_nuevo INT NOT NULL,
    motivo VARCHAR(255) NULL,
    observaciones TEXT NULL,
    referencia VARCHAR(100) NULL,
    usuario_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- ============================================
-- TABLA: logs_sistema
-- ============================================
CREATE TABLE IF NOT EXISTS logs_sistema (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,
    accion VARCHAR(100) NOT NULL,
    tabla_afectada VARCHAR(50) NULL,
    registro_id INT NULL,
    descripcion TEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- VISTA: v_productos_completo
-- ============================================
CREATE OR REPLACE VIEW v_productos_completo AS
SELECT 
    p.id, p.sku, p.nombre, p.descripcion,
    c.nombre AS categoria, c.color AS categoria_color, c.icono AS categoria_icono,
    pr.nombre AS proveedor,
    p.precio_compra, p.precio_venta,
    ROUND((p.precio_venta - p.precio_compra) / p.precio_compra * 100, 2) AS margen_porcentaje,
    p.stock_actual, p.stock_minimo,
    CASE 
        WHEN p.stock_actual = 0 THEN 'sin_stock'
        WHEN p.stock_actual <= p.stock_minimo THEN 'stock_bajo'
        ELSE 'ok'
    END AS estado_stock,
    p.unidad_medida, p.estado, p.fecha_alta, p.imagen, p.codigo_barras,
    p.created_at, p.updated_at
FROM productos p
JOIN categorias c ON p.categoria_id = c.id
LEFT JOIN proveedores pr ON p.proveedor_id = pr.id;

-- Indices
CREATE INDEX idx_productos_sku ON productos(sku);
CREATE INDEX idx_productos_categoria ON productos(categoria_id);
CREATE INDEX idx_movimientos_producto ON movimientos_stock(producto_id);
CREATE INDEX idx_logs_usuario ON logs_sistema(usuario_id);
