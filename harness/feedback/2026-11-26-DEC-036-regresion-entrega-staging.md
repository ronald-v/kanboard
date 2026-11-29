# DEC-036 · Corregir concurrencia y continuar el ensayo de staging

Fecha: 2026-11-26T06:20:35-05:00. Feature: F-012.

Evidencia: el benchmark de salida produjo interbloqueos al actualizar las
estadísticas asociadas a `createTask`. Ronnie habilitó SSH y pidió continuar las
pruebas y el despliegue del ZIP en `projecta.rvsoftware.site`.

Decisión: dentro de F-012, corregir el recálculo concurrente para MariaDB,
verificar la persistencia y los tiempos con datos sintéticos y generar el ZIP
con el gate vigente. Ensayar el ZIP y la recuperación en una base separada,
conservar un respaldo privado antes de actualizar la instalación de staging.

Impacto: edición reversible de los modelos y el trabajo de estadísticas.
Producción conserva su destino por definir. La meta de F-019 sigue pendiente.

Siguiente: observar el benchmark, verificar el ZIP exacto en Hostinger y
documentar el respaldo, la prueba de recuperación y el resultado efectivo.
