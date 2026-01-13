# p1_monitor.ps1
# Version 0.6
# Escaneo con deduplicacion de puertos (ventana 10 minutos)

# ====== CONFIG ======
$windowMinutes = 10
$stateFile = "$PSScriptRoot\state_ports.json"

# ====== CARGAR ESTADO ======
if (Test-Path $stateFile) {
    $state = Get-Content $stateFile | ConvertFrom-Json
} else {
    $state = @{}
}

$now = Get-Date

function Should-Register {
    param(
        [string]$Key
    )
    if ($state.ContainsKey($Key)) {
        $last = Get-Date $state[$Key]
        if (($now - $last).TotalMinutes -lt $windowMinutes) {
            return $false
        }
    }
    $state[$Key] = $now.ToString("o")
    return $true
}

# ====== INFO EQUIPO ======
$hostname = $env:COMPUTERNAME
$os = (Get-CimInstance Win32_OperatingSystem).Caption
$manufacturer = (Get-CimInstance Win32_ComputerSystem).Manufacturer

$ip = Get-NetIPAddress `
    -AddressFamily IPv4 `
    -InterfaceAlias "Ethernet","Wi-Fi" `
    -ErrorAction SilentlyContinue |
    Where-Object { $_.IPAddress -notlike "169.254*" } |
    Select-Object -First 1 -ExpandProperty IPAddress

$mac = Get-NetAdapter |
    Where-Object { $_.Status -eq "Up" } |
    Select-Object -First 1 -ExpandProperty MacAddress

Write-Output "=== EQUIPO ==="
Write-Output "Hostname: $hostname"
Write-Output "OS: $os"
Write-Output "Fabricante: $manufacturer"
Write-Output "IP: $ip"
Write-Output "MAC: $mac"

Write-Output ""
Write-Output "=== PUERTOS REGISTRADOS (sin duplicados 10 min) ==="

# ====== TCP ======
Get-NetTCPConnection -ErrorAction SilentlyContinue |
ForEach-Object {
    $key = "$mac|TCP|$($_.LocalPort)"
    if (Should-Register $key) {
        Write-Output "TCP Puerto: $($_.LocalPort) Estado: $($_.State)"
    }
}

# ====== UDP ======
Get-NetUDPEndpoint -ErrorAction SilentlyContinue |
ForEach-Object {
    $key = "$mac|UDP|$($_.LocalPort)"
    if (Should-Register $key) {
        Write-Output "UDP Puerto: $($_.LocalPort)"
    }
}

# ====== GUARD



