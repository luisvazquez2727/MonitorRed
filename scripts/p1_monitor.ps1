# Version 0.1
# Obtiene la direccion IP del equipo

$ip = Get-NetIPAddress `
    -AddressFamily IPv4 `
    -InterfaceAlias "Ethernet","Wi-Fi" `
    -ErrorAction SilentlyContinue |
    Where-Object { $_.IPAddress -notlike "169.254*" } |
    Select-Object -First 1 -ExpandProperty IPAddress

Write-Output "IP del equipo: $ip"
