# Requerimientos · App de Comentarios

## Funcionales

REQ-01 Cuando una persona publica un comentario, el sistema deberá almacenarlo asociado a una publicación.

REQ-02 Cuando se abre una publicación, el sistema deberá mostrar sus comentarios escapados.

## No funcionales

REQ-NF-01 El sistema deberá ejecutar la suite de pruebas en cada pull request.

## Seguridad

REQ-SEC-01 Cuando el sistema reciba un identificador de publicación en una consulta, el sistema deberá usarlo solo como parámetro de una consulta preparada.
Verifica: Semgrep + test de inyección

REQ-SEC-02 Cuando se muestre el texto de un comentario, el sistema deberá escapar el contenido antes de renderizarlo.
Verifica: test con <script>

REQ-SEC-03 Si un cambio no supera pruebas o análisis, entonces el pipeline deberá impedir su integración a main.
Verifica: protección de rama en main
