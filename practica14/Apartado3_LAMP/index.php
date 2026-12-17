<?php
/* CRUD de tareas - P14 Portainer, apartado 3 (PDO + consultas preparadas) */

function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/* Conexión: los datos llegan por variables de entorno desde el stack */
try {
    $pdo = new PDO(
        'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8mb4',
        getenv('DB_USER'),
        getenv('DB_PASS'),
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(503);
    exit('No hay conexión con la base de datos. Espera unos segundos y recarga.');
}

/* Crear, marcar como hecha y borrar: siempre por POST */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);
    $titulo = trim((string)($_POST['titulo'] ?? ''));

    if ($accion === 'crear' && $titulo !== '' && mb_strlen($titulo) <= 200) {
        $pdo->prepare('INSERT INTO tareas (titulo) VALUES (?)')->execute([$titulo]);
    } elseif ($accion === 'hecha' && $id > 0) {
        $pdo->prepare('UPDATE tareas SET hecho = 1 WHERE id = ?')->execute([$id]);
    } elseif ($accion === 'borrar' && $id > 0) {
        $pdo->prepare('DELETE FROM tareas WHERE id = ?')->execute([$id]);
    }
    header('Location: /', true, 303);   // evita repetir el envío al recargar
    exit;
}

/* Listar */
$tareas = $pdo->query('SELECT id, titulo, hecho, creado FROM tareas ORDER BY id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tareas · P14 LAMP</title>
<style>
body{font-family:system-ui,sans-serif;max-width:800px;margin:40px auto;padding:0 16px;color:#222}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{padding:8px;border-bottom:1px solid #ddd;text-align:left}
form{display:inline}
.hecha{text-decoration:line-through;color:#777}
</style>
</head>
<body>
<h1>Lista de tareas</h1>
<form method="post">
  <input type="hidden" name="accion" value="crear">
  <input name="titulo" maxlength="200" placeholder="Nueva tarea" required>
  <button>Crear</button>
</form>
<table>
<tr><th>ID</th><th>Título</th><th>Estado</th><th>Creado</th><th>Acciones</th></tr>
<?php foreach ($tareas as $t): ?>
<tr>
  <td><?= (int)$t['id'] ?></td>
  <td class="<?= $t['hecho'] ? 'hecha' : '' ?>"><?= h($t['titulo']) ?></td>
  <td><?= $t['hecho'] ? 'Hecha' : 'Pendiente' ?></td>
  <td><?= h($t['creado']) ?></td>
  <td>
    <?php if (!$t['hecho']): ?>
    <form method="post"><input type="hidden" name="accion" value="hecha"><input type="hidden" name="id" value="<?= (int)$t['id'] ?>"><button>Hecha</button></form>
    <?php endif; ?>
    <form method="post"><input type="hidden" name="accion" value="borrar"><input type="hidden" name="id" value="<?= (int)$t['id'] ?>"><button>Borrar</button></form>
  </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
