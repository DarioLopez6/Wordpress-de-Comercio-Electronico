<p align="center">
  <img src="docs/img/escudo.png" width="130" alt="Escudo del Club Balonmano Pozuelo de Calatrava">
</p>

<h1 align="center">Soliss BM Pozuelo</h1>

<p align="center">
  La web y la tienda online del Club Balonmano Pozuelo de Calatrava.<br>
  WordPress, WooCommerce y un tema propio, en español y en inglés.
</p>

<p align="center">
  <a href="#instalación-paso-a-paso"><b>Instalación paso a paso</b></a> ·
  <a href="#comprobación-final">Comprobación final</a> ·
  <a href="#si-algo-no-sale-como-en-la-guía">Si algo no sale</a> ·
  <a href="#ver-la-web-sin-instalar-nada">Verla sin instalar nada</a> ·
  <a href="CHANGELOG.md">Historial de versiones</a>
</p>

<p align="center">
  <img src="docs/img/web-portada.jpg" width="100%" alt="Portada de la web: foto del equipo, lema «Orgullo espartano, nunca rendirse» y próximo partido">
</p>

## Qué es

La web del Soliss BM Pozuelo, el equipo de la Liga Guerreras Iberdrola de Pozuelo de Calatrava (Ciudad Real). En este repositorio está todo lo necesario para montarla, igual que la original, en un WordPress vacío.

- **24 páginas** en español y en inglés: el club, los equipos, el calendario, los resultados, las noticias, los socios, los patrocinadores y el contacto.
- **Tienda con 16 productos:** ropa oficial con tallas, nombre y número; productos digitales, y apoyos a la cantera.
- **Partidos, resultados y clasificaciones** de la Federación (RFEBM), que se actualizan solos cada 15 minutos.
- **Calendario del club**, con partidos y eventos que se pueden guardar en el calendario del móvil o del correo.
- **Tres diseños:** ordenador, tablet y móvil, cada uno pensado para su pantalla, y un modo oscuro.

<table>
  <tr>
    <td width="50%"><img src="docs/img/web-primera.jpg" alt="Plantilla del primer equipo, con la foto, el dorsal y la posición de cada jugadora"></td>
    <td width="50%"><img src="docs/img/web-calendario.jpg" alt="Calendario de diciembre, con cada partido y cada evento en su color"></td>
  </tr>
  <tr>
    <td align="center">La plantilla del primer equipo</td>
    <td align="center">El calendario, con partidos y eventos</td>
  </tr>
  <tr>
    <td><img src="docs/img/web-tienda.jpg" alt="Tienda oficial, con las camisetas de la temporada"></td>
    <td><img src="docs/img/web-camiseta.jpg" alt="Ficha de una camiseta, con el nombre y el número escritos sobre la prenda"></td>
  </tr>
  <tr>
    <td align="center">La tienda</td>
    <td align="center">Una camiseta con nombre y número</td>
  </tr>
  <tr>
    <td><img src="docs/img/web-tablet-y-movil.jpg" alt="La portada en una tablet, y la plantilla y la tienda en dos móviles"></td>
    <td><img src="docs/img/web-ingles-oscuro.jpg" alt="Portada en inglés con el modo oscuro"></td>
  </tr>
  <tr>
    <td align="center">En tablet y en móvil</td>
    <td align="center">En inglés y en modo oscuro</td>
  </tr>
</table>

## Qué hay en este repositorio

```text
├── instalacion/                      Lo que se sube a WordPress
│   ├── soliss-bm-pozuelo.zip         El tema, listo para «Subir tema»
│   ├── productos-woocommerce.csv     Las 10 prendas oficiales, con sus tallas
│   └── formulario-contacto.json      El formulario de contacto
├── tema/soliss-bm-pozuelo/           El mismo tema, sin comprimir, para leer o cambiar el código
├── docs/img/                         Las imágenes de esta guía
├── CHANGELOG.md                      Qué trajo cada versión
└── README.md                         Esta guía
```

| Rama | Qué tiene |
|---|---|
| [`main`](../../tree/main) | El tema, los archivos de instalación y esta guía |
| [`web-en-un-archivo`](../../tree/web-en-un-archivo) | La web entera en un solo archivo, para verla sin instalar nada, con el dosier y la memoria del proyecto |

## Antes de empezar

| Hace falta | Versión mínima | Guía probada con |
|---|---|---|
| WordPress recién instalado, sin contenido | 7.0 (la pide WooCommerce 11.2) | 7.2 |
| PHP | 7.4 | 8.2 |
| MySQL o MariaDB | La que pida tu WordPress | MariaDB 10.4 |

También hace falta un usuario administrador y conexión a internet, para descargar los plugins y leer los datos de la RFEBM. La guía está hecha y probada con XAMPP en Windows; en un alojamiento los pasos son los mismos.

<details>
<summary><b>¿Todavía no tienes un WordPress vacío?</b> Así se monta uno con XAMPP</summary>

<br>

1. **Activa tres extensiones de PHP.** En el panel de XAMPP, junto a Apache, pulsa **Config → PHP (php.ini)**. Busca estas líneas, quítales el punto y coma del principio, si lo tienen, y guarda el archivo:

   ```ini
   extension=gd
   extension=intl
   extension=zip
   ```

   `gd` prepara los tamaños de las fotos, `zip` descomprime temas y plugins, e `intl` lo recomienda WooCommerce.

2. **Arranca Apache y MySQL** con sus botones **Start**. Si ya estaban en marcha, páralos antes con **Stop**.
3. **Crea la base de datos.** En `http://localhost/phpmyadmin`, pulsa **Nueva**, escribe un nombre, por ejemplo `balonmano`, y pulsa **Crear**.
4. **Descarga WordPress** de [es.wordpress.org](https://es.wordpress.org/download/) y descomprímelo en `C:\xampp\htdocs`. Quedará una carpeta llamada `wordpress`.
5. **Instálalo.** Abre `http://localhost/wordpress`, pulsa **¡Vamos a ello!** y rellena el formulario así:

   | Campo | Valor en XAMPP |
   |---|---|
   | Nombre de la base de datos | `balonmano` |
   | Nombre de usuario | `root` |
   | Contraseña | Vacía |
   | Servidor de la base de datos | `localhost` |
   | Prefijo de tabla | `wp_` |

6. Elige el título del sitio, tu usuario y tu contraseña, y pulsa **Instalar WordPress**.

</details>

## Instalación paso a paso

| | Paso | Dónde |
|---|---|---|
| 1 | [Descargar los archivos](#paso-1-descarga-los-archivos) | En esta página |
| 2 | [Preparar WordPress](#paso-2-prepara-wordpress) | Ajustes |
| 3 | [Instalar los cuatro plugins](#paso-3-instala-los-cuatro-plugins) | Plugins |
| 4 | [Configurar WooCommerce](#paso-4-configura-woocommerce) | WooCommerce |
| 5 | [Añadir el inglés](#paso-5-añade-el-inglés) | Ajustes → TranslatePress |
| 6 | [Importar los productos](#paso-6-importa-los-productos) | Productos |
| 7 | [Instalar y activar el tema](#paso-7-instala-y-activa-el-tema) | Apariencia → Temas |
| 8 | [Abrir el Escritorio cuatro veces](#paso-8-abre-el-escritorio-cuatro-veces) | Escritorio |
| 9 | [Poner el formulario de contacto](#paso-9-pon-el-formulario-de-contacto) | Fluent Forms y Páginas |
| 10 | [Abrir la web al público](#paso-10-abre-la-web-al-público) | WooCommerce |

> [!IMPORTANT]
> Sigue este orden. Al activarse, el tema crea las páginas, las noticias, los eventos, los productos digitales y las fotos de la tienda, y para eso tiene que encontrar ya los plugins y los productos. Si lo activaste antes de tiempo, [tiene arreglo](#faltan-eventos-fotos-o-productos).

Los números entre paréntesis son los de los círculos rojos de cada imagen.

### Paso 1. Descarga los archivos

En esta página, pulsa **Code → Download ZIP** y descomprime el archivo. O, con Git:

```bash
git clone --depth 1 https://github.com/DarioLopez6/Wordpress-de-Comercio-Electronico.git
```

Lo que se sube a WordPress está en la carpeta `instalacion`. El zip del tema se deja como está, sin descomprimir.

### Paso 2. Prepara WordPress

1. En **Ajustes → Generales**, comprueba que el **Idioma del sitio** es **Español**. WooCommerce pone nombre a sus páginas en ese idioma, y la tienda tiene que quedar en `/tienda/`.
2. En **Ajustes → Enlaces permanentes** (1), elige **Nombre de la entrada** (2) y pulsa **Guardar cambios**, al final de la página.

<p align="center"><img src="docs/img/01-enlaces-permanentes.png" width="820" alt="Ajustes de los enlaces permanentes, con «Nombre de la entrada» elegido"></p>

### Paso 3. Instala los cuatro plugins

En **Plugins → Añadir plugin** (1), busca cada uno por su nombre (2), pulsa **Instalar ahora** (3) y después **Activar**. Todos son gratuitos.

<p align="center"><img src="docs/img/02-instalar-plugin.png" width="820" alt="Pantalla «Añadir plugins» con WooCommerce como primer resultado"></p>

| Plugin | Para qué sirve | Probado con | Qué sale al activarlo |
|---|---|---|---|
| [WooCommerce](https://es.wordpress.org/plugins/woocommerce/) | La tienda | 11.2.3 | Su asistente: es el [paso 4](#paso-4-configura-woocommerce) |
| [The Events Calendar](https://es.wordpress.org/plugins/the-events-calendar/) | Los eventos del club | 6.18.3 | Una guía. Pulsa **Descartar esta pantalla** |
| [TranslatePress](https://es.wordpress.org/plugins/translatepress-multilingual/) | La web en inglés | 3.3.9 | Un asistente. Pulsa **Salir de la configuración** |
| [Fluent Forms](https://es.wordpress.org/plugins/fluentform/) | El formulario de contacto | 6.2.16 | Nada |

### Paso 4. Configura WooCommerce

Al activar WooCommerce se abre su asistente. No hace falta completarlo:

1. Desmarca la casilla de compartir datos (1) y pulsa **Saltar la configuración guiada** (2).
2. Elige **España — Ciudad Real** (1) y pulsa **Ir a mi tienda** (2). Con eso, la moneda queda en euros.

<table>
  <tr>
    <td width="50%"><img src="docs/img/03-woocommerce-asistente.png" alt="Bienvenida de WooCommerce: casilla desmarcada y enlace «Saltar la configuración guiada»"></td>
    <td width="50%"><img src="docs/img/04-woocommerce-provincia.png" alt="Pregunta «¿Dónde está ubicado tu negocio?» con España — Ciudad Real"></td>
  </tr>
</table>

Después, en **WooCommerce → Ajustes → General**, limita la venta y el envío a España (1 a 4) y pulsa **Guardar cambios**. En esa misma pantalla puedes poner la dirección del club: Ctra. Ciudad Real-Valdepeñas, 0, Pozuelo de Calatrava, 13179.

<p align="center"><img src="docs/img/05-woocommerce-paises.png" width="640" alt="Opciones generales de WooCommerce: vender y enviar solo a España"></p>

### Paso 5. Añade el inglés

1. Abre **Ajustes → TranslatePress**. La primera vez pide permiso para recoger datos: pulsa **Saltar** y vuelve a abrirlo.
2. En **Todos los idiomas**, elige **English (UK)** (1) y pulsa **Añadir** (2). El código `en_GB` y el slug `en` se rellenan solos.
3. Baja hasta el final y pulsa **Guardar cambios**.

<p align="center"><img src="docs/img/06-translatepress-ingles.png" width="820" alt="Idiomas del sitio web, con English (UK) a punto de añadirse"></p>

4. En la pestaña **Conmutador de idioma** (1), apaga **Activar selector flotante** (2) y pulsa **Guardar cambios** (3). La web ya lleva su propio botón de idioma en la cabecera.

<p align="center"><img src="docs/img/07-translatepress-selector.png" width="820" alt="Pestaña «Conmutador de idioma», con el selector flotante apagado"></p>

No hay que traducir nada: el tema trae los textos en inglés y los carga al activarse.

### Paso 6. Importa los productos

1. En **Productos → Todos los productos** (1), pulsa **¿Ya estás vendiendo en otro sitio?** (2).

<p align="center"><img src="docs/img/08-productos-importar.png" width="760" alt="Lista de productos vacía, con la opción de importar desde un archivo CSV"></p>

2. Elige `instalacion/productos-woocommerce.csv` (1) y pulsa **Seguir** (2). En la pantalla siguiente las columnas ya vienen asignadas: pulsa **Ejecutar el importador**.
3. Al terminar tiene que decir **10 productos importados** y **94 variaciones importadas**.

<table>
  <tr>
    <td width="50%"><img src="docs/img/09-productos-archivo.png" alt="Importador de productos con el archivo CSV elegido"></td>
    <td width="50%"><img src="docs/img/10-productos-hecho.png" alt="Importación completa: 10 productos y 94 variaciones"></td>
  </tr>
</table>

Las fotos de las prendas, los productos digitales y los apoyos a la cantera los añade el tema en los pasos siguientes.

### Paso 7. Instala y activa el tema

Hay dos formas. Elige una.

**A. Copiar la carpeta.** La más rápida si WordPress está en tu ordenador. Copia `tema/soliss-bm-pozuelo`, entera, dentro de `wp-content/themes`:

```text
tu-wordpress/
└── wp-content/
    └── themes/
        └── soliss-bm-pozuelo/     ← aquí
```

**B. Subir el zip desde el panel.** En **Apariencia → Temas → Añadir tema**, pulsa **Subir tema** (1), elige `instalacion/soliss-bm-pozuelo.zip` (2) y pulsa **Instalar ahora** (3).

<p align="center"><img src="docs/img/11-tema-subir.png" width="820" alt="Pantalla «Añadir temas» con el zip del tema elegido"></p>

> [!NOTE]
> El zip pesa 43 MB, y XAMPP solo admite 40 MB. Si al subirlo sale «El enlace que has seguido ha caducado», usa la opción A o [amplía el límite](#el-enlace-que-has-seguido-ha-caducado-al-subir-el-tema).

Con una u otra, abre **Apariencia → Temas** (1) y, en **Soliss BM Pozuelo**, pulsa **Activar** (2).

<p align="center"><img src="docs/img/12-tema-activar.jpg" width="820" alt="Lista de temas, con el botón «Activar» de Soliss BM Pozuelo"></p>

Al activarse crea las páginas, la portada, las categorías, los textos legales en borrador, las zonas de envío y los productos digitales. También manda a la papelera la entrada y la página de muestra de WordPress.

### Paso 8. Abre el Escritorio cuatro veces

El resto del contenido se crea por partes, una cada vez que se abre una pantalla del panel, para no agotar el tiempo de espera del servidor. Pulsa **Escritorio** en el menú, espera a que cargue y vuelve a pulsarlo, hasta hacerlo cuatro veces. La primera es la más lenta, porque prepara las fotos: puede tardar medio minuto.

| Vez | Qué se crea |
|---|---|
| 1 | Las fotos de la tienda |
| 2 | Los tres niveles de «Apoya a la cantera» |
| 3 | El resto de las noticias, con sus fotos |
| 4 | Los eventos de ejemplo del calendario y sus sedes |

Para saber si ha terminado, abre las listas de **Entradas**, **Productos** y **Eventos**: arriba tienen que poner 21, 16 y 21.

### Paso 9. Pon el formulario de contacto

1. En **Fluent Forms → Herramientas** (1), abre **Importar formularios** (2), elige `instalacion/formulario-contacto.json` (3) y pulsa **Importar formularios** (4).

<p align="center"><img src="docs/img/13-formulario-importar.png" width="820" alt="Herramientas de Fluent Forms con el archivo del formulario elegido"></p>

2. En **Fluent Forms → Formularios**, busca «Formulario de contacto» (1) y copia su código (2). En una instalación nueva es `[fluentform id="3"]`.

<p align="center"><img src="docs/img/14-formulario-codigo.png" width="760" alt="Lista de formularios con el código corto del formulario de contacto"></p>

3. En **Páginas**, abre **Contacto**. Pulsa en la línea vacía, escribe `/shortcode`, pulsa Intro y pega el código (1). Después, **Guardar** (2).

<p align="center"><img src="docs/img/15-contacto-formulario.png" width="820" alt="Página Contacto en el editor, con el bloque Shortcode y el código del formulario"></p>

### Paso 10. Abre la web al público

WooCommerce deja la web tapada con un aviso de «Próximamente». En **WooCommerce → Ajustes** (1), pestaña **Visibilidad del sitio** (2), elige **Visible** (3) y pulsa **Guardar cambios** (4).

<p align="center"><img src="docs/img/16-web-visible.png" width="820" alt="Visibilidad del sitio, con la opción «Visible»"></p>

Ya está. Abre la web y pasa a la comprobación.

## Comprobación final

| Abre | Tiene que salir |
|---|---|
| La portada | La foto del equipo con el lema, el próximo partido y los últimos resultados |
| **Equipos → Soliss BM Pozuelo** | La plantilla con fotos, los carteles de los partidos y la clasificación |
| **Calendario** | El mes con los partidos y los eventos, cada uno con su color |
| **Noticias** | 21 noticias, en dos páginas |
| **Tienda** | 16 productos: equipaciones, ropa de entrenamiento y paseo, digitales y apoyos a la cantera |
| Una camiseta de la liga | Las tallas en botones y la casilla para poner nombre y número |
| **Contacto** | El formulario, debajo de los datos del club |
| La bandera de la cabecera, o `/en/` | La misma web en inglés |
| La web en un móvil | Otro diseño, con el menú abajo |

> [!TIP]
> Los partidos y las clasificaciones se piden a la web de la RFEBM en segundo plano, la primera vez que se abre cada página. Si todavía no salen, espera un minuto y recarga.

## Si algo no sale como en la guía

### Las páginas interiores dan error 404

La portada se ve, pero el resto no. Abre **Ajustes → Enlaces permanentes**, comprueba que está elegido **Nombre de la entrada** y pulsa **Guardar cambios**.

### «El enlace que has seguido ha caducado», al subir el tema

El servidor no admite archivos tan grandes. Lo más corto es copiar la carpeta a mano (opción A del [paso 7](#paso-7-instala-y-activa-el-tema)). Si prefieres subir el zip y tu servidor es Apache, como el de XAMPP, añade estas dos líneas al principio del archivo `.htaccess` de WordPress y vuelve a intentarlo:

```apache
php_value upload_max_filesize 64M
php_value post_max_size 64M
```

En un alojamiento, ese límite suele estar en su panel, en los ajustes de PHP.

### Faltan eventos, fotos o productos

Primero, abre el Escritorio un par de veces más y mira los totales del [paso 8](#paso-8-abre-el-escritorio-cuatro-veces). Si siguen igual, lo más probable es que el tema se activara antes que los plugins o los productos. Se puede repetir sin perder ni duplicar nada:

1. Activa los plugins e importa los productos (pasos 3 a 6).
2. En phpMyAdmin, abre la base de datos de WordPress y ejecuta esta consulta en la pestaña **SQL**. Si tus tablas no empiezan por `wp_`, cambia el prefijo.

   ```sql
   DELETE FROM wp_options
   WHERE option_name IN ('soliss_setup_v8', 'soliss_v11', 'soliss_theme_ver');
   ```

3. Abre el Escritorio cinco veces.

### No salen los partidos ni las clasificaciones

Espera un minuto y recarga. Si siguen sin salir, abre **Ajustes → Soliss BM Pozuelo** y pulsa **Probar conexión con la RFEBM**, que dice qué falla. Cuando responda, pulsa **Actualizar datos de la RFEBM ahora** y vuelve a abrir la página. Mientras tanto se ve la última copia o la clasificación oficial incrustada.

### La tienda está en `/shop/`

WordPress estaba en inglés al activar WooCommerce. Cambia el idioma en **Ajustes → Generales** y, en **Páginas**, edita la página de la tienda y pon `tienda` en su slug.

## Opcional

<details>
<summary><b>El aviso de cookies de Complianz</b></summary>

<br>

El tema ya trae su aviso y su política de cookies, y con ellos la web está completa. La web original usa además [Complianz](https://es.wordpress.org/plugins/complianz-gdpr/) (probado con la 7.5.9), que sustituye el aviso del tema y redacta la política. La lista de cookies se rellena a mano, así que actívalo solo si vas a completarla.

1. Instala y activa **Complianz | GDPR/CCPA Cookie Consent**. A la primera ventana, responde **No, gracias**.
2. En **Complianz → Asistente**, contesta así:

   | Pregunta | Respuesta |
   |---|---|
   | Región | Unión Europea (GDPR) |
   | Política de cookies | Generada con Complianz |
   | Declaración de privacidad y aviso legal | Página existente: **Política de privacidad** y **Aviso legal** |
   | Descargo de responsabilidad | Ninguno |
   | Datos del titular | Los del club |
   | Estadísticas | No |
   | Servicios de terceros | Sí: **YouTube** |
   | Redes sociales, publicidad y comentarios | No |
   | Crear las páginas propuestas y enlazarlas en el menú | No: la web ya las tiene |

3. En **Complianz → Asistente → Consentimiento → Cookiedatabase.org**, elige **es** y añade los servicios y sus cookies, con la caducidad y la función de cada una. Puedes copiarlas de la política de cookies de [la web en un archivo](#ver-la-web-sin-instalar-nada). Hasta que las añadas, el apartado «Cookies usadas» sale vacío.
4. En **Complianz → Ajustes → APIs**, pulsa **Guardar**. Así la política no dice que está sin sincronizar con cookiedatabase.org.
5. En **Páginas → Política de cookies**, deja un solo bloque **Shortcode** con `[cmplz-document type="cookie-statement" region="eu"]`.
6. En **Complianz → Banner de consentimiento**, pon los textos y los colores de la web:

   | Elemento | Texto | Color |
   |---|---|---|
   | Botón de aceptar | Aceptar todas | `#b5121b` |
   | Botón de rechazar | Rechazar todas | `#1d1a1c` |
   | Botón de ver preferencias | Configurar | |
   | Fondo, borde y letra | | `#ffffff`, `#e9e2db` y `#1d1a1c` |

</details>

<details>
<summary><b>El idioma principal para los buscadores</b></summary>

<br>

En **Ajustes → TranslatePress → Avanzado → Miscelánea**, activa **la etiqueta hreflang x-default para el idioma** y elige **Spanish**. Así los buscadores saben qué versión enseñar a quien no busca ni en español ni en inglés.

</details>

<details>
<summary><b>Copias de seguridad</b></summary>

<br>

La web original usa [UpdraftPlus](https://es.wordpress.org/plugins/updraftplus/) (probado con la 1.26.14). No hace falta para que funcione, pero conviene tenerlo antes de publicarla.

</details>

## Dónde se cambia cada cosa

| Qué | Dónde |
|---|---|
| Noticias, productos, eventos y textos legales | En el panel de WordPress |
| Enlaces de Cluber, contacto, redes y competición | **Ajustes → Soliss BM Pozuelo** |
| Plantillas, cuerpo técnico, patrocinadores, cuotas y tallas | En los archivos de [`data/`](tema/soliss-bm-pozuelo/data), que se editan con cualquier editor de texto |
| Fotos | En [`assets/img/`](tema/soliss-bm-pozuelo/assets/img) |
| Textos en inglés | En el editor de TranslatePress |

La lista completa, y cómo está hecho el tema por dentro, en [su propio README](tema/soliss-bm-pozuelo/README.md).

## Antes de publicarla

La instalación deja la web lista para enseñarla. Para abrirla de verdad falta lo que depende del club:

- **Eventos de ejemplo.** Los 21 son inventados. Se quitan todos a la vez en **Ajustes → Soliss BM Pozuelo → Quitar los eventos de ejemplo**.
- **Forma de pago.** Mientras no haya una activa en **WooCommerce → Ajustes → Pagos**, la caja no deja terminar el pedido y avisa de que la compra online se abrirá pronto.
- **Textos legales.** Son borradores. Hay que completar los datos del club y pedir que los revise un profesional.
- **Correos.** El remitente de la tienda se pone en **WooCommerce → Ajustes → Correos electrónicos**. Los mensajes del formulario se guardan en **Fluent Forms → Entradas**; para recibirlos por correo hay que activar el aviso en los ajustes del formulario.
- **Servidor.** En Apache, el tema ya protege sus carpetas `data` y `assets/digital`. En Nginx hay que cerrarlas en la configuración del servidor.

## Ver la web sin instalar nada

La rama [`web-en-un-archivo`](../../tree/web-en-un-archivo) tiene la web entera en un solo HTML de 30 MB, que funciona sin servidor y sin internet.

1. **[Descarga la rama en un zip](../../archive/refs/heads/web-en-un-archivo.zip)** y descomprímelo.
2. Abre `web_en_un_archivo/Soliss-BM-Pozuelo.html` con doble clic.

En la misma carpeta están el dosier y la memoria del proyecto, en PDF y en Word.

## Autoría y derechos

Web hecha por el grupo Atlas (Rafa, Akil, José Félix y Darío) para el Club Balonmano Pozuelo de Calatrava.

- El escudo, las fotos, los carteles y los documentos son del club, y los logos, de cada patrocinador. No se pueden usar fuera de esta web sin su permiso.
- Los resultados y las clasificaciones son de la [Real Federación Española de Balonmano](https://resultadosbalonmano.isquad.es).
- Las tipografías, Barlow y Barlow Condensed, tienen licencia [SIL Open Font 1.1](tema/soliss-bm-pozuelo/assets/fonts/OFL-Barlow.txt).
