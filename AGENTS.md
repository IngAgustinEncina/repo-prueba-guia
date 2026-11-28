# Convenciones del repositorio de prueba

- Usar PHP 8.2 o superior (8.3 en CI) y Composer.
- Ejecutar las pruebas con `vendor/bin/phpunit`.
- Todo cambio entra por pull request a `main`.
- No subir credenciales reales: usar valores de ejemplo obvios.
- Redactar los requisitos con notación EARS en `requirements.md`.
- Aplicar siempre REQ-SEC-01, REQ-SEC-02 y REQ-SEC-03: consultas preparadas, escape al renderizar y gate de pipeline antes de integrar a `main`.
