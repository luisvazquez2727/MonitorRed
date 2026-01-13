; MonitorRed Installer
; Version 1.1
; Instala Script + Servicio + System Tray

#define AppName "MonitorRed"
#define AppVersion "1.1"
#define AppPublisher "Monitor de Red"
#define InstallDir "C:\MonitorRed"

[Setup]
AppId={{A8F7D1C3-1234-4E9A-ABCD-123456789001}}
AppName={#AppName}
AppVersion={#AppVersion}
AppPublisher={#AppPublisher}
DefaultDirName={#InstallDir}
DefaultGroupName={#AppName}
OutputBaseFilename=MonitorRed_Setup
Compression=lzma
SolidCompression=yes
PrivilegesRequired=admin

[Dirs]
Name: "{#InstallDir}"
Name: "{#InstallDir}\scripts"
Name: "{#InstallDir}\service"
Name: "{#InstallDir}\tray"

[Files]
; Script PowerShell
Source: "..\scripts\p1_monitor.ps1"; DestDir: "{#InstallDir}\scripts"; Flags: ignoreversion

; Servicio Windows (ejecutable compilado)
; ⚠️ Aquí va tu EXE del servicio
; Source: "..\service\publish\MonitorRed.Service.exe"; DestDir: "{#InstallDir}\service"; Flags: ignoreversion

; System Tray (ejecutable compilado)
; ⚠️ Aquí va tu EXE del tray
; Source: "..\tray\publish\MonitorRed.Tray.exe"; DestDir: "{#InstallDir}\tray"; Flags: ignoreversion

[Run]
; Crear el servicio Windows
Filename: "sc.exe"; Parameters: "create MonitorRedService binPath= ""{#InstallDir}\service\MonitorRed.Service.exe"" start= auto"; Flags: runhidden
Filename: "sc.exe"; Parameters: "start MonitorRedService"; Flags: runhidden

; Ejecutar System Tray al finalizar
Filename: "{#InstallDir}\tray\MonitorRed.Tray.exe"; Description: "Iniciar MonitorRed"; Flags: nowait postinstall skipifsilent

[UninstallRun]
Filename: "sc.exe"; Parameters: "stop MonitorRedService"; Flags: runhidden
Filename: "sc.exe"; Parameters: "delete MonitorRedService"; Flags: runhidden
