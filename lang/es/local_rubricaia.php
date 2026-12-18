<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Rúbrica IA.
 *
 * @package    local_rubricaia
 * @copyright  2026 Rúbrica IA contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['acceptpolicy'] = 'He leído y acepto la política de uso de IA de Moodle.';
$string['addcriterion'] = 'Añadir criterio';
$string['addlevel'] = 'Añadir un nivel a todos los criterios';
$string['alreadydefined'] = 'Esta tarea ya tiene una rúbrica. Puedes consultarla o editarla en Calificación avanzada.';
$string['alreadygraded'] = 'Esta tarea ya tiene calificaciones. Para crear otra rúbrica, utiliza una tarea sin calificar.';
$string['applied'] = 'Rúbrica activada. Ya puedes utilizarla para calificar esta tarea.';
$string['apply'] = 'Aplicar rúbrica a la tarea';
$string['applystep'] = 'Aplicar';
$string['back'] = 'Volver a la tarea';
$string['badcell'] = 'Criterio {$a->criterion}, nivel {$a->level}. {$a->reason}';
$string['busy'] = 'Otra persona está aplicando una rúbrica. Recarga la página para ver el resultado.';
$string['configureprovider'] = 'Configurar proveedor de IA';
$string['connection'] = 'Conexión de IA';
$string['criteria'] = 'Criterios';
$string['criterion'] = 'Criterio';
$string['descriptor'] = 'Descriptor';
$string['draftcurrent'] = 'Borrador guardado en tu cuenta para esta tarea.';
$string['draftsaved'] = 'Borrador guardado. Vuelve a esta tarea con tu cuenta para continuar.';
$string['duplicatelevels'] = 'Dos niveles del mismo criterio tienen el mismo descriptor. Cada nivel debe describir un desempeño distinto.';
$string['editmatrix'] = 'Editar matriz';
$string['editstructure'] = 'Cambiar la estructura';
$string['example1level0'] = 'Enumera ideas aisladas sin presentar el tema.';
$string['example1level1'] = 'Presenta el tema, pero cambia de idea sin explicar la relación.';
$string['example1level2'] = 'Formula una idea principal, ordena los argumentos y cierra con una conclusión relacionada.';
$string['example1level3'] = 'Anuncia su tesis, enlaza cada argumento con el anterior y cierra explicando cómo la evidencia sostiene la conclusión.';
$string['example2level0'] = 'Presenta afirmaciones sin aportar ejemplos ni fuentes.';
$string['example2level1'] = 'Menciona un ejemplo, pero deja sin explicar qué afirmación apoya.';
$string['example2level2'] = 'Relaciona cada afirmación principal con un ejemplo pertinente e identifica la fuente.';
$string['example2level3'] = 'Contrasta dos fuentes identificables y explica qué aporta cada una al argumento.';
$string['example3level0'] = 'Lee el material de apoyo sin explicar su mensaje al público.';
$string['example3level1'] = 'Explica una parte con palabras propias, aunque deja términos sin aclarar.';
$string['example3level2'] = 'Aclara los términos clave con ejemplos y utiliza pausas para separar las ideas.';
$string['example3level3'] = 'Adapta sus ejemplos al público, señala las transiciones y reformula una idea cuando recibe una pregunta.';
$string['examplebody'] = 'Elige una exposición oral general o una investigación sobre un plástico con muestras reales. Ambas se pueden editar sin conexión a la IA.';
$string['examplecard'] = 'Prueba con un ejemplo';
$string['examplecriterion1'] = 'Organización del discurso';
$string['examplecriterion2'] = 'Uso de evidencias';
$string['examplecriterion3'] = 'Comunicación con el público';
$string['examplesource'] = 'Ejemplo editable · Exposición oral';
$string['exampletitle'] = 'Exposición oral con evidencias';
$string['focus'] = 'Indicaciones para la IA';
$string['focusplaceholder'] = 'Por ejemplo, para 2.º de ESO, valora que cada afirmación esté respaldada por una fuente y que se distinga un dato de una opinión.';
$string['forgetdraft'] = 'Descartar mi borrador guardado';
$string['generate'] = 'Generar borrador con IA';
$string['gradehint'] = 'Moodle convierte el total a la escala de la tarea, con un máximo de {$a} puntos.';
$string['invalidbrief'] = 'Revisa el idioma y limita las indicaciones a 2.000 caracteres.';
$string['invalidcriterion'] = 'Cada criterio necesita un nombre de hasta 200 caracteres.';
$string['invaliddescriptor'] = 'Cada nivel necesita un descriptor de hasta 600 caracteres.';
$string['invalidjson'] = 'El proveedor devolvió una respuesta ilegible o incompleta. Prueba con menos criterios o niveles. Una nueva generación puede consumir cuota.';
$string['invalidorder'] = 'No se ha podido leer el orden de los criterios. Vuelve a abrir el borrador.';
$string['invalidscores'] = 'En cada criterio el primer nivel debe valer 0. Los siguientes deben tener puntos enteros crecientes, hasta 999.';
$string['invalidshape'] = 'La propuesta debe contener el número de criterios y niveles elegido, con nombres de criterio distintos. Revisa las indicaciones y vuelve a intentarlo.';
$string['invalidsize'] = 'Elige entre 2 y 8 criterios y entre 2 y 5 niveles.';
$string['invalidtask'] = 'Escribe un enunciado de entre 1 y 8.000 caracteres.';
$string['invalidtitle'] = 'Introduce un nombre de rúbrica de hasta 200 caracteres.';
$string['language'] = 'Idioma de la rúbrica';
$string['level'] = 'Nivel';
$string['levels'] = 'Niveles por criterio';
$string['lockeditem'] = 'El ítem de esta tarea está bloqueado en el libro de calificaciones. Puedes aplicar la rúbrica ahora. Para registrar notas, desbloquea el ítem en la configuración del libro de calificaciones.';
$string['manage'] = 'Abrir calificación avanzada';
$string['matrixpreview'] = 'Vista previa de la rúbrica';
$string['movedown'] = '↓ Bajar';
$string['moveup'] = '↑ Subir';
$string['needpoints'] = 'Selecciona «Puntuación» como tipo de calificación en los ajustes de la tarea para poder aplicar una rúbrica.';
$string['needpolicy'] = 'Acepta la política de uso de IA para generar el primer borrador.';
$string['norubric'] = 'El método «Rúbrica» está deshabilitado en este sitio. El administrador puede habilitarlo en los ajustes de calificación avanzada.';
$string['openexample'] = 'Abrir ejemplo editable';
$string['optional'] = 'Opcional';
$string['othermethod'] = 'Esta tarea utiliza otro método de calificación avanzada. Puedes revisarlo desde la tarea.';
$string['pendingchanges'] = 'Tienes cambios pendientes de guardar.';
$string['plastic1level0'] = 'Nombra el material sin representar su estructura.';
$string['plastic1level1'] = 'Dibuja una cadena, pero deja sin identificar la unidad que se repite.';
$string['plastic1level2'] = 'Representa la unidad repetitiva del polímero y muestra cómo se enlaza en la cadena.';
$string['plastic1level3'] = 'Utiliza el esquema para explicar cómo un rasgo de la estructura influye en el comportamiento del material.';
$string['plastic2level0'] = 'Enumera calificativos sin identificar una propiedad comprobable.';
$string['plastic2level1'] = 'Identifica una propiedad, pero no describe cómo se manifiesta.';
$string['plastic2level2'] = 'Describe dos propiedades y aporta una observación o un dato que ilustra cada una.';
$string['plastic2level3'] = 'Compara una de esas propiedades con la de otro material en condiciones similares y justifica la diferencia con los datos disponibles.';
$string['plastic3level0'] = 'Enumera objetos sin relacionarlos con el plástico estudiado.';
$string['plastic3level1'] = 'Identifica un uso concreto, pero no explica por qué se elige ese plástico.';
$string['plastic3level2'] = 'Explica dos usos y relaciona cada uno con una propiedad pertinente.';
$string['plastic3level3'] = 'Identifica además una limitación del material para uno de esos usos y propone una alternativa razonada.';
$string['plastic4level0'] = 'No presenta una muestra identificable ni una demostración de su uso.';
$string['plastic4level1'] = 'Muestra un objeto e indica para qué sirve, pero deja sin justificar su identificación.';
$string['plastic4level2'] = 'Presenta una muestra, explica en qué basa su identificación y señala una parte que aprovecha una propiedad del plástico.';
$string['plastic4level3'] = 'Utiliza la muestra para demostrar su función y diferencia lo que se observa de lo que confirma la etiqueta o la ficha técnica.';
$string['plastic5level0'] = 'El material proyectado impide localizar la información necesaria para seguir la exposición.';
$string['plastic5level1'] = 'Las diapositivas identifican el tema, pero faltan rótulos o referencias para interpretar las imágenes.';
$string['plastic5level2'] = 'Organiza estructura, propiedades, usos y muestras en una secuencia legible con figuras rotuladas y fuentes identificadas.';
$string['plastic5level3'] = 'Integra fotos de las muestras con esquemas o datos y guía al público hasta el detalle que respalda cada explicación.';
$string['plastic6level0'] = 'Lee fragmentos aislados sin explicar la relación entre las fases.';
$string['plastic6level1'] = 'Presenta las fases, aunque utiliza términos que deja sin explicar o pierde el hilo al cambiar de tema.';
$string['plastic6level2'] = 'Explica cada fase con sus palabras, aclara los términos técnicos y enlaza la muestra con la idea principal.';
$string['plastic6level3'] = 'Además de conectar las fases, recupera una observación de la muestra para cerrar con una conclusión razonada.';
$string['plasticcriterion1'] = 'Estructura del plástico';
$string['plasticcriterion2'] = 'Propiedades del material';
$string['plasticcriterion3'] = 'Usos y elección del material';
$string['plasticcriterion4'] = 'Muestras reales';
$string['plasticcriterion5'] = 'Presentación de apoyo';
$string['plasticcriterion6'] = 'Comunicación oral';
$string['plastictitle'] = 'Un plástico en la vida cotidiana';
$string['pluginname'] = 'Rúbrica IA';
$string['prepare'] = 'Preparar';
$string['preparelead'] = '¿Qué debe demostrar el alumnado? Parte del enunciado de la tarea y elige cómo quieres evaluarla.';
$string['preparetitle'] = 'Diseña tu rúbrica';
$string['printmatrix'] = 'Imprimir rúbrica';
$string['privacy:metadata:core_ai'] = 'Moodle gestiona el consentimiento, el envío del encargo e indicaciones al proveedor y el registro de uso de IA.';
$string['privacy:metadata:core_grading'] = 'La rúbrica aprobada y su autor se guardan en el sistema de calificación avanzada de Moodle.';
$string['privacy:metadata:draft'] = 'Una rúbrica en preparación guardada por su autor para una tarea.';
$string['privacy:metadata:draft:content'] = 'Título, criterios, descriptores, puntos y uso de una plantilla en el borrador.';
$string['privacy:metadata:draft:contextid'] = 'Contexto de la tarea a la que pertenece el borrador.';
$string['privacy:metadata:draft:timemodified'] = 'Momento en que el docente guardó el borrador por última vez.';
$string['privacy:metadata:draft:userid'] = 'Docente que guardó el borrador.';
$string['providerauth'] = 'El proveedor ha rechazado la conexión. Pide al administrador que revise la clave y el acceso al modelo.';
$string['providerfailed'] = 'El proveedor no pudo generar la rúbrica. Puedes volver a intentarlo o pedir al administrador que revise la conexión.';
$string['providerquota'] = 'El proveedor ha alcanzado un límite de uso. Revisa la cuota del servicio antes de reintentar.';
$string['readpolicy'] = 'Leer la política de uso de IA';
$string['removecriterion'] = 'Quitar criterio';
$string['removelevel'] = 'Quitar el último nivel de todos los criterios';
$string['restart'] = 'Descartar borrador y volver';
$string['restartconfirm'] = '¿Descartar este borrador y su copia guardada?';
$string['restoreconfirm'] = 'Se recuperará el borrador anterior al cambio de estructura. ¿Descartar las ediciones posteriores?';
$string['restorestructure'] = 'Restaurar el borrador anterior al cambio de estructura';
$string['review'] = 'Revisar';
$string['reviewlead'] = 'Lee los niveles de izquierda a derecha. Ajusta el lenguaje y los puntos antes de activar la rúbrica en la tarea.';
$string['reviewtitle'] = 'Revisa tu rúbrica';
$string['rubricaia:create'] = 'Crear rúbricas con IA';
$string['savedraft'] = 'Guardar borrador';
$string['score'] = 'Puntos';
$string['scorehint'] = 'Empieza cada criterio en 0. Puedes darle más peso aumentando la puntuación de sus niveles.';
$string['sending'] = 'Se envían el enunciado y tus indicaciones. Evita incluir datos personales.';
$string['sessioncurrent'] = 'Guarda el borrador para continuar en otra sesión, aunque queden campos por rellenar.';
$string['setupguide'] = 'Abre los proveedores de IA de Moodle, elige el servicio del centro, introduce su clave de API y habilita «Generar texto». Si ya tienes un proveedor activo que genera texto, las tareas utilizarán esa conexión.';
$string['staledraft'] = 'El borrador ha cambiado o ha caducado. Recarga la página para abrir la versión disponible.';
$string['steplabel'] = 'Pasos para crear la rúbrica';
$string['structure'] = 'Estructura';
$string['task'] = 'Enunciado de la tarea';
$string['taskhint'] = 'Este es el texto que recibirá el proveedor. Puedes editarlo antes de generar la rúbrica.';
$string['templatechoice'] = 'Plantilla de rúbrica';
$string['title'] = 'Nombre de la rúbrica';
$string['totallabel'] = 'Máximo de la rúbrica';
$string['unavailable'] = 'La generación de texto no está disponible para esta tarea. El administrador puede revisar el proveedor y los ajustes de IA del curso y de la actividad.';
$string['unexpected'] = 'No se pudo completar la operación. Revisa los campos y los permisos de la actividad.';
$string['weight'] = 'Peso en la nota';
$string['working'] = 'Generando el borrador…';
