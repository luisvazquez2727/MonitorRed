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

$offlineMin = 20;
$rojo10minThreshold = 5;
$crit1hThreshold = 20;

// Trigger 1: Offline
$offline = qp($conn, "
  SELECT em.id_equipo, COALESCE(NULLIF(TRIM(eu.alias),''), em.hostname) AS nombre,
         em.ip_actual, em.ultimo_reporte
  FROM equipo_usuario eu
  JOIN equipo_mon em ON em.id_equipo=eu.id_equipo
  WHERE eu.user_id=?
    AND em.ultimo_reporte < (NOW() - INTERVAL $offlineMin MINUTE)
  ORDER BY em.ultimo_reporte ASC
", "i", $userId);

// Trigger 2: Rojo en 10 min (por host)
$rojo10 = qp($conn, "
  SELECT em.id_equipo, COALESCE(NULLIF(TRIM(eu.alias),''), em.hostname) AS nombre,
         em.ip_actual, COUNT(*) AS total
  FROM equipo_usuario eu
  JOIN evento_puerto ep ON ep.id_equipo=eu.id_equipo
  JOIN puerto_catalogo pc ON pc.id_puerto=ep.id_puerto
  JOIN equipo_mon em ON em.id_equipo=eu.id_equipo
  WHERE eu.user_id=?
    AND ep.fecha_hora >= (NOW() - INTERVAL 10 MINUTE)
    AND pc.nivel_seguridad='Rojo'
  GROUP BY em.id_equipo, nombre, em.ip_actual
  HAVING total >= ?
  ORDER BY total DESC
", "ii", $userId, $rojo10minThreshold);

// Trigger 3: Criticos 1h (Rojo+Naranja)
$crit1h = qp($conn, "
  SELECT em.id_equipo, COALESCE(NULLIF(TRIM(eu.alias),''), em.hostname) AS nombre,
         em.ip_actual, COUNT(*) AS total
  FROM equipo_usuario eu
  JOIN evento_puerto ep ON ep.id_equipo=eu.id_equipo
  JOIN puerto_catalogo pc ON pc.id_puerto=ep.id_puerto
  JOIN equipo_mon em ON em.id_equipo=eu.id_equipo
  WHERE eu.user_id=?
    AND ep.fecha_hora >= (NOW() - INTERVAL 1 HOUR)
    AND pc.nivel_seguridad IN ('Rojo','Naranja')
  GROUP BY em.id_equipo, nombre, em.ip_actual
  HAVING total >= ?
  ORDER BY total DESC
", "ii", $userId, $crit1hThreshold);

ui_page_start("Alerts", "Triggers)");
?>
<div class="row g-3">
  <div class="col-lg-4">
    <div class="glass p-3">
      <div style="font-weight:950;">🔌 Host Offline</div>
      <div class="muted" style="font-size:12px;">No reporta en <?= (int)$offlineMin ?> min</div>
      <div class="table-responsive mt-2">
        <table class="table table-sm table-dark table-hover mb-0">
          <thead><tr><th>Host</th><th class="text-end">Último</th></tr></thead>
          <tbody>
          <?php if(!$offline): ?>
            <tr><td colspan="2" class="text-center muted">Todo bien</td></tr>
          <?php else: foreach($offline as $r): ?>
            <tr>
              <td>
                <a style="color:#b6d6ff; font-weight:900; text-decoration:none;"
                   href="host.php?id=<?= (int)$r["id_equipo"] ?>">
                  <?= h($r["nombre"]) ?>
                </a>
                <div class="muted" style="font-size:11px;"><?= h($r["ip_actual"]) ?></div>
              </td>
              <td class="text-end"><span class="pill pill-red"><?= h($r["ultimo_reporte"]) ?></span></td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="glass p-3">
      <div style="font-weight:950;">🟥 Rojo burst</div>
      <div class="muted" style="font-size:12px;">≥ <?= (int)$rojo10minThreshold ?> eventos Rojo en 10 min</div>
      <div class="table-responsive mt-2">
        <table class="table table-sm table-dark table-hover mb-0">
          <thead><tr><th>Host</th><th class="text-end">Total</th></tr></thead>
          <tbody>
          <?php if(!$rojo10): ?>
            <tr><td colspan="2" class="text-center muted">Sin bursts</td></tr>
          <?php else: foreach($rojo10 as $r): ?>
            <tr>
              <td>
                <a style="color:#b6d6ff; font-weight:900; text-decoration:none;"
                   href="host.php?id=<?= (int)$r["id_equipo"] ?>">
                  <?= h($r["nombre"]) ?>
                </a>
                <div class="muted" style="font-size:11px;"><?= h($r["ip_actual"]) ?></div>
              </td>
              <td class="text-end"><span class="pill pill-red"><?= (int)$r["total"] ?></span></td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="glass p-3">
      <div style="font-weight:950;">🟧 Criticos 1h</div>
      <div class="muted" style="font-size:12px;">≥ <?= (int)$crit1hThreshold ?> (Rojo+Naranja) en 1h</div>
      <div class="table-responsive mt-2">
        <table class="table table-sm table-dark table-hover mb-0">
          <thead><tr><th>Host</th><th class="text-end">Total</th></tr></thead>
          <tbody>
          <?php if(!$crit1h): ?>
            <tr><td colspan="2" class="text-center muted">Sin criticidad alta</td></tr>
          <?php else: foreach($crit1h as $r): ?>
            <tr>
              <td>
                <a style="color:#b6d6ff; font-weight:900; text-decoration:none;"
                   href="host.php?id=<?= (int)$r["id_equipo"] ?>">
                  <?= h($r["nombre"]) ?>
                </a>
                <div class="muted" style="font-size:11px;"><?= h($r["ip_actual"]) ?></div>
              </td>
              <td class="text-end"><span class="pill pill-orange"><?= (int)$r["total"] ?></span></td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php ui_page_end(); ?>
