<?php
require "auth.php";
require "conexion.php";
require "ui_layout.php";

$userId = (int)($_SESSION["user_id"] ?? 0);
if ($userId <= 0) { header("Location: index.php"); exit; }

function qp($conn, $sql, $types, ...$params) {
  $stmt = $conn->prepare($sql);
  if (!$stmt) return [];
  $stmt->bind_param($types, ...$params);
  if (!$stmt->execute()) { $stmt->close(); return []; }
  $res = $stmt->get_result();
  $out = [];
  if ($res) while ($r = $res->fetch_assoc()) $out[] = $r;
  $stmt->close();
  return $out;
}

$minActivos = 15;
$q = trim($_GET["q"] ?? "");

if ($q !== "") {
  $rows = qp($conn, "
    SELECT em.id_equipo, em.hostname, em.ip_actual, em.os, em.fabricante, em.modelo, em.ultimo_reporte,
           COALESCE(NULLIF(TRIM(eu.alias),''), em.hostname) AS nombre
    FROM equipo_usuario eu
    JOIN equipo_mon em ON em.id_equipo = eu.id_equipo
    WHERE eu.user_id = ?
      AND (em.hostname LIKE CONCAT('%',?,'%') OR em.ip_actual LIKE CONCAT('%',?,'%') OR eu.alias LIKE CONCAT('%',?,'%'))
    ORDER BY em.ultimo_reporte DESC
  ", "isss", $userId, $q, $q, $q);
} else {
  $rows = qp($conn, "
    SELECT em.id_equipo, em.hostname, em.ip_actual, em.os, em.fabricante, em.modelo, em.ultimo_reporte,
           COALESCE(NULLIF(TRIM(eu.alias),''), em.hostname) AS nombre
    FROM equipo_usuario eu
    JOIN equipo_mon em ON em.id_equipo = eu.id_equipo
    WHERE eu.user_id = ?
    ORDER BY em.ultimo_reporte DESC
  ", "i", $userId);
}

ui_page_start("Hosts", "Inventario ");
?>
<div class="glass p-3 mb-3">
  <form class="d-flex gap-2" method="GET" action="hosts.php">
    <input class="form-control form-control-sm" name="q" value="<?= h($q) ?>"
           placeholder="Buscar host / IP / alias..."
           style="background:rgba(0,0,0,.20); color:#e8eeff; border-color: rgba(255,255,255,.16);">
    <button class="btn btn-outline-light btn-sm" type="submit">Buscar</button>
    <a class="btn btn-outline-info btn-sm" href="hosts.php">Limpiar</a>
  </form>
</div>

<div class="glass p-3">
  <div style="font-weight:950;">Mis equipos</div>
  <div class="muted" style="font-size:12px;">Click a un host para ver detalles (gráficas / timeline)</div>

  <div class="table-responsive mt-2">
    <table class="table table-sm table-dark table-hover mb-0">
      <thead>
      <tr>
        <th>Estado</th>
        <th>Equipo</th>
        <th>IP</th>
        <th>OS</th>
        <th>Fabricante/Modelo</th>
        <th>Último reporte</th>
      </tr>
      </thead>
      <tbody>
      <?php if(!$rows): ?>
        <tr><td colspan="6" class="text-center muted">No hay equipos vinculados</td></tr>
      <?php else: foreach($rows as $r):
        $online = (strtotime($r["ultimo_reporte"]) >= time() - ($minActivos*60));
      ?>
        <tr>
          <td><span class="<?= $online ? "pill pill-green" : "pill pill-red" ?>"><?= $online ? "Online" : "Offline" ?></span></td>
          <td>
            <a style="color:#b6d6ff; font-weight:900; text-decoration:none;"
               href="host.php?id=<?= (int)$r["id_equipo"] ?>">
              <?= h($r["nombre"]) ?>
            </a>
            <div class="muted" style="font-size:11px;"><?= h($r["hostname"]) ?></div>
          </td>
          <td class="muted"><?= h($r["ip_actual"]) ?></td>
          <td><?= h($r["os"] ?? "-") ?></td>
          <td class="muted"><?= h(($r["fabricante"] ?? "-") . " / " . ($r["modelo"] ?? "-")) ?></td>
          <td class="muted"><?= h($r["ultimo_reporte"]) ?></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php ui_page_end(); ?>
