# F-012 · Entrega validada en staging · 2026-11-26T06:33:11-05:00

Sin feature activa. Desplegado en `projecta.rvsoftware.site` por SSH con
respaldo privado comprobado, recuperación sintética y prueba de reversión.
Los 3.846 hashes del sitio coinciden con el ZIP corregido. Login y metadatos
OAuth públicos pasan y las rutas privadas comprobadas devuelven 403.
El benchmark local aprobó 7/7 flujos, cero interbloqueos y `createTask`
170,48 ms p95. ZIP `.runtime/releases/projecta-0.2.0-preview-c7828f6461b2.zip`.
[Evidencia](evidence/2026-11-26-f012-release-staging.md). DEC-036.
Siguiente: identificar destino de producción y confirmar su autorización.

---

# F-012 · Acceso SSH a staging comprobado · 2026-11-26T06:09:14-05:00

Sin feature activa. DEC-035 autoriza el ensayo en `projecta.rvsoftware.site`.
PHP 8.5.13, extensiones y HTTPS comprobados mediante el conector. El sitio ya
ejecuta Projecta con el manifiesto anterior. SSH con clave pública y verificación
estricta del servidor funciona. F-012 conserva pendientes de respaldo, instalación
aislada, cuotas y recuperación en Hostinger. No hay respaldo comprobado aún.
El dominio de producción es distinto y sigue por identificar.

ZIP local verificado: `.runtime/releases/projecta-0.2.0-preview-1e5ccd588f33.zip`.
SHA-256 `df29e83fd64e48b65371a32287932c4745e9782d20f6087e3be9e7710946a872`.
SQLite 152/561, MariaDB 64/349, pruebas F-020 y revisión local de login/MFA pasan.
El benchmark de salida falló en `createTask` con seis interbloqueos en
`project_daily_column_stats` durante la repetición diagnóstica. Sin p95 válido.
[Evidencia y siguiente paso](evidence/2026-11-26-f012-staging-hostinger.md).

---

# F-020 - Correccion de empaquetado verificada - 2026-11-14T21:39:38-05:00

Sin feature activa. F-020 validated: metadata Git del paquete raiz Composer
estabilizada sin editar vendor. 16 tests del gate, MariaDB 64/349, HTTP/MCP,
navegador y ZIP extraido pasan. Estados anteriores conservados; sin despliegue.
ZIP actual: .runtime/releases/projecta-0.2.0-preview-88f1e99112a1.zip
SHA256 94a7f487c28aabbc9d91f9379fcd0330f8652e3f6560016f57d308a0cae0c865.
El comando README funciona y dos ejecuciones producen el mismo ZIP/hash.
[Evidencia](evidence/2026-11-14-f020-composer-packaging.md). DEC-034.
La configuracion/cuota/recuperacion del hosting sigue pendiente bajo alcance
especifico. F-012/F-015/F-019 conservan bloqueos. No autoriza produccion.

---

# F-020 ? Validaci?n local final ? 2026-11-14T20:38:10-05:00

Sin feature activa. F-020 validated en copia aislada: errores HTTP contenidos,
tablero manual, rutas/proxy/cach? reforzados y gate obligatorio de empaquetado.
80 fallos HTTP, SQLite 152/561, MariaDB 64/349, HTTP API/MFA/MCP y Chromium pasan.
Descarga sint?tica 80 MB con PHP64M pasa; Apache 25 denegadas/5 permitidas y gate 11 tests.
ZIP exacto: .runtime/releases/projecta-0.2.0-preview-48bc10ea5761.zip
SHA256 105fac3e28a1b139a1d86e37f7736d2e775fbb1e217be0fc0d1d0f86e8309bdb.
Extracci?n/hashes y cuatro conexiones rechazadas con 503 seguro comprobadas.
[Evidencia](evidence/2026-11-14-f020-security.md). DEC-032/DEC-033.
Sin despliegue, base real ni revisi?n independiente. F-012/F-015/F-019 conservan
sus bloqueos; la cuota/tr?fico y configuraci?n/recuperaci?n del hosting siguen
pendientes. No declarar seguridad productiva por esta validaci?n local.
Siguiente: alcance espec?fico para verificar esos controles del destino.

---

# Documentación · 2026-11-14T17:09:12-05:00

README raíz reorganizado con características, stack, arranque local, assets, paquete
y pruebas. README del harness reducido a índice. Base/candidato y 26 fixtures
comprobados; sin cambios de estado del producto.
[Evidencia](evidence/2026-11-14-readme.md). Decisión DEC-031.
Siguiente paso documental: mantener los comandos alineados con los scripts.
El punto de reanudación de F-019 y sus bloqueos se conserva debajo.

---

# F-019 ? Resultado parcial y aceptaci?n pendiente ? 2026-11-14T17:01:11-05:00

Rama fix/performance; usuario conserv? c?digo en c152293f1. Sin feature activa.
F-019 blocked: objetivo >=50 % mediana/p95 por flujo NO cumplido (Chromium
0/26, tanto uno como diez clientes); HTTP Reportes s? supera ambas reducciones.
Consultas reducidas: Mi tiempo 123?15; Reportes 426?20; Dashboard 737?231.
Regresi?n SQLite/MariaDB y nativa pasan; evidencia de los cuatro pares completa.
No declarar 50 % conseguido ni confundir reducci?n de SQL con clic-a-listo.
Perfilador/observador preparados y probados solo en sint?ticos; muestras reales
pendientes de actividad normal del usuario. No generar CRUD/carga en base real.
Siguiente: perfilar costes restantes del dashboard/DOM/PHP/cola y comparar
actividad normal Before/Current. F-012/F-015 conservan bloqueos. Sin despliegue.
[Evidencia](evidence/2026-11-14-f019-performance.md).

---

# F-019 ? Optimizaci?n autorizada ? 2026-11-14T14:06:14-05:00

Feature activa F-019. Plan aprobado: reducir >=50 % mediana/p95 por flujo.
Preparando medici?n sint?tica y correcci?n m?nima de migraciones repetidas.
Sin carga/CRUD de prueba en la base real, sin despliegue. F-012/F-015 conservan bloqueos.

---

# Seguimiento de acceso · 2026-11-14T13:31:02-05:00

Rama actual: feat/refactor. Corrección solicitada del login/alta MFA en F-015,
DEC-028: inputs iguales, asteriscos alineados con etiquetas, botón sin flecha,
contenedor ajustado al viewport y alta MFA en columnas adaptables. Solo tres
archivos de presentación del plugin, sin base ni configuración privada.
Sintaxis y seis ramas HTML con helpers nativos pasan; consistencia del harness
pasa. Chrome sigue fallando con timeoutMs: sin revisión visual ni medición de
scroll ejecutada. F-015 queda blocked, sin feature activa; otras sin cambios.
[Evidencia nueva](evidence/2026-11-14-f015-login-responsive.md).
Siguiente: comprobar login/MFA en navegador y completar matriz visual de F-015.
El paquete preview anterior no contiene esta corrección. Sin nuevo despliegue.

---

# Checkpoint

Actualizaci?n: 2026-11-14T12:48:52-05:00. Rama feat/012, cambios sin commit/push.
Estado can?nico: [feature-list.json](feature-list.json). Sin feature activa.
F-001..F-011 validated; F-012 blocked sin cambios. F-013/F-014/F-016/F-017/F-018
validated en el alcance sint?tico autorizado; F-015 blocked por revisi?n visual.

DEC-026 ampli? el encargo del harness a la implementaci?n del plan Projecta.
[DEC-027](feedback/2026-11-14-DEC-027-integracion-projecta.md) registra excepciones
m?nimas de n?cleo, dependencias, permisos y recuperaci?n. [Informe de integraci?n](evidence/2026-11-14-projecta-integracion.md)
contiene resultados, paquete exacto, comandos, fallos resueltos y l?mites.

Projecta 0.2.0/esquema 9: MFA TOTP obligatorio, recuperaci?n y l?mites at?micos;
identidad/icono/cabecera y estilos compartidos; proyecto visible en bolsas; recorte
controlado, SMTP por entorno, API individual y MCP PHP con OAuth/PKCE y 15 herramientas.
No se edit? vendor/ ni libs/ ni se a?adi? otro runtime/base. No conectar pruebas
con data/config.php: su MariaDB es real. Solo se a?adi? include p?blico y clave MFA
estable privada, sin arrancar/migrar esa base ni exponer secretos. Respaldar esa clave.

Validaci?n final: plugin 48 tests/274 aserciones tanto SQLite como MariaDB 11.8.9-log;
95 PHP y 17 Python con sintaxis v?lida; HTTP de MFA/API/31 vistas, SMTP TLS loopback,
MCP protocolo/negativos y carrera de 10 procesos pasan. Suite nativa anterior al
?ltimo caso del plugin: 1287 tests/181101 aserciones, 1 warning/47 skips, exit 0.
Benchmark final HTTP, 10 trabajadores/100 proyectos/10000 tareas: p95 m?ximo lectura
154.69 ms y escritura 618.35 ms, dentro de 800/1500 ms acordados. No mide hosting.

Paquete: .runtime/releases/projecta-0.2.0-preview-e4203f1668ff.zip.
SHA256 ac2b1e92d679b7a040a6c4d55ec0905e7106698dd1e79d413201453f08950731.
Restauraci?n del ZIP exacto con base sint?tica, adjuntos, factor/clave y API/MCP pasa.
Es preview de fuentes de trabajo, productionAuthorized=false; ZIP previos no entregar.
Harness final: 18 features/29 casos/13 prompts/10 escenarios pasan; 26 fixtures,
0 fallos. Servidores propios de pruebas 18100/13318 cerrados y sin listeners;
el servidor local del usuario no se detuvo.

Pendientes: F-015 requiere conexi?n de navegador funcional para revisi?n real por
vista/m?vil/foco/zoom (Chrome falla al crear/navegar pesta?as; no hay capturas).
F-012 requiere servidor, extensiones, reglas HTTP y recuperaci?n efectivos en
Hostinger; conocer versiones no resuelve el bloqueo. MCP todav?a no est? publicado
ni conectado a ChatGPT: validar callbacks y cliente reales por separado. SMTP no
contiene credenciales ni destinatario real y no se envi? correo externo.
No desplegar sin destino, autorizaci?n vigente y recuperaci?n verificada.

Historial conservado: DEC-022/F-012, DEC-024 arranque local 18001 con la configuraci?n
MariaDB elegida por Ronnie y DEC-025 revisi?n del harness. No reactivar F-012 por
las pruebas sint?ticas de esta entrega. F-001..F-012 y los 23 casos previos permanecen
id?nticos a HEAD; las nuevas evidencias complementan sin reescribir decisiones.
