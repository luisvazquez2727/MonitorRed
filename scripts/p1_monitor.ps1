# p1_monitor.ps1
# Version 0.2
# Obtiene direccion IP y MAC Address del equipo

# Obtener IP
$ip = Get-NetIPAddress `
    -AddressFamily IPv4 `
    -InterfaceAlias "Ethernet","Wi-Fi" `
    -ErrorAction SilentlyContinue |
    Where-Object { $_.IPAddress -notlike "169.254*" } |
    Select-Object -First 1 -ExpandProperty IPAddress

# Obtener MAC
$mac = Get-NetAdapter |
    Where-Object { $_.Status -eq "Up" } |
    Select-Object -First 1 -ExpandProperty MacAddress

Write-Output "IP del equipo: $ip"
Write-Output "MAC del equipo: $mac"

