# Rúbrica IA para Moodle

Rúbrica IA convierte el enunciado de una **Tarea** en un borrador que el docente puede editar. Al pulsar **Aplicar rúbrica a la tarea**, Moodle activa la rúbrica en **Calificación avanzada**. El profesor selecciona los niveles en el calificador habitual y la nota pasa al libro de calificaciones.

## Instalar y conectar la IA

1. Entra como administrador en **Administración del sitio → Extensiones → Instalar extensiones**. En algunas traducciones, Moodle llama «Plugins» a las extensiones.
2. Sube el ZIP completo, valida el paquete y completa la actualización. El componente se llama `local_rubricaia` y requiere **Moodle 4.5 o posterior** (probado en 4.5 y 5.3) y el método de calificación **Rúbrica** habilitado.
3. Abre **Administración del sitio → Extensiones → Extensiones locales → Rúbrica IA** y pulsa **Configurar proveedor de IA**. También puedes buscar «Proveedores de IA» en la administración.
4. Selecciona el proveedor instalado que utiliza tu centro. En Moodle 4.5 abre sus ajustes. En las versiones que permiten varias conexiones, añade o edita una instancia del proveedor. Por ejemplo, para OpenAI pega tu clave en **Clave de API**, selecciona un modelo de texto disponible para tu cuenta, guarda y habilita el proveedor y la acción **Generar texto**. Si el sitio ya tiene una conexión activa, puedes utilizarla directamente.
5. Abre una tarea con **Tipo de calificación → Puntuación**. En el menú de la actividad selecciona **Rúbrica IA**. En pantallas estrechas la opción puede aparecer en **Más**. Usa **Abrir ejemplo editable** para probar el editor inmediatamente o **Generar borrador con IA** para comprobar la conexión.

**Rúbrica IA es gratuito y el ZIP se distribuye sin credenciales.** Cada centro configura su propia conexión en el subsistema de IA de Moodle. El administrador gestiona las claves y el profesorado utiliza la conexión desde sus tareas.

- **Proveedor alojado.** El servidor de Moodle necesita salida HTTPS hacia el proveedor. El centro utiliza su propia cuenta y se aplica el plan que tenga contratado o activado, con las cuotas y los costes que correspondan.
- **Modelo gestionado por el centro.** Moodle puede conectarse a un servicio de IA accesible desde su servidor. Consulta la documentación de Ollama para tu versión de Moodle. [Moodle 5](https://docs.moodle.org/500/en/Ollama_API_provider) · [Moodle 4.5](https://docs.moodle.org/405/en/Ollama)
- **Prueba sin conexión de IA.** Abre el ejemplo editable de exposición oral en una tarea con puntuación y sin calificaciones. Puedes revisar, editar y aplicar la rúbrica completa a la tarea.

## Crear una rúbrica

1. **Preparar.** Revisa el enunciado precargado. En las indicaciones puedes escribir el curso, los objetivos o los criterios del currículo. Por ejemplo, «En 2.º de ESO, valora la dirección de las flechas de una cadena trófica y cómo justifican el flujo de energía».
2. Elige **2–8 criterios**, **2–5 niveles por criterio** y el idioma de la rúbrica. Se admiten español, inglés, catalán, euskera, gallego, francés y portugués. Pulsa **Generar borrador con IA**. La primera vez, Moodle presenta su política de uso de IA.
3. **Revisar.** Edita el nombre, los criterios y los descriptores. Cada criterio empieza en 0 y progresa con puntuaciones enteras. Puedes dar más peso a un criterio elevando su máximo. La pantalla muestra el total y el porcentaje que aporta cada criterio. Usa **Subir** y **Bajar** para ordenar los criterios. Abre **Vista previa de la rúbrica** para comparar los niveles o imprimir la matriz.
4. **Guardar borrador** conserva el trabajo aunque falten títulos, descriptores o puntuaciones. Puedes cerrar sesión y volver a Rúbrica IA en la misma tarea, incluso desde otro dispositivo, con tu cuenta. **Descartar borrador y volver** elimina tu copia guardada.
5. **Aplicar.** Pulsa **Aplicar rúbrica a la tarea**. Moodle abre la definición nativa lista para usar. Desde la tarea, abre el calificador y selecciona un nivel por criterio. Si la rúbrica suma 12 puntos y la tarea vale 10, obtener 6 puntos corresponde a un 5.

Hay dos plantillas en español e inglés según el idioma de la interfaz. La exposición oral general incluye tres criterios. **Un plástico en la vida cotidiana** incluye seis criterios y cuatro niveles para valorar estructura, propiedades, usos, muestras reales, presentación y comunicación oral. Ambas se pueden editar y aplicar sin conexión con un proveedor.

## Cambiar la estructura

En la revisión puedes añadir un criterio, quitar uno concreto o cambiar el número de niveles de todos los criterios. Cada cambio de estructura conserva el trabajo en la sesión y permite recuperar la versión anterior. Guarda el borrador antes de salir. La matriz impresa incluye la tarea, el total de la rúbrica y la escala de calificación.

**Editar matriz** permite cambiar directamente los descriptores y los puntos de cada nivel. En pantallas estrechas los niveles se muestran debajo del criterio. **Vista previa de la rúbrica** presenta el resultado para revisar e **Imprimir rúbrica** abre la vista de impresión.

## Permisos y datos

El docente necesita los permisos `local/rubricaia:create` y `moodle/grade:managegradingforms` en la tarea. El rol habitual de profesor con permiso de edición dispone de ambos. Las claves se administran con los permisos del sitio.

La petición contiene el enunciado que el profesor ve en pantalla, sus indicaciones, el idioma y la estructura. Las entregas, las listas de alumnos y las notas quedan fuera de la petición. Moodle gestiona sus registros de IA, que pueden incluir el texto enviado y la respuesta. Al guardar, Moodle conserva la rúbrica y si procede de una plantilla, en una copia privada para el docente y la tarea. La copia se elimina al aplicarla, descartarla o eliminar la tarea o la cuenta. Las ediciones temporales y la opción de deshacer dependen de la sesión. La definición aplicada y su autor quedan en el sistema de calificación avanzada.

## Si aparece un aviso

| Situación | Qué hacer |
| --- | --- |
| La generación de texto está deshabilitada | Comprueba que haya una conexión activa con «Generar texto» habilitado y que la actividad y el curso permitan usar IA cuando tu versión ofrezca esos controles. |
| El proveedor rechaza la conexión o indica un límite | Revisa la clave, el modelo y la cuota del servicio en los ajustes del proveedor. |
| La propuesta no cumple la estructura | Conservas el enunciado. Puedes simplificar las indicaciones o elegir menos criterios y volver a generar. |
| Dos niveles puntúan igual | Corrige los puntos en la revisión. Dentro de cada criterio deben subir de izquierda a derecha desde 0. |
| La tarea ya tiene una rúbrica | Abre **Calificación avanzada** para consultar o editar la definición existente. |
| La tarea utiliza una guía, ya contiene notas o utiliza una escala | El asistente protege la configuración actual. Puedes utilizar una tarea con puntuación y pendiente de calificar para crear una rúbrica nueva. |

## Pruebas de la versión 1.0.0

Se comprobó la instalación y la publicación de rúbricas nativas en dos sitios locales, **Moodle 4.5.16+** y **Moodle 5.3.1+**, con PHP 8.3.37. En ambos se generó una rúbrica en español mediante **Qwen2.5-1.5B-Instruct**, servido localmente con llama.cpp y conectado a través del proveedor compatible de Moodle. En ambos se calificó a un alumno de prueba y se comprobó el resultado en el libro de calificaciones.

En Moodle 4.5 también se comprobó desde el navegador el acceso del docente, la denegación al alumno, el ejemplo sin API, la edición y recuperación del borrador, la validación de puntos y la aplicación en una ventana de 390 píxeles. Una respuesta de proveedor simulada permitió reproducir errores de formato y comprobar que el enunciado se conserva. El instalador de ambas versiones identificó el componente dentro del ZIP.

Las pruebas se hicieron con cursos y usuarios de laboratorio. Quedan fuera de esta validación el proveedor comercial, el tema y los permisos personalizados del centro.

## Referencias de diseño

La revisión previa en GitHub se realizó el 26 de noviembre de 2026. Se tomaron ideas de diseño. El plugin se ejecuta directamente con Moodle y PHP.

- **Moodle**, con 7.649 estrellas en el momento de la consulta. Su controlador de rúbricas inspiró la integración directa y la conversión del total a la nota de la tarea. [Repositorio y código de rúbricas](https://github.com/moodle/moodle/tree/MOODLE_405_STABLE/grade/grading/form/rubric)
- **Instructor**, con 14.146 estrellas. Se adoptó el principio de validar la respuesta estructurada del modelo antes de utilizarla. [Repositorio de Instructor](https://github.com/567-labs/instructor)
- Como referencia específica de docencia, **Rubric Assistant** documenta el flujo de revisión por el profesor antes de aplicar una propuesta. [Repositorio de Rubric Assistant](https://github.com/EduardoKrausME/moodle-local_rubricassistant)

Licencia **GNU GPL v3 o posterior**. La distribución incluye el texto de la licencia en `COPYING.txt`.
