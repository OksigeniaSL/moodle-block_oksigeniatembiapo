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
 * Spanish strings of block_oksigeniatembiapo.
 *
 * @package    block_oksigeniatembiapo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['alerts'] = 'Por resolver';
$string['badge'] = '{$a->count} por resolver; lo primero: {$a->first}';
$string['count'] = '{$a} por resolver';
$string['doors'] = 'Tus servicios';
$string['group_attend'] = 'Por atender';
$string['group_review'] = 'Para revisar';
$string['group_unknown'] = 'Sin noticias';
$string['group_urgent'] = 'Urgente';
$string['hidemycourses'] = 'Ocultar «Mis cursos» a quien no tiene cursos';
$string['hidemycourses_desc'] = 'Quien lleva un servicio sin dar clase (el comedor, la secretaría, la biblioteca) encontraría ahí una página vacía. Vuelve en cuanto tenga un curso.';
$string['level_attend'] = 'Por atender';
$string['level_review'] = 'Para revisar';
$string['level_unknown'] = 'Sin saber';
$string['level_urgent'] = 'Urgente';
$string['new'] = 'Nuevo';
$string['oksigeniatembiapo:addinstance'] = 'Añadir el bloque «Tu trabajo»';
$string['oksigeniatembiapo:myaddinstance'] = 'Añadir el bloque «Tu trabajo» al área personal';
$string['open'] = 'Entrar';
$string['pluginname'] = 'Tu trabajo (Oksigenia Tembiapo)';
$string['privacy:metadata:preference:door'] = 'El nombre y la dirección de los servicios que lleva la persona, y cuándo contestó cada uno por última vez, para que sigan en su sitio en «Tu trabajo» si un servicio falla.';
$string['resolve'] = 'Resolver';
$string['services'] = 'Los servicios';
$string['services_desc'] = 'Los servicios que se suman a «Tu trabajo», en el orden en que salen sus puertas. La lista se rellena sola con lo que hay instalado: uno que llegue después va al final. Un servicio oculto sigue instalado, pero no salen ni su puerta ni sus avisos.';
$string['services_hide'] = 'Ocultar';
$string['services_name'] = 'Servicio';
$string['services_none'] = 'Todavía no se suma a «Tu trabajo» ningún servicio de este sitio.';
$string['services_place'] = 'Puesto de {$a}';
$string['services_position'] = 'Puesto';
$string['silent_alert'] = '{$a}. Puede haber algo por resolver: entra a comprobarlo.';
$string['silent_count'] = 'no se sabe si hay algo por resolver';
$string['silent_day'] = 'No contesta desde el {$a->day} a las {$a->time}';
$string['silent_today'] = 'No contesta desde las {$a}';
$string['title'] = 'Tu trabajo';

// «Sugerencias» and «No entiendo algo», the piece of the common kit (kit/proponer of hq).
$string['messageprovider:proposal'] = 'Sugerencias que llegan: lo que no funciona, al momento, y las ideas del día';
$string['messageprovider:proposalanswer'] = 'Cómo acabaron tus sugerencias';
$string['notes:adopt'] = 'Y que sea la ayuda de este sitio';
$string['notes:and'] = '{$a->first} y {$a->last}';
$string['notes:answer'] = 'Responder';
$string['notes:asked:many'] = 'Lo preguntan {$a}';
$string['notes:asked:one'] = 'Lo pregunta 1';
$string['notes:doubt:card'] = 'Una duda en {$a}';
$string['notes:doubt:subject'] = 'Duda sobre «{$a->label}» en {$a->tool}';
$string['notes:doubts'] = 'Dudas por responder';
$string['notes:itshelp'] = 'Su ayuda:';
$string['notes:line:answer'] = 'Preguntó {$a->who}. Respondió {$a->by}';
$string['notes:line:answernone'] = 'Respondió {$a}';
$string['notes:line:answers'] = 'Preguntaron {$a->who}. Respondió {$a->by}';
$string['notes:line:answeryou'] = 'Lo preguntaste tú. Respondió {$a}';
$string['notes:line:centre'] = 'Nota del centro, de {$a}';
$string['notes:line:centrenone'] = 'Nota del centro';
$string['notes:line:public'] = 'Respuesta del centro, de {$a}';
$string['notes:lost'] = 'Notas sin sitio';
$string['notes:lost:line'] = 'Ya no está en su pantalla. Sus notas no se pierden.';
$string['notes:lost:why'] = 'la pantalla ha cambiado';
$string['notes:missed'] = 'No le aclaró a {$a}.';
$string['notes:move'] = 'Ponerlas en otro sitio';
$string['notes:move:one'] = 'Ponerla en otro sitio';
$string['notes:nohelp'] = 'Este sitio no tiene ayuda: tu respuesta puede serlo.';
$string['notes:public'] = 'Que se quede en este sitio para todos';
$string['notes:reach'] = 'A quién le llega';
$string['notes:reach:help'] = 'Y que salga como su ayuda';
$string['notes:reach:only'] = 'Solo a {$a}';
$string['notes:reach:pinned'] = 'También pegada en «{$a}», para todos';
$string['notes:remove'] = 'Quitarlas';
$string['notes:remove:one'] = 'Quitarla';
$string['notes:sealed:help'] = 'Respondida. A {$a->who} le llega aquí y por correo; queda pegada en «{$a->label}» y es su ayuda.';
$string['notes:sealed:only'] = 'Respondida. A {$a->who} le llega aquí y por correo.';
$string['notes:sealed:pinned'] = 'Respondida. A {$a->who} le llega aquí y por correo; queda pegada en «{$a->label}».';
$string['notes:sealed:told'] = 'Ya le ha llegado.';
$string['notes:seeit'] = 'Verlo en su sitio';
$string['notes:tell:asked'] = 'Lo que preguntaste';
$string['notes:tell:line'] = '{$a->by} ha respondido tu duda sobre «{$a->label}»:';
$string['notes:tell:reason'] = 'Te llega porque preguntaste una duda desde «No entiendo algo».';
$string['notes:tell:see'] = 'Verla en su sitio';
$string['notes:tell:signoff'] = 'Un saludo,';
$string['notes:tell:subject'] = 'Respuesta a tu duda sobre «{$a}»';
$string['notes:tooksigenia'] = 'Pasar a Oksigenia';
$string['notes:undo'] = 'Deshacer';
$string['notes:you'] = 'tú';
$string['notes:youranswer'] = 'Tu respuesta';
$string['oksigeniatembiapo:proposals'] = 'Leer y cerrar las propuestas de mejora';
$string['oksigeniatembiapo:propose'] = 'Proponer una mejora de una herramienta';
$string['privacy:metadata:help'] = 'La ayuda de una pieza hecha con una respuesta.';
$string['privacy:metadata:help:body'] = 'La ayuda.';
$string['privacy:metadata:help:userid'] = 'Quien la hizo ayuda.';
$string['privacy:metadata:note'] = 'Las notas pegadas en una pieza de una pantalla: del centro, o la respuesta a unas dudas.';
$string['privacy:metadata:note:body'] = 'Lo que dice la nota.';
$string['privacy:metadata:note:questions'] = 'Las dudas que responde, con quién las preguntó.';
$string['privacy:metadata:note:userid'] = 'Quien pegó la nota o respondió.';
$string['privacy:metadata:proposal'] = 'Las propuestas de mejora de las herramientas del sitio, con una captura de la pantalla';
$string['privacy:metadata:proposal:anchors'] = 'Lo que rodeó cada marca en la página: su nombre, sus palabras y su lugar.';
$string['privacy:metadata:proposal:body'] = 'Lo que la persona cambiaría';
$string['privacy:metadata:proposal:browser'] = 'El navegador, el sistema, el tamaño de la ventana y si iba en claro u oscuro.';
$string['privacy:metadata:proposal:doneby'] = 'Quién la cerró';
$string['privacy:metadata:proposal:pageurl'] = 'La dirección de la página desde la que se propuso';
$string['privacy:metadata:proposal:timecreated'] = 'Cuándo se propuso';
$string['privacy:metadata:proposal:userid'] = 'Quién la propuso';
$string['privacy:metadata:proposalreceiver'] = 'Lo que se pasa a Oksigenia cuando una sugerencia es de la herramienta y no del sitio, sin el nombre ni el correo de la persona.';
$string['privacy:metadata:proposalreceiver:body'] = 'Lo que escribió.';
$string['privacy:metadata:proposalreceiver:browser'] = 'El navegador, en palabras.';
$string['privacy:metadata:proposalreceiver:image'] = 'La captura de la pantalla, con sus marcas.';
$string['privacy:metadata:proposalreceiver:pageurl'] = 'La dirección de la página.';
$string['proposal:button'] = 'Sugerencias';
$string['proposal:card'] = 'Propuesta de mejora en {$a}';
$string['proposal:cardissue'] = 'Algo no funciona en {$a}';
$string['proposal:digest:many'] = '{$a} ideas nuevas en Sugerencias';
$string['proposal:digest:one'] = 'Una idea nueva en Sugerencias';
$string['proposal:from'] = 'De {$a}';
$string['proposal:issue:subject'] = 'No funciona en {$a->tool}: {$a->line}';
$string['proposal:js:again'] = 'Marcar otra vez';
$string['proposal:js:alsogoes'] = 'Se envía también:';
$string['proposal:js:back'] = 'Volver';
$string['proposal:js:backtopage'] = 'Volver a la página';
$string['proposal:js:browserin'] = '{browser} en {system}';
$string['proposal:js:captured'] = 'Captura de esta pantalla';
$string['proposal:js:clear'] = 'Borrar';
$string['proposal:js:close'] = 'Cerrar';
$string['proposal:js:dark'] = 'oscuro';
$string['proposal:js:doneidea'] = 'Enviada, con tu captura';
$string['proposal:js:doneissue'] = 'Avisado, con tu captura y los datos de la página';
$string['proposal:js:doubtsent'] = 'Enviada';
$string['proposal:js:doubtsenttext'] = 'Te llegará la respuesta aquí, en este mismo sitio, y a tu correo.';
$string['proposal:js:dunno'] = 'No entiendo algo';
$string['proposal:js:dunnodesc'] = 'Rodéalo en la pantalla y mira su ayuda; si no te aclara, pregunta.';
$string['proposal:js:escexit'] = 'Esc para salir.';
$string['proposal:js:exit'] = 'Salir';
$string['proposal:js:failed'] = 'No se ha podido enviar. Prueba otra vez dentro de un rato.';
$string['proposal:js:goes'] = 'Las ideas y los fallos van con tu nombre y una captura; las dudas, sin captura.';
$string['proposal:js:goesdoubt'] = 'Va el nombre de esta pantalla, «{label}», tu pregunta y la versión; ninguna captura.';
$string['proposal:js:gone'] = 'Esa nota ya no está en esta pantalla';
$string['proposal:js:helpno'] = 'No me aclara, pregunto';
$string['proposal:js:helpok'] = 'Me vale';
$string['proposal:js:hidenotes'] = 'Ocultar notas ({n})';
$string['proposal:js:idea'] = 'Tengo una idea';
$string['proposal:js:ideadesc'] = 'Algo que cambiarías o que echas de menos. Lo lee quien coordina las mejoras y te contesta.';
$string['proposal:js:ideashort'] = 'Idea';
$string['proposal:js:intro'] = '¿Qué nos quieres contar de esta pantalla?';
$string['proposal:js:issue'] = 'Algo no funciona';
$string['proposal:js:issuedesc'] = 'Un error, algo que no carga o que no hace lo que debe. Se avisa ahora mismo a quien coordina las mejoras.';
$string['proposal:js:issueshort'] = 'No funciona';
$string['proposal:js:light'] = 'claro';
$string['proposal:js:markidea'] = 'Marca con el ratón lo que cambiarías';
$string['proposal:js:markideatouch'] = 'Marca con el dedo lo que cambiarías';
$string['proposal:js:markissue'] = 'Marca con el ratón dónde está el fallo';
$string['proposal:js:markissuetouch'] = 'Marca con el dedo dónde está el fallo';
$string['proposal:js:marks0'] = 'La captura, sin marcas';
$string['proposal:js:marks1'] = 'La captura, con 1 marca';
$string['proposal:js:marksn'] = 'La captura, con {n} marcas';
$string['proposal:js:needtext'] = 'Escribe qué cambiarías o qué ha pasado.';
$string['proposal:js:next'] = 'Seguir';
$string['proposal:js:nextidea'] = 'Te contestan aquí y por correo';
$string['proposal:js:nextideahint'] = 'Si se hace, con la versión en que llega; si no, con el porqué.';
$string['proposal:js:nextissue'] = 'Cuando esté arreglado, te llega un aviso aquí y un correo';
$string['proposal:js:nextissuehint'] = 'Con la versión que lo arregla.';
$string['proposal:js:nohelp'] = 'Esto todavía no tiene ayuda.';
$string['proposal:js:nopicture'] = 'No se ha podido hacer la captura de esta pantalla. Puedes enviarlo igual.';
$string['proposal:js:notehere'] = 'Nota sobre {label}';
$string['proposal:js:notwhat'] = 'No sé qué has rodeado';
$string['proposal:js:notwhattext'] = 'Rodéalo un poco más de cerca, que quede dentro del círculo.';
$string['proposal:js:pin'] = 'Pegarla aquí';
$string['proposal:js:pinhere'] = 'Dejar una nota aquí';
$string['proposal:js:pinheredesc'] = 'Rodea un sitio de la pantalla y pega una nota del centro para todos.';
$string['proposal:js:pinlead'] = 'Deja una nota del centro en este sitio. La verá todo el que pase por aquí.';
$string['proposal:js:pinplaceholder'] = 'Aquí, en nuestro centro…';
$string['proposal:js:removenote'] = 'Quitar';
$string['proposal:js:rounded'] = 'Has rodeado {label}';
$string['proposal:js:roundhint'] = 'Rodea con el dedo o con el ratón lo que no entiendas.';
$string['proposal:js:roundmove'] = 'Rodea el sitio nuevo de las notas de «{label}».';
$string['proposal:js:roundpin'] = 'Rodea el sitio donde va la nota.';
$string['proposal:js:seeguide'] = 'Ver la guía';
$string['proposal:js:seesteps'] = 'Ver cómo se hace';
$string['proposal:js:senddoubt'] = 'Enviar la duda';
$string['proposal:js:sendidea'] = 'Enviar la idea';
$string['proposal:js:sending'] = 'Enviando…';
$string['proposal:js:sendissue'] = 'Enviar el aviso';
$string['proposal:js:sentwithidea'] = 'Enviada con tu idea';
$string['proposal:js:sentwithissue'] = 'Enviada con tu aviso';
$string['proposal:js:shownotes'] = 'Ver notas ({n})';
$string['proposal:js:sideidea'] = 'Lo que marques se envía con tu idea';
$string['proposal:js:sideissue'] = 'Lo que marques se envía con tu aviso';
$string['proposal:js:taking'] = 'Preparando la captura de la pantalla…';
$string['proposal:js:thanksidea'] = 'Gracias';
$string['proposal:js:thanksideatext'] = 'Tu idea ya está con quien coordina las mejoras.';
$string['proposal:js:thanksissue'] = 'Gracias por avisar';
$string['proposal:js:thanksissuetext'] = 'Ya lo sabe quien coordina las mejoras: le ha llegado ahora mismo.';
$string['proposal:js:title'] = 'Sugerencias';
$string['proposal:js:today'] = 'Hoy, a las {time}';
$string['proposal:js:toomany'] = 'Has enviado muchas en poco tiempo. Prueba otra vez más tarde.';
$string['proposal:js:whatdunno'] = '¿Qué no entiendes?';
$string['proposal:js:whatidea'] = '¿Qué cambiarías?';
$string['proposal:js:whatissue'] = '¿Qué ha pasado?';
$string['proposal:js:whoidea'] = 'La lee quien coordina las mejoras.';
$string['proposal:js:whoissue'] = 'Le llega ahora mismo a quien coordina las mejoras.';
$string['proposal:open'] = 'Ver las sugerencias';
$string['proposal:platform'] = 'La plataforma';
$string['proposal:prompt'] = 'Una persona propone una mejora de una herramienta de la plataforma, desde la pantalla «{$a->screen}» de {$a->tool}. Esto es lo que escribió:

{$a->body}

Responde solo con dos líneas, sin nada más:
Resumen: la propuesta en una línea, de menos de 120 caracteres, en el idioma del sitio.
Herramienta: el nombre corto de la herramienta de la que trata, de esta lista:
{$a->tools}';
$string['proposal:tell:another'] = 'Si se te ocurre otra cosa, «Sugerencias» está arriba en cada pantalla.';
$string['proposal:tell:dateformat'] = '%e de %B';
$string['proposal:tell:hello'] = 'Hola, {$a}:';
$string['proposal:tell:idea:done'] = 'Tu idea ya está hecha';
$string['proposal:tell:idea:done:release'] = 'Tu idea ya está hecha, en la versión {$a}';
$string['proposal:tell:idea:heading'] = 'Hecho';
$string['proposal:tell:idea:heading:release'] = 'Hecho, en la versión {$a}';
$string['proposal:tell:idea:line'] = 'Lo que propusiste ya está hecho. Ya lo tienes en «{$a}».';
$string['proposal:tell:idea:no'] = 'Tu idea, esta vez no';
$string['proposal:tell:idea:noline'] = 'Hemos leído tu idea con calma y esta vez no la vamos a hacer. Te contamos por qué:';
$string['proposal:tell:idea:proposed'] = 'Lo que propusiste el {$a}';
$string['proposal:tell:issue:done'] = 'Lo que avisaste ya está arreglado';
$string['proposal:tell:issue:done:release'] = 'Lo que avisaste ya está arreglado, en la versión {$a}';
$string['proposal:tell:issue:heading'] = 'Arreglado';
$string['proposal:tell:issue:heading:release'] = 'Arreglado, en la versión {$a}';
$string['proposal:tell:issue:line'] = 'Lo que avisaste ya está arreglado. Ya lo tienes en «{$a}».';
$string['proposal:tell:issue:no'] = 'Lo que avisaste, esta vez no';
$string['proposal:tell:issue:noline'] = 'Hemos mirado con calma lo que avisaste y esta vez no lo vamos a cambiar. Te contamos por qué:';
$string['proposal:tell:issue:proposed'] = 'Lo que avisaste el {$a}';
$string['proposal:tell:makers'] = 'Quienes hacen {$a}';
$string['proposal:tell:no:heading'] = 'Esta vez no';
$string['proposal:tell:no:noreason'] = 'Quien coordina las mejoras no ha dejado el porqué.';
$string['proposal:tell:picture'] = 'Tu captura';
$string['proposal:tell:picture:marked'] = 'Tu captura, con lo que marcaste';
$string['proposal:tell:reason'] = 'Te llega porque enviaste esta sugerencia desde la plataforma.';
$string['proposal:tell:role'] = 'Coordina las mejoras';
$string['proposal:tell:see'] = 'Abrir la página';
$string['proposal:tell:signoff:idea'] = 'Gracias por proponerlo,';
$string['proposal:tell:signoff:issue'] = 'Gracias por avisar,';
$string['proposal:tell:team'] = 'El equipo de {$a}';
$string['proposal:toomany'] = 'Has enviado muchas en poco tiempo. Prueba otra vez más tarde.';
$string['proposals:bigger'] = 'Ver la captura en grande';
$string['proposals:done:idea'] = 'Hecho, en la versión';
$string['proposals:done:issue'] = 'Arreglado, en la versión';
$string['proposals:forward'] = 'Pasar a Oksigenia';
$string['proposals:ideas'] = 'Ideas';
$string['proposals:issues'] = 'No funciona';
$string['proposals:late'] = 'Ya le ha llegado: no se puede deshacer.';
$string['proposals:lead'] = 'Lo que proponen, lo que no les funciona y lo que no entienden las personas del sitio. Las ideas y los fallos, con su captura; las dudas, sin ella. Primero, lo que no funciona.';
$string['proposals:marked'] = 'Marcó {$a}';
$string['proposals:meta'] = '{$a->who}, {$a->when}, en {$a->where}.';
$string['proposals:no'] = 'Esto no, por esto…';
$string['proposals:none:away'] = 'Nada en Oksigenia.';
$string['proposals:none:done'] = 'Todavía no se ha cerrado ninguna.';
$string['proposals:none:doubts'] = 'Ninguna duda por responder.';
$string['proposals:none:new'] = 'Nada por atender.';
$string['proposals:nopicture'] = 'Sin captura';
$string['proposals:open'] = 'Abrir la página';
$string['proposals:remote:failed'] = 'No se pudo pasar a Oksigenia en un día. Pásala otra vez o ciérrala aquí.';
$string['proposals:remote:lost'] = 'Oksigenia ya no la tiene. Ciérrala aquí o pásala otra vez.';
$string['proposals:remote:refused'] = 'Oksigenia no la ha aceptado. Ciérrala aquí o pásala otra vez.';
$string['proposals:save'] = 'Guardar';
$string['proposals:seal:idea'] = 'Hecho.';
$string['proposals:seal:idea:release'] = 'Hecho, en la versión {$a}.';
$string['proposals:seal:issue'] = 'Arreglado.';
$string['proposals:seal:issue:release'] = 'Arreglado, en la versión {$a}.';
$string['proposals:seal:no'] = 'Esta vez no: {$a}';
$string['proposals:seal:telling'] = 'A {$a} le llegan el aviso y el correo dentro de un momento.';
$string['proposals:seal:told'] = 'A {$a} ya le ha llegado.';
$string['proposals:sealoks'] = 'En Oksigenia desde el {$a}.';
$string['proposals:sealoks:tail'] = 'Cuando contesten, a {$a} le llega la respuesta sola.';
$string['proposals:tab:away'] = 'En Oksigenia';
$string['proposals:tab:done'] = 'Cerradas';
$string['proposals:tab:doubts'] = 'Dudas';
$string['proposals:tab:new'] = 'Por atender';
$string['proposals:title'] = 'Sugerencias';
$string['proposals:undo'] = 'Deshacer';
$string['proposals:version'] = 'La versión en que está hecho';
$string['proposals:when:day'] = 'el {$a->day} a las {$a->hour}';
$string['proposals:when:today'] = 'hoy a las {$a}';
$string['proposals:when:yesterday'] = 'ayer a las {$a}';
$string['proposals:why'] = 'Por qué no, en una línea';
$string['proposals:whyhint'] = 'Se guarda al pulsar Intro, y a {$a} le llega con lo que propuso.';
$string['task:proposalround'] = 'Sugerencias: lo que va a Oksigenia y el resumen de las ideas del día';
$string['privacy:metadata:proposal:note'] = 'Lo que se contestó al cerrarla.';
$string['privacy:metadata:proposal:remoteby'] = 'Quién la pasó a Oksigenia.';

// The help of each part of the panel with a common name, for «No entiendo algo».
$string['help:work.door'] = 'Una herramienta que llevas: cómo está hoy y cuántas cosas tiene por resolver, en el color de la más apremiante: rojo si es urgente, azul si alguien espera algo de ti y verde si es para revisar con calma. Púlsala para entrar, o usa sus atajos.';
$string['help:work.services'] = 'Una puerta por cada herramienta que llevas en el centro (el comedor, la biblioteca, las pantallas…), con cómo está de un vistazo. Solo salen las que llevas tú: si te dan permiso en otra, aparece sola.';
$string['help:work.silent'] = 'Esta herramienta no ha contestado al cargar la página. Su puerta se queda para que no la pierdas de vista: entra desde aquí a comprobar si todo va bien. Si se repite, avisa a quien lleva la plataforma.';
$string['help:work.todo'] = 'Lo que tus herramientas necesitan de ti, juntas en una lista y lo urgente primero. Cada línea lleva a donde se resuelve, y cuando está resuelto desaparece sola.';
