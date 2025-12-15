<?php
// header.php - Tema dark suave profesional
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo isset($title) ? htmlspecialchars($title) . ' - Sistema Playa' : 'Sistema Playa'; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* ======== TEMA DARK SUAVE ======== */
body {
    background-color: #111827;
    color: #e5e7eb;
    font-family: 'Segoe UI', Roboto, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
}

/* ==== SIDEBAR ==== */
.sidebar {
    width: 240px;
    min-height: 100vh;
    background: #0f172a;
    border-right: 1px solid #1e293b;
    position: fixed;
    top: 0;
    left: 0;
    padding: 1rem 0;
}

.sidebar .logo {
    font-size: 1.2rem;
    font-weight: bold;
    color: #fff;
    padding: 0 1.3rem;
    margin-bottom: 1.2rem;
}

.sidebar-section-title {
    padding: 0.6rem 1.3rem;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    color: #9ca3af;
}

/* Links */
.sidebar .nav-link {
    padding: 0.65rem 1.3rem;
    color: #d1d5db;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.92rem;
}

.sidebar .nav-link:hover {
    background: #1e293b;
    color: #fff;
}

.sidebar .nav-link.active {
    background: #2563eb;
    color: #fff;
}

/* ==== TOPBAR ==== */
.topbar {
    height: 56px;
    background: rgba(15, 23, 42, 0.85);
    border-bottom: 1px solid #1e293b;
    backdrop-filter: blur(8px);
    position: fixed;
    left: 240px;
    right: 0;
    top: 0;
    z-index: 10;
    display: flex;
    align-items: center;
    padding: 0 20px;
}

.topbar .title {
    font-size: 1.1rem;
    font-weight: 500;
}

/* ==== CONTENIDO PRINCIPAL ==== */
.main-content {
    margin-left: 240px;
    margin-top: 56px;
    padding: 25px;
    width: calc(100% - 240px);
}

/* TARJETAS */
.card {
    background: #1e293b !important;
    border: 1px solid #334155 !important;
    border-radius: 10px;
}

/* TEXTOS SUAVES */
.text-soft { color: #9ca3af; }

/* ======== AJUSTES DARK PARA BOOTSTRAP ======== */
.table { color: #e5e7eb; }
.table-light th { background: #0b1220 !important; color: #e5e7eb !important; }
.table-striped > tbody > tr:nth-of-type(odd) > * { background-color: rgba(255,255,255,0.02) !important; color: #e5e7eb; }

.form-control, .form-select, textarea {
  background: #0f172a !important;
  border: 1px solid #334155 !important;
  color: #e5e7eb !important;
}
.form-control::placeholder { color: #9ca3af !important; }
.form-control:focus, .form-select:focus, textarea:focus {
  background: #0f172a !important;
  color: #e5e7eb !important;
  border-color: #2563eb !important;
  box-shadow: 0 0 0 .25rem rgba(37, 99, 235, .25) !important;
}

.modal-content {
  background: #0f172a !important;
  border: 1px solid #334155 !important;
  color: #e5e7eb !important;
}
.btn-close { filter: invert(1) grayscale(100%); }
</style>

</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="logo">
        <i class="bi bi-shop-window me-2"></i> Sistema Playa
    </div>

    <div class="sidebar-section-title">Panel</div>
    <a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="sidebar-section-title">Operaciones</div>
    <a href="vehiculos.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='vehiculos.php'?'active':'' ?>">
        <i class="bi bi-car-front"></i> Vehículos
    </a>
    <a href="ventas.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='ventas.php'?'active':'' ?>">
        <i class="bi bi-file-earmark-plus"></i> Registrar venta
    </a>
    <a href="cobranzas.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='cobranzas.php'?'active':'' ?>">
        <i class="bi bi-cash-stack"></i> Cobranzas
    </a>

    <div class="sidebar-section-title">Reportes</div>
    <a href="reporte_ventas.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='reporte_ventas.php'?'active':'' ?>">
        <i class="bi bi-graph-up"></i> Ventas
    </a>
    <a href="otros_reportes.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='otros_reportes.php'?'active':'' ?>">
        <i class="bi bi-folder2-open"></i> Otros reportes
    </a>
</aside>

<!-- TOPBAR -->
<header class="topbar">
    <span class="title">
        <?php echo $title ?? 'Dashboard'; ?>
    </span>
</header>

<!-- CONTENIDO PRINCIPAL -->
<main class="main-content">
