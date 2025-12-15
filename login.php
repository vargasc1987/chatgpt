<?php
require_once 'conexion.php';
require_once 'helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si ya está logueado, al inicio
if (!empty($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$db = db();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario  = toUpper($_POST['usuario'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if ($usuario === '' || $password === '') {
        $error = 'Completa usuario y contraseña.';
    } else {
        $sql = "
            SELECT u.id, u.usuario, u.nombre, u.password_hash, u.activo,
                   u.id_rol, r.nombre AS rol
              FROM usuarios u
              JOIN roles r ON r.id = u.id_rol
             WHERE u.usuario = :usuario
             LIMIT 1
        ";
        $st = $db->prepare($sql);
        $st->execute([':usuario' => $usuario]);
        $u = $st->fetch(PDO::FETCH_ASSOC);

        if (!$u) {
            $error = 'Usuario o contraseña incorrectos.';
        } elseif ((int)$u['activo'] !== 1) {
            $error = 'Tu usuario está inactivo. Contactá al administrador.';
        } elseif (empty($u['password_hash']) || !password_verify($password, $u['password_hash'])) {
            $error = 'Usuario o contraseña incorrectos.';
        } else {
            session_regenerate_id(true);

            $_SESSION['usuario_id'] = (int)$u['id'];
            $_SESSION['usuario']    = $u['usuario'];
            $_SESSION['nombre']     = $u['nombre'] ?: $u['usuario'];
            $_SESSION['rol']        = $u['rol'];
            $_SESSION['id_rol']     = (int)$u['id_rol'];

            // Cargar permisos del rol (tolerante si tablas no existen)
            $_SESSION['permisos'] = [];
            try {
                $sqlPerm = "
                    SELECT p.codigo
                      FROM roles_permisos rp
                      JOIN permisos p ON p.id = rp.id_permiso
                     WHERE rp.id_rol = :id_rol
                     ORDER BY p.codigo
                ";
                $sp = $db->prepare($sqlPerm);
                $sp->execute([':id_rol' => (int)$u['id_rol']]);
                $_SESSION['permisos'] = $sp->fetchAll(PDO::FETCH_COLUMN);
            } catch (Exception $e) {
                $_SESSION['permisos'] = [];
            }

            header('Location: index.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Login - Sistema Playa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0b1220, #111827);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border: 1px solid rgba(148,163,184,0.25);
            border-radius: 14px;
            background: rgba(255,255,255,0.92);
            box-shadow: 0 20px 60px rgba(0,0,0,0.35);
            overflow: hidden;
        }
        .login-header {
            padding: 18px 20px;
            background: #0f172a;
            color: #e5e7eb;
        }
        .login-header .title {
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            font-size: .95rem;
            margin: 0;
        }
        .login-header .subtitle {
            margin: 2px 0 0;
            font-size: .8rem;
            color: #9ca3af;
        }
        .login-body { padding: 20px; }
        .form-control { border-radius: .55rem; }
        .btn-primary { border-radius: .55rem; font-weight: 600; }
        .hint { font-size: .8rem; color: #6b7280; }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="login-header">
            <p class="title">Sistema Playa</p>
            <p class="subtitle">Acceso al sistema</p>
        </div>

        <div class="login-body">
            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST" autocomplete="off">
                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <input type="text" name="usuario" class="form-control" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100" type="submit">Ingresar</button>

                <div class="hint mt-3">
                    Si no podés ingresar, solicitá al administrador que habilite tu usuario.
                </div>
            </form>
        </div>
    </div>

<script>
document.querySelector('input[name="usuario"]')?.addEventListener('input', function(){
    this.value = this.value.toUpperCase();
});
</script>
</body>
</html>
