| Fecha | Actividad realizada | Tiempo | Dificultades y solución |
| :--- | :--- | :--- | :--- |
| 10/11/2026 | Creación de rama `feature/modulo-organizador` y migración/modelo Torneo. | 1 hora | Ninguna, el comando `make:model -m` agilizó el proceso. |
| 10/11/2026 | Implementación de OrganizadorController con Eloquent y validaciones. | 1.5 horas | Ajustar la sintaxis del request para que el `organizador_id` se asigne automáticamente usando `Auth::id()`. |
| 10/11/2026 | Refactorización de vistas Blade con `@error` y alertas de sesión. | 1 hora | Retener la opción seleccionada en el select; se solucionó usando un operador ternario con `old('formato')`. |
| 10/11/2026 | Redacción de documentación Markdown (Casos de prueba y Avance) y grabación de video. | 1 hora | Ninguna.[cite: 10, 13]