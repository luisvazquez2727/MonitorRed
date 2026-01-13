\# MonitorRed – Monitor de Actividad de Protocolos de Red



MonitorRed es un sistema completo para el monitoreo de actividad de red en

equipos Windows. El proyecto fue desarrollado de forma incremental y versionado

con Git, iniciando desde un script PowerShell básico hasta llegar a una solución

integral con servicio Windows, System Tray, backend, base de datos, interfaz web

e instalador.



---



\## 🎯 Objetivo del Proyecto

Desarrollar una herramienta capaz de:

\- Capturar información del equipo

\- Monitorear el uso de puertos de red

\- Evitar registros duplicados

\- Almacenar la información en una base de datos

\- Mostrar los datos mediante una interfaz web

\- Ejecutarse automáticamente en Windows



---



\## 🧩 Arquitectura del Sistema



Script PowerShell  

→ Servicio Windows  

→ Backend PHP  

→ Base de Datos MySQL  

→ Front-End Web  

→ System Tray (interacción con el usuario)



---



\## ⚙️ Funcionalidades Principales



\- Obtención de:

&nbsp; - Dirección IP

&nbsp; - Dirección MAC

&nbsp; - Hostname

&nbsp; - Sistema Operativo

&nbsp; - Fabricante del equipo

\- Escaneo de puertos TCP y UDP

\- Regla de deduplicación (10 minutos)

\- Registro de actividad en base de datos

\- Ejecución automática mediante servicio Windows

\- Aplicación System Tray para control del monitoreo

\- Interfaz web para visualización de datos

\- Instalador automático del sistema



---



\## 🛠️ Tecnologías Utilizadas



\- PowerShell

\- PHP

\- MySQL

\- C# (.NET – Worker Service)

\- HTML / CSS / JavaScript

\- Git y GitHub

\- Inno Setup



---



\## 🧪 Versionado del Proyecto (Resumen)



\- v0.1 – Script: obtención de IP

\- v0.2 – Script: MAC Address

\- v0.3 – Script: Hostname

\- v0.4 – Script: Sistema Operativo y Fabricante

\- v0.5 – Script: Escaneo de puertos TCP/UDP

\- v0.6 – Script: Deduplicación de puertos

\- v0.7 – Base de datos

\- v0.8 – Backend PHP

\- v0.9 – Servicio Windows

\- v0.10 – System Tray

\- v1.1 – Instalador

\- v1.2 – Front-End Web







