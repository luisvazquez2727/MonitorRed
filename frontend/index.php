<?php
session_start();

/*
  ✅ SOLO redirigir si:
  - hay sesión
  - y NO estamos mostrando animación de éxito
*/
if (isset($_SESSION["user_id"]) && !isset($_GET["ok"])) {
  header("Location: dashboard.php");
  exit;
}

$err = isset($_GET["error"]);
$reg = isset($_GET["reg"]);
$ok  = isset($_GET["ok"]);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Monitor de Puertos</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <canvas id="bg" class="bg-canvas"></canvas>
  <script defer src="bg.js"></script>

  <!-- POPUP ERROR -->
  <div id="popup-skull" class="popup <?= $err ? 'show' : '' ?>">
    <div class="popup-card danger">
      <div class="popup-icon">
        <svg viewBox="0 0 24 24" width="46" height="46">
          <path fill="currentColor"
            d="M12 2C7 2 3 6 3 11c0 2.6 1.1 5 2.9 6.6V21a1 1 0 0 0 1 1h2v-2h2v2h2v-2h2v2h2a1 1 0 0 0 1-1v-3.4A9 9 0 0 0 21 11c0-5-4-9-9-9Zm-4 9a2 2 0 1 1 0-4a2 2 0 0 1 0 4Zm8 0a2 2 0 1 1 0-4a2 2 0 0 1 0 4Zm-6 4h8v2h-8v-2Z"/>
        </svg>
      </div>
      <div class="popup-text">
        <div class="popup-title">Acceso denegado</div>
        <div class="popup-sub">Usuario o contraseña incorrectos</div>
      </div>
      <button class="popup-close" onclick="closePopup('popup-skull')">×</button>
    </div>
  </div>

  <!-- POPUP OK -->
  <div id="popup-lock" class="popup <?= $ok ? 'show' : '' ?>">
    <div class="popup-card ok">
      <div class="popup-icon">
        <svg class="lock-open" viewBox="0 0 24 24" width="46" height="46">
          <path class="shackle" fill="currentColor"
            d="M17 8h-1V6a4 4 0 0 0-8 0h2a2 2 0 0 1 4 0v2H7a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2Z"/>
          <path class="body" fill="currentColor" d="M7 10h10v10H7V10Z"/>
        </svg>
      </div>
      <div class="popup-text">
        <div class="popup-title">Acceso concedido</div>
        <div class="popup-sub">Entrando al dashboard…</div>
      </div>
    </div>
  </div>

  <div class="auth-wrap">
    <!-- BRAND + SCANNER + RADAR -->
    <div class="brand brand-scan">
      <div class="brand-stack">
        <div class="radar-wrap">
          <img src="https://dsantana.fimaz.uas.edu.mx/lisi3310/imajen/scan-1912.gif" class="radar-img" alt="Radar">
        </div>

        <div class="scan-box">
          <div class="scan-title">Monitor de Red</div>
          <div class="scan-sub">Acceso al dashboard de monitoreo</div>
          <div class="scan-line"></div>
        </div>
      </div>
    </div>

    <!-- LOGIN -->
    <div class="card card-advanced">
      <h2>Iniciar sesión</h2>
      <p class="sub">Usa tu usuario registrado para ver los eventos de monitoreo.</p>

      <?php if ($reg): ?>
        <div class="alert ok">✅ Cuenta creada. Ahora inicia sesión.</div>
      <?php endif; ?>

      <form action="validar.php" method="POST">
        <div class="field">
          <label>Usuario</label>
          <div class="input-wrap">
            <span class="input-ico">👤</span>
            <!-- ✅ IMPORTANTE: ID para que JS lo encuentre -->
            <input class="input input-ico-pad" id="usuario" name="usuario" required>
          </div>
        </div>

        <div class="field">
          <label>Contraseña</label>
          <div class="input-wrap">
            <span class="input-ico">🔒</span>
            <input class="input input-ico-pad" id="password" name="password" type="password" required>
            <button class="peek" type="button" onclick="togglePwd()">👁</button>
          </div>
        </div>

        <div class="row">
          <span class="small">¿No tienes cuenta?
            <a class="link" href="registro.php">Regístrate</a>
          </span>
        </div>

        <div class="field">
          <button class="btn">Entrar</button>
        </div>
      </form>
    </div>

    <div class="footer">© <?= date("Y") ?> Monitor de Puertos</div>
  </div>

  <script>
    function togglePwd(){
      const p = document.getElementById("password");
      p.type = (p.type === "password") ? "text" : "password";
    }

    function closePopup(id){
      const el = document.getElementById(id);
      if(el) el.classList.remove("show");
    }

    // ⏱️ tiempo suficiente para ver candado
    const ok = <?= $ok ? 'true' : 'false' ?>;
    if(ok){
      setTimeout(() => {
        window.location.href = "dashboard.php";
      }, 2200);
    }

    const err = <?= $err ? 'true' : 'false' ?>;
    if(err){
      setTimeout(() => closePopup("popup-skull"), 2200);
    }

    // =========================
    // ⛔ BLOQUEAR CARACTERES ESPECIALES (EN LA PÁGINA)
    // =========================

    // Usuario: solo letras, números, _ y .
    const userAllowed = /[a-zA-Z0-9_.]/;

    // Password: letras, números y símbolos seguros: @#$%^&*()_+=-
    const passAllowed = /[a-zA-Z0-9@#$%^&*()_+=\-]/;

    function blockSpecialChars(input, allowedRegex){
      input.addEventListener("keypress", (e) => {
        const ch = e.key;
        if (ch.length === 1 && !allowedRegex.test(ch)) {
          e.preventDefault();
        }
      });

      input.addEventListener("input", () => {
        input.value = input.value
          .split("")
          .filter(ch => allowedRegex.test(ch))
          .join("");
      });
    }

    const u = document.getElementById("usuario");
    const p = document.getElementById("password");

    if (u) blockSpecialChars(u, userAllowed);
    if (p) blockSpecialChars(p, passAllowed);
  </script>
</body>
</html>