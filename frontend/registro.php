<?php
require "conexion.php";
require "mailer.php";
session_start();

$email = trim($_GET["email"] ?? "");

if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  header("Location: verificar.php?email=" . urlencode($email) . "&error=1");
  exit;
}

// Buscar usuario
$stmt = $conn->prepare("SELECT id, verificado FROM usuarios WHERE email=? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) {
  // no existe
  header("Location: verificar.php?email=" . urlencode($email) . "&error=1");
  exit;
}

if ((int)$row["verificado"] === 1) {
  // ya verificado, al login
  header("Location: index.php?reg=1");
  exit;
}

// Generar nuevo código y expiración
$codigo = (string)random_int(100000, 999999);
$expira = date("Y-m-d H:i:s", time() + (10 * 60));

// Guardar nuevo código
$stmt = $conn->prepare("UPDATE usuarios SET codigo_verificacion=?, codigo_expira=? WHERE id=? LIMIT 1");
$uid = (int)$row["id"];
$stmt->bind_param("ssi", $codigo, $expira, $uid);
$stmt->execute();
$stmt->close();

// Enviar correo
$enviado = enviarCodigo($email, $codigo);

// Si falla correo, de todos modos lo mandamos a verificar para que intente otra vez
if (!$enviado) {
  header("Location: verificar.php?email=" . urlencode($email) . "&error=1");
  exit;
}

// Volver a verificar
header("Location: verificar.php?email=" . urlencode($email));
exit;
