# Anexo A. Tabla de avance del módulo

| Funcionalidad del módulo | Estado | Commit o pull request | Observaciones |
| :--- | :--- | :--- | :--- |
| Listado de torneos reales desde BD | Completada | `feat: Logica de validacion y registro de torneos en DB con Eloquent` | Se usa Eloquent para filtrar solo los torneos del organizador autenticado. |
| Registro de nuevo torneo | Completada | `feat: Vistas dinamicas con manejo de errores de validacion y alertas` | Guarda en BD con estado "Borrador" por defecto. |
| Validaciones de formulario | Completada | `feat: Vistas dinamicas con manejo de errores de validacion y alertas` | Muestra alertas rojas bajo cada campo y retiene los datos previos con `old()`. |
| Seleccion de formato de competencia | En progreso | N/A | El campo se guarda en BD, pero la lógica de generación de llaves/fixture se hará en la siguiente clase