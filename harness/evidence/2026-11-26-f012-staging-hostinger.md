# F-012 · Validación local del candidato e inspección de staging

Fecha: 2026-11-26T05:31:33-05:00. Alcance: [DEC-035](../feedback/2026-11-26-DEC-035-staging-hostinger.md).

## Candidato

- Base Git `d886cb18000578cbffc1cecfff8a8f7dbbe854de`, con exclusión local de
  `/clear` en `.gitattributes`. El manifiesto de trabajo conserva los mismos
  3.845 hashes de archivos de ejecución del ZIP anterior.
- `.runtime/releases/projecta-0.2.0-preview-1e5ccd588f33.zip`, SHA-256
  `df29e83fd64e48b65371a32287932c4745e9782d20f6087e3be9e7710946a872`.
  Evidencia F-020 sellada a las 05:28:01 -05:00, válida para empaquetar 24 horas.
- Pruebas locales con datos sintéticos: SQLite 152/561, MariaDB 64/349, 80
  comprobaciones de errores HTTP, 30 comprobaciones de reglas Apache, flujos
  MFA/API/MCP, Chromium y 16 pruebas del gate. Los audits Composer de raíz y
  MCP pasaron. Se verificaron la extracción y los hashes del ZIP exacto, y
  cuatro errores reales de conexión devolvieron 503 seguro.
- Chromium aislado aprobó login, alta MFA y desafío posterior en cinco tamaños
  de pantalla, con controles alcanzables, sin desbordamiento horizontal y
  comprobación de foco del teclado en login. F-015 conserva su matriz pendiente.

## Staging

- El conector OAuth de Hostinger identificó el sitio activo en Web Business.
  Confirmó PHP 8.5.13, SimpleXML, DOM, XML, GD, mbstring, OpenSSL, sesiones,
  PDO con `nd_pdo_mysql`, ZIP, SSL activo y redirección HTTPS. `.user.ini`
  desactiva la presentación de errores y habilita su registro.
- Hay una instalación de Projecta 0.2.0 y una base asignada. Su manifiesto
  coincide con el del ZIP anterior; la solicitud HEAD al ZIP anterior devuelve
  403. El manifiesto identifica la versión instalada, sin verificar todos los
  bytes desplegados ni el estado de la base.
- El conector de este plan carece de una operación de copia o restauración web.
  La operación de despliegue disponible documenta reemplazo del sitio y uso solo
  con archivos estáticos. El navegador devolvió un requisito de actualización
  de Codex al conectar con hPanel. Se solicitó acceso operativo a hPanel o SSH.
  No se hicieron escrituras en Hostinger ni se conectó a su base.

- Seguimiento 2026-11-26T06:09:14-05:00. Se verificó SSH mediante la clave
  dedicada y la huella ED25519 que ya estaba registrada localmente. El PHP
  predeterminado en consola es 8.3.37 y el binario alterno PHP 8.5.13 tiene
  PDO MySQL. Están disponibles `tar` y `mariadb-dump`. No hay copias visibles
  en el directorio del sitio. La comprobación no cubre el respaldo de hPanel.
  Acciones de solo lectura, sin levantar la aplicación ni acceder a su base.

## Criterio de salida por rendimiento

El benchmark HTTP de F-013 con 10 procesos, 100 proyectos y 10.000 tareas
sintéticas se interrumpió en `createTask` con error JSON-RPC `-32603`. Quedaron
nueve tareas sintéticas del benchmark en la base pese a las respuestas de error.
Un primer reintento detectó esos restos y se detuvo en la preparación de datos.
Tras retirar solo las tareas de la prueba, una repetición con diagnóstico de
InnoDB volvió a fallar en `createTask` y registró seis interbloqueos, todos en
inserciones a `project_daily_column_stats`. Se retiraron las seis tareas
sintéticas que dejó esa repetición. Sin p95 válido para esta entrega.
La corrección debe verificar la consistencia de la creación de la tarea y la
actualización de estadísticas cuando se ejecutan simultáneamente.

Siguiente: verificar un respaldo de archivos, base y material
privado de la instalación actual, usar una base sintética separada e instalar y
ensayar la restauración. Confirmar SAPI, versión efectiva de MariaDB, cuotas y
pruebas de staging. Resolver el fallo de concurrencia y verificar los umbrales
de F-013 antes de aprobar la salida para el otro dominio de producción.
