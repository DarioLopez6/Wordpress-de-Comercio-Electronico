# Tema «Soliss BM Pozuelo»

Tema de WordPress de la web del Club Balonmano Pozuelo de Calatrava (#MareaEspartana). Versión 1.12.8.

Para montar la web completa, con la tienda, el calendario, el inglés y el formulario, sigue la [guía del repositorio](https://github.com/DarioLopez6/Wordpress-de-Comercio-Electronico#readme). Este archivo explica cómo está hecho el tema por dentro y dónde se cambia cada cosa.

## Qué hay en cada carpeta

| Archivo o carpeta | Qué contiene |
|---|---|
| `front-page.php` y `page-*.php` | Una plantilla por página: portada, El club, Equipos, Calendario, Socios, Contacto… |
| `home.php`, `archive.php`, `single.php`, `search.php` | Noticias, sus categorías, cada noticia y el buscador |
| `woocommerce.php` y `woocommerce/` | El catálogo y la ficha de producto |
| `inc/` | Los módulos del tema, uno por tema (ver la tabla siguiente) |
| `data/` | Los datos del club, en archivos JSON que se editan con cualquier editor de texto |
| `assets/` | Estilos, JavaScript, tipografías, fotos, documentos en PDF y productos digitales |

## Módulos de `inc/`

| Módulo | Qué hace |
|---|---|
| `setup.php`, `setup8.php`, `setup11.php` | Crean las páginas y el contenido inicial al activar el tema |
| `settings.php` | La pantalla **Ajustes → Soliss BM Pozuelo** |
| `data.php` | Lee los datos de `data/` y escribe bien los nombres y los escudos de los equipos |
| `rfebm.php` | Partidos, resultados y clasificaciones de la RFEBM |
| `ics.php` | Los partidos en formato de calendario (`.ics`), de uno en uno o la temporada entera |
| `eventos.php` | Los eventos de The Events Calendar con el diseño de la web |
| `galeria.php`, `social.php` | Fotos, carteles y vídeos; «me gusta» y compartir |
| `tienda.php`, `woo.php` | Portada de la tienda, tarjetas con tallas y precio de socio, y envío agrupado |
| `perso.php` | Nombre y número en las camisetas, con vista previa |
| `pago.php` | La caja según lo que se compra: recogida, envío agrupado o producto digital |
| `legal.php`, `devoluciones.php` | Textos legales en borrador; devoluciones y desistimiento |
| `ingles.php` | La web en inglés, junto con TranslatePress |
| `seo.php`, `indexacion.php` | Títulos, descripciones, imagen al compartir, datos del club, canonical, sitemap y `robots.txt` |
| `seguridad.php` | El público solo lee: sin comentarios, sin registro y sin XML-RPC |

## Dónde se cambia cada cosa

| Qué | Dónde |
|---|---|
| Noticias | Panel → Entradas |
| Enlaces de Cluber, contacto, redes y datos de la RFEBM | Panel → Ajustes → Soliss BM Pozuelo |
| Plantilla, cuerpo técnico, altas y bajas | `data/jugadoras.json`, `data/staff.json` y `data/movimientos.json` |
| Plantillas de Limobel y del filial | `data/plantilla-masculino.json` y `data/plantilla-filial.json` |
| Patrocinadores (logos y enlaces) | `data/patrocinadores.json` y `assets/img/patrocinadores/` |
| Categorías de patrocinio | `data/patrocinio.json` |
| Precio de cada producto y existencias | Panel → Productos |
| Precio de socio, tallas, sección y texto de cada prenda | `data/productos.json` y `data/tallas.json` |
| Niveles de «Apoya a la cantera» | Panel → Productos (se crearon con `data/apoyo.json`) |
| Eventos del club | Panel → Eventos. Los de ejemplo se quitan todos a la vez en Ajustes → Soliss BM Pozuelo |
| Vídeos de «Redes y blog» | `data/videos.json` y su miniatura en `assets/img/videos/<id>.jpg` |
| Cuotas de socio | `data/cuotas.json` |
| Carteles de partido | `assets/img/carteles/` y la lista de `page-primera.php`, `page-masculino.php` y `page-filial.php` |
| Historia, logros, junta y organigrama | `data/club.json` |
| Horarios de la escuela | `data/escuela.json` |
| Fotos de las páginas | `assets/img/fotos/` (su `LEEME.txt` explica los nombres) |
| Textos y diseño de cada página | `front-page.php`, `page-*.php` y `assets/css/app.css`; móvil y tablet, en `assets/css/movil.css` |
| Enlaces del pie | La lista `$soliss_pie` de `footer.php` |
| Textos legales | Panel → Páginas |
| Devoluciones en la ficha, la caja y los correos de la tienda | `inc/devoluciones.php` |
| Aviso de cookies | Panel → Complianz. Sin Complianz, el tema muestra el suyo |
| Textos en inglés | Editor de TranslatePress o `data/en.json` |
| Título y descripción para buscadores | `inc/seo.php`. En una página, noticia, producto o evento, los campos personalizados `titulo_seo` y `descripcion_seo` |
| Qué guardan los buscadores | `inc/indexacion.php` |

## Resultados y calendario

Los resultados, el calendario y la clasificación se leen de la web oficial de la RFEBM (resultadosbalonmano.isquad.es), se guardan 15 minutos y se muestran con el diseño del club. Si la RFEBM no responde, sale la última copia y, si no la hay, la página oficial incrustada.

Al empezar una temporada nueva se cambian los números de la competición en **Ajustes → Soliss BM Pozuelo**. Desde ahí también se actualizan los datos al momento y se comprueba la conexión.

## Inglés

- `data/en.json` guarda las frases como «español»: «inglés». Cuando cambia, se carga en TranslatePress la siguiente vez que un administrador entra en el panel.
- Lo que se corrige en el editor de TranslatePress manda y no se pisa.
- Si cambia un texto en español, su traducción deja de coincidir: hay que traducir el nuevo. Las noticias nuevas salen en español en `/en/` hasta que se traducen.

## Ordenador, móvil y tablet

El ordenador usa `app.css`. El móvil y la tablet tienen un diseño propio en `movil.css`: `header.php` pone en la página la clase `dv-m` (móvil) o `dv-t` (tablet), y todo ese diseño cuelga de ellas.
