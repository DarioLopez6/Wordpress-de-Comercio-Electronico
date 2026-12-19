<?php
/* Textos legales (borrador). Se crean como páginas normales de WordPress y se editan desde Páginas.
   Una línea sola con un shortcode del tema («[soliss_…]») o de Complianz («[cmplz-…]») se guarda como bloque de shortcode. */
if (!defined('ABSPATH')) exit;

function soliss_legal_texts() {
    $mail = soliss_email();
    $aviso = <<<'TXT'
BORRADOR PENDIENTE DE REVISIÓN: este texto es una plantilla y debe completarse y revisarse con asesoramiento jurídico antes de darlo por válido.

## 1. Datos identificativos

En cumplimiento de la Ley 34/2002, de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE), se informa de que este sitio web pertenece a:

Titular: Club Balonmano Pozuelo de Calatrava
CIF: [pendiente de completar]
Domicilio: Ctra. Ciudad Real-Valdepeñas, 0, 13179 Pozuelo de Calatrava (Ciudad Real)
Correo electrónico: %MAIL%
Inscripción en el Registro de Entidades Deportivas: [pendiente de completar]

## 2. Objeto

Este sitio web ofrece información sobre el club, sus equipos, competiciones, noticias, tienda oficial y patrocinadores. El acceso es gratuito, salvo los productos y servicios de la tienda.

## 3. Condiciones de uso

La navegación por el sitio implica aceptar estas condiciones. La persona usuaria se compromete a hacer un uso lícito y adecuado del sitio y de sus contenidos, sin dañar los derechos o intereses del club ni de terceros.

## 4. Propiedad intelectual e industrial

El nombre, el escudo, los diseños y los contenidos del club están protegidos por la normativa de propiedad intelectual e industrial. Las fotografías pertenecen a sus autores (por ejemplo, @dariavisual) y se publican con autorización del club. Queda prohibida su reproducción, distribución o uso comercial sin permiso previo y por escrito.

## 5. Enlaces y contenidos de terceros

Este sitio enlaza a servicios de terceros, como Cluber (socios y entradas), la Real Federación Española de Balonmano (resultados y clasificaciones), YouTube y redes sociales. El club no controla esos sitios ni se hace responsable de sus contenidos ni de sus políticas.

## 6. Exclusión de responsabilidad

El club procura que la información sea correcta y esté actualizada, pero no garantiza la ausencia de errores ni la disponibilidad continua del sitio. Los resultados, calendarios y clasificaciones oficiales son los publicados por la RFEBM.

## 7. Protección de datos

El tratamiento de datos personales se explica en la Política de privacidad. El uso de cookies se explica en la Política de cookies.

## 8. Legislación aplicable

Este aviso se rige por la legislación española. Para cualquier controversia serán competentes los juzgados y tribunales que correspondan conforme a la normativa vigente.
TXT;
    $priv = <<<'TXT'
BORRADOR PENDIENTE DE REVISIÓN: este texto es una plantilla y debe completarse y revisarse con asesoramiento jurídico antes de darlo por válido.

## 1. Responsable del tratamiento

Club Balonmano Pozuelo de Calatrava · CIF [pendiente de completar] · Ctra. Ciudad Real-Valdepeñas, 0, 13179 Pozuelo de Calatrava (Ciudad Real) · %MAIL%

## 2. Qué datos tratamos y para qué

Formulario de contacto: tratamos tu nombre, correo y el contenido de tu mensaje para atender tu consulta. Base jurídica: tu consentimiento (art. 6.1.a RGPD). Conservación: el tiempo necesario para atenderte y, después, durante los plazos legales de responsabilidad.

Tienda oficial: tratamos tus datos de contacto, de entrega y del pedido para gestionar la compra, el envío o la recogida y la facturación. Base jurídica: ejecución del contrato (art. 6.1.b) y cumplimiento de obligaciones legales fiscales y contables (art. 6.1.c). Conservación: los plazos que marque la normativa tributaria y mercantil.

Socios y entradas: se gestionan en la plataforma Cluber, que tiene su propia política de privacidad. Solo pueden ser socias o socios las personas mayores de edad.

Escuelas y campus: los datos de las inscripciones se tratan para gestionar la actividad. Si la persona inscrita es menor, los facilita su madre, padre o tutor legal.

Preferencias del navegador: guardamos tu elección sobre cookies y el tema claro u oscuro (ver Política de cookies).

## 3. Menores de edad

Los menores de 14 años necesitan el consentimiento de sus madres, padres o tutores para el tratamiento de sus datos. La publicación de fotografías e imágenes de menores requiere siempre su autorización expresa.

## 4. Destinatarios

No cedemos tus datos a terceros salvo obligación legal o cuando sea necesario para prestar el servicio: la pasarela de pago, el transporte de los pedidos, la plataforma Cluber y los proveedores de alojamiento web, que actúan como encargados del tratamiento. [Completar con los proveedores definitivos.]

## 5. Tus derechos

Puedes ejercer tus derechos de acceso, rectificación, supresión, oposición, limitación del tratamiento y portabilidad escribiendo a %MAIL% e indicando el derecho que quieres ejercer. Puedes retirar tu consentimiento en cualquier momento. Si consideras que no hemos atendido tus derechos, puedes reclamar ante la Agencia Española de Protección de Datos (www.aepd.es).

## 6. Seguridad

Aplicamos medidas técnicas y organizativas razonables para proteger tus datos, como conexiones cifradas (HTTPS) y acceso restringido a la administración de la web.
TXT;
    $cook = <<<'TXT'
BORRADOR PENDIENTE DE REVISIÓN: este texto es una plantilla y debe completarse y revisarse con asesoramiento jurídico antes de darlo por válido.

## Qué son las cookies

Las cookies son pequeños archivos que se guardan en tu dispositivo al visitar una web. Sirven para que funcione correctamente y, en algunos casos, para mostrar contenido de terceros.

## Qué cookies usa este sitio

Necesarias (no requieren consentimiento):

Cookie «soliss_ck»: la crea el servidor cuando eliges tu opción en el aviso de cookies. Solo guarda «todas» o «necesarias», dura 6 meses, no es accesible desde JavaScript (HttpOnly) y no te identifica.

Tienda: para que funcionen el carrito y la compra, la tienda (WooCommerce) usa cookies técnicas, como «woocommerce_cart_hash», «woocommerce_items_in_cart» o «wp_woocommerce_session_…». Se guardan mientras compras.

Preferencia de tema: la opción de tema claro u oscuro se guarda en el almacenamiento local de tu navegador cuando la eliges.

Con tu consentimiento (solo si pulsas «Aceptar todas»): contenido de terceros incrustado en la web, como la página oficial de resultados de la RFEBM y los vídeos de YouTube (que se cargan desde youtube-nocookie.com). Estos servicios pueden usar sus propias cookies. También se activa entonces la medición del origen de las compras de la tienda (cookies «sbjs_…» de WooCommerce), que anota desde qué web o campaña has llegado. Las tipografías de la web están alojadas en este mismo sitio y no se cargan desde Google.

Los enlaces a Cluber, YouTube, Instagram, X, Facebook y WhatsApp te llevan a webs de terceros con sus propias políticas.

## Cómo cambiar tu elección

Puedes cambiarla cuando quieras desde el enlace «Configurar cookies» del pie de página. También puedes bloquear o eliminar las cookies desde tu navegador, aunque algunas partes del sitio podrían no funcionar.

Si en el futuro se añaden herramientas de analítica, publicidad o redes sociales incrustadas, esta política se actualizará y se te pedirá tu consentimiento antes de activarlas.
TXT;
    $cond = <<<'TXT'
BORRADOR PENDIENTE DE REVISIÓN: este texto es una plantilla y debe completarse y revisarse con asesoramiento jurídico antes de darlo por válido.

## 1. Quién vende

Club Balonmano Pozuelo de Calatrava · CIF [pendiente de completar] · Ctra. Ciudad Real-Valdepeñas, 0, 13179 Pozuelo de Calatrava (Ciudad Real) · %MAIL%

## 2. Productos y precios

Los productos son los que aparecen en la tienda oficial del club. Los precios incluyen los impuestos que correspondan [confirmar con el club]. Los socios pueden aplicar su código de descuento en el carrito.

## 3. Cómo comprar

La compra se hace sin necesidad de crear una cuenta. Al finalizar el pedido recibirás un correo de confirmación. Las imágenes de los productos son orientativas.

## 4. Pago

El pago se realiza a través de la pasarela de pago segura de la web. [Completar con los métodos de pago definitivos.]

## 5. Entrega

Provincia de Ciudad Real: no se envía. El pedido se recoge en el Pabellón Las Espartanas (Ctra. Ciudad Real-Valdepeñas, 0, Pozuelo de Calatrava). Te avisaremos cuando esté listo.

Resto de provincias: envío agrupado. Para reducir costes, el club envía los pedidos de cada provincia en un único envío cuando se reúne el número mínimo de prendas indicado en la web. Tu pedido queda confirmado desde que lo haces y se envía cuando se completa el grupo de tu provincia. [Completar: plazo máximo de espera y qué ocurre si no se completa el grupo; por ejemplo, posibilidad de recogerlo o de cancelar con reembolso.]

Productos digitales: se descargan desde el enlace que recibirás al terminar la compra, sin envío.

## 6. Derecho de desistimiento

Tienes 14 días naturales para desistir de la compra sin dar explicaciones: en la ropa y otros productos físicos, desde que los recibes o los recoges; en los productos digitales, desde la compra. Para hacerlo, escríbenos a %MAIL%. Te devolvemos lo que pagaste, incluido el envío, en un máximo de 14 días desde que nos lo comunicas. Los gastos de devolver el producto corren por tu cuenta, salvo que llegue defectuoso.

No tienen derecho de desistimiento las prendas personalizadas con nombre y número ni los productos digitales una vez empezada su descarga con tu consentimiento.

En la página Devoluciones y desistimiento tienes los pasos, los plazos y el modelo de formulario.

[soliss_boton_devoluciones]

## 7. Garantía legal

Los productos tienen la garantía legal de conformidad: 3 años desde la entrega en la ropa y otros productos físicos, y 2 años en los productos digitales. Si recibes un producto defectuoso o distinto del pedido, escríbenos a %MAIL% y lo repararemos o lo cambiaremos sin coste; si no es posible, te rebajaremos el precio o te devolveremos el dinero.

## 8. Reclamaciones

Dispones de hojas de reclamaciones a tu disposición. También puedes acudir a la Junta Arbitral de Consumo o a los tribunales que correspondan.

## 9. Datos personales

Tratamos tus datos conforme a la Política de privacidad.
TXT;
    $dev = <<<'TXT'
BORRADOR PENDIENTE DE REVISIÓN: este texto es una plantilla y debe completarse y revisarse con asesoramiento jurídico antes de darlo por válido.

Todo lo que necesitas para devolver una compra de la tienda oficial del club: plazos, cómo hacerlo, qué productos no se pueden devolver y qué garantía tienen.

## 1. Plazo para desistir

Tienes 14 días naturales para desistir de tu compra sin dar ninguna explicación.

Ropa y otros productos físicos: el plazo empieza el día en que recibes el pedido o lo recoges en el pabellón. Si llega en varias entregas, cuenta desde que recibes la última.

Productos digitales: el plazo empieza el día de la compra, pero se pierde cuando empieza la descarga (ver el apartado 4).

## 2. Cómo devolver un producto

Escríbenos a %MAIL% antes de que acabe el plazo, con tu número de pedido. Puedes usar el modelo de formulario de esta página, aunque no es obligatorio: basta con que nos digas claramente que quieres desistir.

Después, devuelve el producto en los 14 días siguientes. Puedes entregarlo en el Pabellón Las Espartanas (Ctra. Ciudad Real-Valdepeñas, 0, 13179 Pozuelo de Calatrava) o enviarlo a esa dirección. Los gastos de devolución corren por tu cuenta, salvo que el producto llegue defectuoso o no sea el que pediste. [Confirmar con el club.]

El producto debe volver en buen estado. Si lo has usado más de lo necesario para ver cómo es, como harías en una tienda, podremos descontar la pérdida de valor.

## 3. Reembolso

Te devolvemos todo lo que pagaste, incluidos los gastos de envío, en un máximo de 14 días naturales desde que nos comunicas que desistes. Si elegiste un envío más caro que el normal, la diferencia no se reembolsa.

El reembolso se hace por el mismo medio de pago que usaste y sin ningún coste para ti. Podemos esperar a recibir el producto, o a que nos mandes el justificante de que lo has enviado, antes de hacerlo.

## 4. Productos que no se pueden devolver

Prendas personalizadas: las camisetas con tu nombre y número se hacen según tus indicaciones, así que no tienen derecho de desistimiento.

Productos digitales: los cromos, los fondos de pantalla y los productos de «Apoya a la cantera» se descargan al momento. Al comprarlos, marcas una casilla para que la descarga empiece ya y aceptas que, al empezar, pierdes el derecho de desistimiento. Te lo confirmamos en el correo del pedido.

Si uno de estos productos llega defectuoso, sigue teniendo garantía (apartado 5).

## 5. Garantía

Si un producto tiene un defecto o no es el que compraste, tienes derecho a que lo reparemos o lo cambiemos sin coste. Si no es posible, puedes pedir una rebaja del precio o devolverlo con reembolso.

Plazo: 3 años desde la entrega en la ropa y otros productos físicos, y 2 años en los productos digitales. Escríbenos a %MAIL% con tu número de pedido y, si puedes, una foto del problema.

## 6. Modelo de formulario de desistimiento

[soliss_desistimiento]
TXT;
    /* Con Complianz, la política de cookies es su documento (con la tabla) más la nota de la RFEBM; sin él, el texto propio */
    if (function_exists('soliss_cmplz') && soliss_cmplz()) {
        $cook = <<<'TXT'
BORRADOR PENDIENTE DE REVISIÓN: este texto es una plantilla y debe completarse y revisarse con asesoramiento jurídico antes de darlo por válido.

[cmplz-document type="cookie-statement" region="eu"]

## Resultados de la RFEBM

La página oficial de resultados y clasificaciones se carga desde resultadosbalonmano.isquad.es solo si aceptas «Terceros y medición». En nuestras comprobaciones no instala cookies, pero puede hacerlo según su propia política. Las tipografías de la web están alojadas en este mismo sitio y no se cargan desde Google.
TXT;
    }
    $r = ['%MAIL%' => $mail];
    return [
        'aviso-legal' => ['Aviso legal', strtr($aviso, $r)],
        'politica-de-privacidad' => ['Política de privacidad', strtr($priv, $r)],
        'politica-de-cookies' => ['Política de cookies', strtr($cook, $r)],
        'condiciones-de-venta' => ['Condiciones de venta y devoluciones', strtr($cond, $r)],
        'devoluciones' => ['Devoluciones y desistimiento', strtr($dev, $r)],
    ];
}
