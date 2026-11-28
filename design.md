# Diseño · App de Comentarios

## Arquitectura

- `src/Comments.php` encapsula el acceso a comentarios con PDO.
- `api/comments.php` expone la búsqueda por `postId` en la rama de práctica.
- Las pruebas viven en `tests/` y se ejecutan con PHPUnit.
- Los workflows de CI y seguridad se crean durante el laboratorio de la Semana 11.

## Decisiones

- Las consultas usan parámetros preparados para evitar inyección SQL.
- El texto de los comentarios se escapa con `htmlspecialchars` antes de renderizarse.
- `AGENTS.md` registra las reglas permanentes para el agente.
- `requirements.md` es la fuente de los identificadores citados en los tests.
