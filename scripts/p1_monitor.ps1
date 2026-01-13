# p1_monitor.ps1
# Version 0.3
# Obtiene IP, MAC y Hostname del equipo

# Hostname
$hostname = $env:COMPUTERNAME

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

Write-Output "Hostname: $hostname"
Write-Output "IP: $ip"
Write-Output "MAC: $mac"

