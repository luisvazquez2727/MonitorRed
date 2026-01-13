<?php
require "conexion.php";
session_start();

$usuario = trim($_POST["usuario"] ?? "");
$pass    = $_POST["password"] ?? "";

$stmt = $conn->prepare("SELECT id, usuario, password, rol, verificado, email FROM usuarios WHERE usuario=? LIMIT 1");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

// ❌ Si no existe usuario o password mal
if (!$row || !password_verify($pass, $row["password"])) {
  header("Location: index.php?error=1");
  exit;
}

// ✅ Si existe y password correcto, PERO NO está verificado
if ((int)$row["verificado"] !== 1) {
  // No crear sesión, mandarlo a verificar
  header("Location: verificar.php?email=" . urlencode($row["email"]));
  exit;
}

// ✅ Ya verificado → crear sesión
$_SESSION["user_id"] = (int)$row["id"];
$_SESSION["usuario"] = $row["usuario"];
$_SESSION["rol"]     = $row["rol"];

// ✅ Volver al login para mostrar el candado abriéndose
header("Location: index.php?ok=1");
exit;

