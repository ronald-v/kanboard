# F-012 · Entrega validada en staging

Fecha: 2026-11-26T06:33:11-05:00. Alcance: [DEC-036](../feedback/2026-11-26-DEC-036-regresion-entrega-staging.md).

## Concurrencia y artefacto

- MariaDB actualiza las estadísticas por su clave única. El cálculo serializa
  por proyecto, elimina únicamente filas obsoletas y reintenta transacciones
  propias que sufren interbloqueo. Si se agotan, el trabajo posterior conserva
  el resultado del alta ya persistida y registra el recálculo pendiente.
- Benchmark HTTP aislado con 10 procesos, 100 proyectos, 10.000 tareas y 200
  muestras por operación: 7/7 flujos dentro del presupuesto, cero interbloqueos.
  p95 máximo de lectura 274,15 ms, de escritura 682,52 ms y `createTask`
  170,48 ms. Son mediciones locales, no un resultado de carga de Hostinger.
- Pruebas de modelos de estadísticas 6/58 en ambos motores. Regresiones F-020:
  SQLite 152/561, MariaDB 64/349, 80 comprobaciones HTTP, Chromium, 30 reglas
  Apache y 16 pruebas del gate. Auditorías Composer, ZIP extraído y cuatro
  respuestas seguras de error de conexión también pasaron.
- `.runtime/releases/projecta-0.2.0-preview-c7828f6461b2.zip`, SHA-256
  `89309f9242ef14468bd0578d5d7dcb90f00a87080f6518301d1bd70b94a6b595`.
  Manifiesto de trabajo basado en `d886cb18000578cbffc1cecfff8a8f7dbbe854de`.

## Despliegue y recuperación

- Respaldo privado `release-20261126T111929Z-cmBQMu`: base MariaDB, archivos,
  configuración y directorio privado. Verificados ambos SHA-256 y las entradas
  esperadas del archivo. El volcado usó la configuración efectiva y el cliente
  nativo por el destino comprobado. Los primeros ensayos con fichero de opciones
  devolvieron 1045. El respaldo de datos existente quedó en el servidor.
- El ZIP exacto se subió por SSH y se verificó su hash en Hostinger. Con
  PHP 8.5.13 y MariaDB 11.8.9, un ensayo privado restauró la base sintética,
  tarea, horas, adjunto, clave MFA y clave RSA. Coincidió el estado antes y
  después del ensayo. PHP CGI comprobó login, MFA de recuperación y API en el
  ZIP nuevo y también en el ZIP de reversión sobre el esquema sintético.
- En `projecta.rvsoftware.site` se aplicaron por SSH los cuatro archivos de
  código distintos y el manifiesto, conservando los originales en privado.
  Los 3.846 hashes finales coinciden con el ZIP. Se conservó la configuración
  activa y la entrega no introdujo cambios de esquema.
- HTTPS público devolvió 200 en login y ambos metadatos OAuth, y 403 en la
  configuración y el ZIP anterior alojado. Cuota del usuario de base activo:
  500 conexiones por hora y 75 simultáneas. El ensayo de carga se mantuvo local.

Verificación por el mismo ejecutor. El dominio de producción sigue por definir
y requiere autorización vigente. F-015 y el objetivo del 50 % de F-019
conservan su estado.
