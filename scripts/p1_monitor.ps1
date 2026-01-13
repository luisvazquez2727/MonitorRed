# p1_monitor.ps1
# Version 0.5
# Obtiene informacion del equipo y escanea puertos TCP y UDP

# Hostname
$hostname = $env:COMPUTERNAME

# Sistema Operativo
$os = (Get-CimInstance Win32_OperatingSystem).Caption

# Fabricante
$manufacturer = (Get-CimInstance Win32_ComputerSystem).Manufacturer

# IP
$ip = Get-NetIPAddress `
    -AddressFamily IPv4 `
    -InterfaceAlias "Ethernet","Wi-Fi" `
    -ErrorAction SilentlyContinue |
    Where-Object { $_.IPAddress -notlike "169.254*" } |
    Select-Object -First 1 -ExpandProperty IPAddress

# MAC
$mac = Get-NetAdapter |
    Where-Object { $_.Status -eq "Up" } |
    Select-Object -First 1 -ExpandProperty MacAddress

Write-Output "=== INFORMACION DEL EQUIPO ==="
Write-Output "Hostname: $hostname"
Write-Output "Sistema Operativo: $os"
Write-Output "Fabricante: $manufacturer"
Write-Output "IP: $ip"
Write-Output "MAC: $mac"

Write-Output ""
Write-Output "=== PUERTOS TCP ==="

Get-NetTCPConnection -ErrorAction SilentlyContinue |
Select-Object LocalPort, State |
Sort-Object LocalPort |
ForEach-Object {
    Write-Output "TCP Puerto: $($_.LocalPort) Estado: $($_.State)"
}

Write-Output ""
Write-Output "=== PUERTOS UDP ==="

Get-NetUDPEndpoint -ErrorAction SilentlyContinue |
Select-Object LocalPort |
Sort-Object LocalPort |
ForEach-Object {
    Write-Output "UDP Puerto: $($_.LocalPort)"
}


