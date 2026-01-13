<?php
require "conexion.php";
session_start();

$error = "";
$email = trim($_GET["email"] ?? ($_POST["email"] ?? ""));

if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $error = "Email inválido. Regresa al registro e intenta de nuevo.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $error === "") {
  $codigo = trim($_POST["codigo"] ?? "");

  if (!preg_match('/^[0-9]{6}$/', $codigo)) {
    $error = "El código debe ser de 6 dígitos.";
  } else {
    $stmt = $conn->prepare("SELECT id, verificado, codigo_verificacion, codigo_expira FROM usuarios WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();

    if (!$row) {
      $error = "No existe una cuenta con ese email.";
    } elseif ((int)$row["verificado"] === 1) {
      header("Location: index.php?reg=1");
      exit;
    } else {
      $dbCode = (string)($row["codigo_verificacion"] ?? "");
      $expira = (string)($row["codigo_expira"] ?? "");

      if ($dbCode === "" || $expira === "") {
        $error = "Tu código no está disponible. Pide reenviar el código.";
      } else {
        $exp = strtotime($expira);
        if (time() > $exp) {
          $error = "El código ya expiró. Pide reenviar un código nuevo.";
        } elseif ($codigo !== $dbCode) {
          $error = "Código incorrecto. Intenta de nuevo.";
        } else {
          $stmt = $conn->prepare("UPDATE usuarios SET verificado=1, codigo_verificacion=NULL, codigo_expira=NULL WHERE id=? LIMIT 1");
          $uid = (int)$row["id"];
          $stmt->bind_param("i", $uid);
          $stmt->execute();
          $stmt->close();

          header("Location: index.php?reg=1");
          exit;
        }
      }
    }
  }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Verificar cuenta - Monitor de Puertos</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <canvas id="bg" class="bg-canvas"></canvas>
  <script defer src="bg.js"></script>

  <div class="auth-wrap">
    <div class="card card-advanced">
      <h2 style="text-align:center;">Verifica tu cuenta</h2>
      <p class="sub" style="text-align:center;">
        Ingresa el código de 6 dígitos enviado a:<br>
        <strong><?= htmlspecialchars($email) ?></strong>
      </p>

      <?php if ($error): ?>
        <div class="alert err"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" autocomplete="off">
        <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">

        <div class="field">
          <label>Código (6 dígitos)</label>
          <div class="input-wrap">
            <span class="input-ico">🔑</span>
            <input class="input input-ico-pad" id="codigo" name="codigo"
                   inputmode="numeric" maxlength="6" placeholder="123456" required>
          </div>
        </div>

        <div class="field">
          <button class="btn" type="submit">Verificar</button>
        </div>
      </form>

      <div class="row" style="margin-top:10px;">
        <span class="small">
          ¿Te equivocaste de email?
          <a class="link" href="registro.php">Regresar</a>
        </span>
      </div>

      <div class="row" style="margin-top:10px;">
        <span class="small">
          ¿No te llegó el código?
          <a class="link" href="reenviar_codigo.php?email=<?= urlencode($email) ?>">Reenviar</a>
        </span>
      </div>
    </div>

    <div class="footer">© <?= date("Y") ?> Monitor de Puertos</div>
  </div>

  <script>
    const c = document.getElementById("codigo");
    if (c) c.addEventListener("input", () => {
      c.value = c.value.replace(/[^0-9]/g, "").slice(0, 6);
    });
  </script>
</body>
</html>