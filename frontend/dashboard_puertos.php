<?php
require "conexion.php";

// --- Puertos por nivel de seguridad ---
$niveles = [];
$res = $conn->query("
  SELECT pc.nivel_seguridad, COUNT(*) AS total
  FROM evento_puerto ep
  JOIN puerto_catalogo pc ON ep.id_puerto = pc.id_puerto
  GROUP BY pc.nivel_seguridad
");
while ($row = $res->fetch_assoc()) {
  $niveles[$row["nivel_seguridad"]] = (int)$row["total"];
}

// --- TCP vs UDP ---
$protocolos = [];
$res = $conn->query("
  SELECT pc.transport, COUNT(*) AS total
  FROM evento_puerto ep
  JOIN puerto_catalogo pc ON ep.id_puerto = pc.id_puerto
  GROUP BY pc.transport
");
while ($row = $res->fetch_assoc()) {
  $protocolos[$row["transport"]] = (int)$row["total"];
}

// --- Top puertos ---
$topPuertos = [];
$res = $conn->query("
  SELECT pc.puerto, pc.transport, COUNT(*) AS total
  FROM evento_puerto ep
  JOIN puerto_catalogo pc ON ep.id_puerto = pc.id_puerto
  GROUP BY pc.puerto, pc.transport
  ORDER BY total DESC
  LIMIT 10
");
while ($row = $res->fetch_assoc()) {
  $topPuertos[] = $row;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dashboard – Monitor de Puertos</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { font-family: Arial; background:#f4f6f9; padding:20px; }
    h1 { text-align:center; }
    .grid { display:grid; grid-template-columns: 1fr 1fr; gap:20px; }
    .card { background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,.1); }
    table { width:100%; border-collapse:collapse; }
    th,td { padding:8px; border-bottom:1px solid #ddd; text-align:center; }
  </style>
</head>
<body>

<h1>📊 Dashboard – Monitor de Puertos</h1>

<div class="grid">
  <div class="card">
    <h3>Puertos por Nivel de Seguridad</h3>
    <canvas id="seguridadChart"></canvas>
  </div>

  <div class="card">
    <h3>TCP vs UDP</h3>
    <canvas id="protocolosChart"></canvas>
  </div>
</div>

<div class="card" style="margin-top:20px;">
  <h3>Top 10 Puertos Más Usados</h3>
  <table>
    <tr>
      <th>Puerto</th>
      <th>Protocolo</th>
      <th>Eventos</th>
    </tr>
    <?php foreach ($topPuertos as $p): ?>
    <tr>
      <td><?= $p["puerto"] ?></td>
      <td><?= $p["transport"] ?></td>
      <td><?= $p["total"] ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

<script>
const seguridadData = {
  labels: <?= json_encode(array_keys($niveles)) ?>,
  datasets: [{
    data: <?= json_encode(array_values($niveles)) ?>,
    backgroundColor: ['green','orange','red','yellow']
  }]
};

new Chart(document.getElementById('seguridadChart'), {
  type: 'pie',
  data: seguridadData
});

const protocolosData = {
  labels: <?= json_encode(array_keys($protocolos)) ?>,
  datasets: [{
    data: <?= json_encode(array_values($protocolos)) ?>,
    backgroundColor: ['#007bff','#6c757d']
  }]
};

new Chart(document.getElementById('protocolosChart'), {
  type: 'pie',
  data: protocolosData
});
</script>

</body>
</html>