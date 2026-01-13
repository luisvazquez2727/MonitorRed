<?php
// ingest.php
// Version 0.8
// Recibe datos del agente y los guarda en BD

require "conexion.php";

$hostname = $_POST["hostname"] ?? "";
$mac      = $_POST["mac"] ?? "";
$ip       = $_POST["ip"] ?? "";
$os       = $_POST["os"] ?? "";
$fabric   = $_POST["fabricante"] ?? "";
$proto    = $_POST["protocolo"] ?? "";
$puerto   = (int)($_POST["puerto"] ?? 0);

// 1. Fabricante
$stmt = $conn->prepare("SELECT id_fabricante FROM fabricante WHERE nombre=?");
$stmt->bind_param("s", $fabric);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    $stmt2 = $conn->prepare("INSERT INTO fabricante (nombre) VALUES (?)");
    $stmt2->bind_param("s", $fabric);
    $stmt2->execute();
    $id_fabricante = $stmt2->insert_id;
} else {
    $row = $res->fetch_assoc();
    $id_fabricante = $row["id_fabricante"];
}

// 2. Equipo
$stmt = $conn->prepare("SELECT id_equipo FROM equipo WHERE mac=?");
$stmt->bind_param("s", $mac);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    $stmt2 = $conn->prepare("
        INSERT INTO equipo (hostname, mac, ip, sistema_operativo, id_fabricante)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt2->bind_param("ssssi", $hostname, $mac, $ip, $os, $id_fabricante);
    $stmt2->execute();
    $id_equipo = $stmt2->insert_id;
} else {
    $row = $res->fetch_assoc();
    $id_equipo = $row["id_equipo"];
}

// 3. Protocolo
$stmt = $conn->prepare("SELECT id_protocolo FROM protocolo WHERE nombre=?");
$stmt->bind_param("s", $proto);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$id_protocolo = $row["id_protocolo"];

// 4. Uso de puerto
$stmt = $conn->prepare("
    INSERT INTO uso_puerto (id_equipo, id_protocolo, puerto, fecha)
    VALUES (?, ?, ?, NOW())
");
$stmt->bind_param("iii", $id_equipo, $id_protocolo, $puerto);
$stmt->execute();

echo "OK";
?>
