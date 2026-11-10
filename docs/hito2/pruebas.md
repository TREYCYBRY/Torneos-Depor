# Anexo B. Casos de prueba

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Registrar con campos vacíos | Entrar a "Crear Nuevo Torneo", dejar todo vacío y hacer clic en Guardar. | Muestra error de validación rojo bajo los campos obligatorios. | Aprobado |
| 2 | Registrar sin formato | Llenar el nombre, pero dejar el select de formato en "-- Selecciona un formato --" y Guardar. | Muestra error indicando que se debe seleccionar un formato. | Aprobado |
| 3 | Retención de datos tras error | Llenar nombre, ignorar formato y Guardar. | La página recarga con el error del formato, pero el nombre escrito se mantiene en el input. | Aprobado |
| 4 | Registro exitoso de torneo | Llenar nombre ("Copa UDH"), formato ("Grupos") y Guardar. | Redirige al listado mostrando la alerta verde de éxito y el nuevo torneo en la tabla. | Aprobado |
| 5 | Privacidad de datos | Iniciar sesión con un Organizador distinto al que creó el torneo anterior. | La tabla de torneos aparece vacía, confirmando que cada quien ve solo lo suyo. | Aprobado[cite: 9, 10, 13]