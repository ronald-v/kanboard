# DEC-035 · Ensayo de entrega en Hostinger

Fecha: 2026-11-26T05:15:14-05:00. Feature: F-012.

Evidencia: Ronnie identificó `projecta.rvsoftware.site` como staging, eligió
otro dominio para producción y pidió implementar el plan de validación. El
dominio de staging respondió por HTTPS y anunció PHP 8.5.13 a través de hcdn.

Decisión: autorizar la preparación y prueba del ZIP, la validación del hosting,
la instalación en staging tras identificar y respaldar su contenido y el ensayo
de restauración con datos sintéticos. Usar los umbrales de F-013 para evaluar la
salida y conservar F-019 pendiente de su objetivo de mejora por flujo.

Impacto: amplía DEC-022 para staging y permite excluir el archivo incidental
`clear` del paquete. El dominio de producción queda por identificar. Producción
requiere confirmar el destino, aprobar el ensayo y disponer de recuperación verificada.

Siguiente: completar el acceso al conector, renovar la evidencia local y verificar
el ZIP exacto en staging con una base separada.
