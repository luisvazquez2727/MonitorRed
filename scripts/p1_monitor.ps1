# p1_monitor.ps1
# Version 0.4
# Obtiene IP, MAC, Hostname, Sistema Operativo y Fabricante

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

Write-Output "Hostname: $hostname"
Write-Output "Sistema Operativo: $os"
Write-Output "Fabricante: $manufacturer"
Write-Output "IP: $ip"
Write-Output "MAC: $mac"

