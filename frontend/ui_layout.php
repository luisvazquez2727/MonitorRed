<?php
// ui_layout.php
if (session_status() === PHP_SESSION_NONE) session_start();

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function ui_active($name){
  $cur = basename($_SERVER["PHP_SELF"]);
  return ($cur === $name) ? 'active' : '';
}

function ui_badgeNivelClass($nivel){
  $n = strtolower((string)$nivel);
  if ($n === "verde") return "pill pill-green";
  if ($n === "amarillo") return "pill pill-yellow";
  if ($n === "naranja") return "pill pill-orange";
  if ($n === "rojo") return "pill pill-red";
  return "pill pill-gray";
}

function ui_page_start($title, $subtitle=""){
  $user = $_SESSION["usuario"] ?? "";
  ?>
  <!doctype html>
  <html lang="es">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
      :root{
        --bg:#070d18;
        --bg2:#0b1220;
        --card: rgba(16,26,46,.82);
        --stroke: rgba(255,255,255,.10);
        --muted:#8ea0c6;
        --txt:#e8eeff;
        --blue:#4f8cff;
        --g:#22c55e; --y:#facc15; --o:#fb923c; --r:#ff4d4d;
      }
      body{
        background: radial-gradient(1200px 700px at 10% 0%, rgba(79,140,255,.18), transparent 55%),
                    radial-gradient(900px 520px at 90% 10%, rgba(34,197,94,.12), transparent 60%),
                    linear-gradient(180deg, var(--bg), var(--bg2));
        color: var(--txt);
        min-height: 100vh;
      }
      .muted{ color: var(--muted); }
      .glass{
        background: var(--card);
        border: 1px solid var(--stroke);
        border-radius: 18px;
        box-shadow: 0 14px 40px rgba(0,0,0,.28);
      }

      /* Layout */
      .app{
        display:grid;
        grid-template-columns: 260px 1fr;
        gap: 16px;
        max-width: 1500px;
        margin: 0 auto;
        padding: 16px;
      }
      @media (max-width: 992px){
        .app{ grid-template-columns: 1fr; }
        .sidebar{ position: static !important; }
      }

      .sidebar{
        position: sticky;
        top: 16px;
        height: calc(100vh - 32px);
        padding: 14px;
        overflow:auto;
      }
      .brand{
        display:flex;
        align-items:center;
        gap: 10px;
        padding: 10px 10px 14px;
        border-bottom: 1px solid rgba(255,255,255,.08);
        margin-bottom: 12px;
      }
      .dot{
        width: 14px; height: 14px; border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, #9ecbff, #2b5cff);
        box-shadow: 0 0 22px rgba(79,140,255,.55);
      }
      .brand h5{ margin:0; font-weight:900; }
      .navlink{
        display:flex;
        align-items:center;
        justify-content:space-between;
        text-decoration:none;
        color: rgba(232,238,255,.9);
        padding: 10px 12px;
        border-radius: 14px;
        border: 1px solid rgba(255,255,255,.08);
        background: rgba(0,0,0,.12);
        margin-bottom: 10px;
        transition: .15s ease;
      }
      .navlink:hover{ background: rgba(79,140,255,.10); border-color: rgba(79,140,255,.22); }
      .navlink.active{
        background: rgba(79,140,255,.16);
        border-color: rgba(79,140,255,.34);
      }
      .navleft{ display:flex; align-items:center; gap:10px; font-weight:800; }
      .chip{
        font-size: 12px; font-weight: 900;
        border: 1px solid rgba(255,255,255,.12);
        background: rgba(0,0,0,.18);
        border-radius: 999px;
        padding: 2px 10px;
        color: rgba(232,238,255,.9);
      }

      .content{
        padding: 14px;
      }
      .topbar{
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap: 12px;
        margin-bottom: 12px;
      }
      .topbar h3{ margin:0; font-weight: 950; }
      .topbar small{ color: var(--muted); display:block; margin-top: 2px; }

      .btn{ border-radius: 12px; }
      .btn-outline-success{ border-color: rgba(34,197,94,.55); color:#b7f7d0; }
      .btn-outline-info{ border-color: rgba(79,140,255,.55); color:#b6d6ff; }
      .btn-outline-danger{ border-color: rgba(255,77,77,.55); color:#ffb3b3; }
      .btn-outline-light{ border-color: rgba(255,255,255,.20); color:#e8eeff; }

      .kpi{ padding: 14px; position:relative; overflow:hidden; }
      .kpi:before{
        content:""; position:absolute; inset:-2px;
        background: radial-gradient(800px 140px at 20% 0%, rgba(79,140,255,.16), transparent 55%);
        pointer-events:none;
      }
      .kpi .label{ color: var(--muted); font-size: 12px; }
      .kpi .value{ font-size: 32px; font-weight: 950; line-height: 1.05; margin-top: 4px; }
      .bar{ margin-top: 10px; height: 7px; background: rgba(255,255,255,.08); border-radius: 999px; overflow:hidden; }
      .bar > span{ display:block; height:100%; background: linear-gradient(90deg, rgba(79,140,255,.88), rgba(79,140,255,.25)); border-radius: 999px; }

      .pill{
        display:inline-flex; align-items:center; gap:6px;
        padding: 4px 10px; border-radius: 999px;
        font-size: 12px; font-weight: 900;
        border: 1px solid rgba(255,255,255,.14);
        background: rgba(0,0,0,.18);
        white-space: nowrap;
      }
      .pill::before{ content:""; width:7px; height:7px; border-radius:50%; background: rgba(255,255,255,.35); }
      .pill-green{ color:#a7f3d0; border-color: rgba(34,197,94,.35); }
      .pill-green::before{ background: var(--g); }
      .pill-yellow{ color:#fde68a; border-color: rgba(250,204,21,.35); }
      .pill-yellow::before{ background: var(--y); }
      .pill-orange{ color:#fed7aa; border-color: rgba(251,146,60,.35); }
      .pill-orange::before{ background: var(--o); }
      .pill-red{ color:#fecaca; border-color: rgba(255,77,77,.35); }
      .pill-red::before{ background: var(--r); }
      .pill-gray{ color:#cbd5e1; }

      .table-dark{
        --bs-table-bg: transparent;
        --bs-table-striped-bg: rgba(255,255,255,.03);
        --bs-table-hover-bg: rgba(79,140,255,.08);
        color: var(--txt);
      }
      .table thead th{
        color: rgba(232,238,255,.85);
        font-size: 12px;
        letter-spacing: .4px;
        text-transform: uppercase;
        border-bottom-color: rgba(255,255,255,.10);
      }
      .table tbody td{ border-top-color: rgba(255,255,255,.07); vertical-align: middle; }

      .mini{ width:100%; height:8px; background: rgba(255,255,255,.08); border-radius: 999px; overflow:hidden; }
      .mini > span{ display:block; height:100%; background: linear-gradient(90deg, rgba(79,140,255,.88), rgba(79,140,255,.22)); border-radius: 999px; }
    </style>
  </head>
  <body>

  <div class="app">
    <aside class="glass sidebar">
      <div class="brand">
        <div class="dot"></div>
        <div>
          <h5>Monitor</h5>
          <div class="muted" style="font-size:12px;"></div>
        </div>
      </div>

      <a class="navlink <?= ui_active('dashboard.php') ?>" href="dashboard.php">
        <div class="navleft">📡 Overview</div>
        <span class="chip">LIVE</span>
      </a>

      <a class="navlink <?= ui_active('hosts.php') ?>" href="hosts.php">
        <div class="navleft">🖥 Hosts</div>
        <span class="chip">Mis equipos</span>
      </a>

      <a class="navlink <?= ui_active('alerts.php') ?>" href="alerts.php">
        <div class="navleft">🚨 Alerts</div>
        <span class="chip">Triggers</span>
      </a>

      <div class="muted" style="font-size:12px; margin-top:14px;">
        Sesión: <b><?= h($user) ?></b>
      </div>
      <div class="d-grid gap-2 mt-2">
        <a class="btn btn-outline-success btn-sm" href="generar_codigo_equipo.php">➕ Vincular equipo</a>
        <a class="btn btn-outline-primary btn-sm" href="agente.php">⬇ Descargar agente</a>
        <a class="btn btn-outline-danger btn-sm" href="logout.php">Salir</a>
      </div>

      <div class="muted" style="font-size:11px; margin-top:14px;">
        Tip: “Hosts” para ver inventario y “Alerts” para ver triggers.
      </div>
    </aside>

    <main class="content">
      <div class="topbar">
        <div>
          <h3><?= h($title) ?></h3>
          <?php if ($subtitle !== ""): ?>
            <small><?= h($subtitle) ?></small>
          <?php endif; ?>
        </div>
        <div class="d-flex gap-2 flex-wrap justify-content-end">
          <a class="btn btn-outline-info btn-sm" href="<?= h(basename($_SERVER["PHP_SELF"])) ?>">Actualizar</a>
        </div>
      </div>
<?php
}

function ui_page_end(){
  ?>
    </main>
  </div>
  </body>
  </html>
  <?php
}
