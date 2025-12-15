<?php
// layout.php
// Variables esperadas:
// $pageTitle   -> título de la página
// $activeMenu  -> menú activo
// $content     -> HTML central

if (!isset($pageTitle))  $pageTitle = 'Sistema Playa';
if (!isset($activeMenu)) $activeMenu = 'dashboard';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'helpers.php'; // canPerm()
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($pageTitle) ?> - Sistema Playa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #0f172a;
            --sidebar-bg-hover: #111827;
            --sidebar-active-bg: #1d293b;
            --sidebar-text: #e5e7eb;
            --sidebar-text-muted: #9ca3af;
            --main-bg: #f3f4f6;
            --card-bg: #ffffff;
            --card-border: #e5e7eb;
            --accent: #2563eb;
        }

        body {
            background-color: var(--main-bg);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .app-sidebar {
            width: 230px;
            background: linear-gradient(to bottom, #111827, #020617);
            color: var(--sidebar-text);
        }

        .brand {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid rgba(148,163,184,0.15);
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .brand-logo {
            max-width: 64px;
            border-radius: 8px;
        }

        .brand-title {
            font-weight: 700;
            font-size: .95rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #f9fafb;
        }

        .brand-subtitle {
            font-size: .72rem;
            color: var(--sidebar-text-muted);
        }

        .sidebar-section-title {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--sidebar-text-muted);
            margin: 1rem 1.25rem .35rem;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .55rem 1.25rem;
            font-size: .9rem;
            text-decoration: none;
            color: var(--sidebar-text-muted);
            border-radius: .5rem;
            margin: .1rem .5rem;
        }

        .sidebar-nav a:hover {
            background: var(--sidebar-bg-hover);
            color: #fff;
        }

        .sidebar-nav a.active {
            background: var(--sidebar-active-bg);
            color: #fff;
        }

        /* MAIN */
        .app-main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .app-topbar {
            height: 56px;
            border-bottom: 1px solid #e5e7eb;
            background: #ffffffcc;
            backdrop-filter: blur(12px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
        }

        .breadcrumb-small {
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .14em;
            color: #6b7280;
        }

        .app-page-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .app-content {
            padding: 1.5rem;
        }

        @media (max-width: 992px) {
            .app-sidebar {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="app-wrapper">

    <!-- SIDEBAR -->
    <aside class="app-sidebar d-none d-lg-flex flex-column">
        <div class="brand">
            <img src="img/logoFR.png" class="brand-logo" alt="FR Automotors">
            <div>
                <div class="brand-title">FR Automotors</div>
                <div class="brand-subtitle">Sistema Playa</div>
            </div>
        </div>

        <div class="flex-grow-1 pt-2">

            <!-- PANEL -->
            <div class="sidebar-section-title">Panel</div>
            <ul class="sidebar-nav">
                <li>
                    <a href="index.php" class="<?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
                        <i class="bi <?= canPerm('dashboard.ver') ? 'bi-speedometer2' : 'bi-house' ?>"></i>
                        <span><?= canPerm('dashboard.ver') ? 'Dashboard' : 'Inicio' ?></span>
                    </a>
                </li>
            </ul>

            <!-- OPERACIONES -->
            <div class="sidebar-section-title">Operaciones</div>
            <ul class="sidebar-nav">

                <?php if (canPerm('clientes.ver')): ?>
                <li>
                    <a href="clientes.php" class="<?= $activeMenu === 'clientes' ? 'active' : '' ?>">
                        <i class="bi bi-people"></i><span>Clientes</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if (canPerm('vehiculos.ver')): ?>
                <li>
                    <a href="vehiculos.php" class="<?= $activeMenu === 'vehiculos' ? 'active' : '' ?>">
                        <i class="bi bi-car-front"></i><span>Vehículos</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if (canPerm('ventas.crear')): ?>
                <li>
                    <a href="ventas.php" class="<?= $activeMenu === 'ventas' ? 'active' : '' ?>">
                        <i class="bi bi-clipboard-check"></i><span>Registrar venta</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if (canPerm('cobranzas.ver')): ?>
                <li>
                    <a href="cobranzas.php" class="<?= $activeMenu === 'cobranzas' ? 'active' : '' ?>">
                        <i class="bi bi-cash-coin"></i><span>Cobranzas</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if (canPerm('usuarios.ver')): ?>
                <li>
                    <a href="usuarios.php" class="<?= $activeMenu === 'usuarios' ? 'active' : '' ?>">
                        <i class="bi bi-people"></i><span>Usuarios</span>
                    </a>
                </li>
                <?php endif; ?>

            </ul>

            <!-- REPORTES -->
            <?php if (canPerm('reportes.ver')): ?>
            <div class="sidebar-section-title">Reportes</div>
            <ul class="sidebar-nav">
                <li>
                    <a href="ventas_listado.php" class="<?= $activeMenu === 'reportes' ? 'active' : '' ?>">
                        <i class="bi bi-graph-up-arrow"></i><span>Ventas</span>
                    </a>
                </li>
            </ul>
            <?php endif; ?>
        </div>

        <div class="p-3 border-top small text-muted">
            FR Automotors © <?= date('Y') ?>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="app-main">

        <!-- TOPBAR -->
        <header class="app-topbar">
            <div>
                <div class="breadcrumb-small">Sistema Playa / <?= htmlspecialchars($pageTitle) ?></div>
                <div class="app-page-title"><?= htmlspecialchars($pageTitle) ?></div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="small text-muted d-none d-md-inline">
                    <?= date('d/m/Y') ?>
                </span>

                <span class="badge text-bg-light border">
                    <i class="bi bi-person-circle me-1"></i>
                    <?= htmlspecialchars($_SESSION['nombre'] ?? $_SESSION['usuario'] ?? 'Usuario') ?>
                </span>

                <span class="badge text-bg-dark">
                    <?= htmlspecialchars($_SESSION['rol'] ?? '') ?>
                </span>

                <a href="logout.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Salir
                </a>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="app-content">
            <?= $content ?? '' ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
