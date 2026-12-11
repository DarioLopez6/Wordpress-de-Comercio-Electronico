# La web en un solo archivo

`Soliss-BM-Pozuelo.html` contiene la web entera en un solo archivo de unos 30 MB, con todas las páginas en español y en inglés.

- Se abre sin servidor y sin instalar nada.
- Cada página se ve con el diseño de ordenador, de tablet o de móvil, según el aparato.
- Funciona sin internet. Solo los enlaces a otras webs (redes sociales, federación…) necesitan conexión.

En la misma carpeta están el dosier y la memoria del proyecto, en PDF y en Word: `Dosier-Soliss-BM-Pozuelo` y `Memoria-Soliss-BM-Pozuelo`.

## Cómo abrirlo

| Aparato | Qué hacer |
|---|---|
| Ordenador (Windows o Mac) | Doble clic. Se abre en el navegador: Chrome, Edge, Safari o Firefox. |
| Android | Descargar el archivo y abrirlo con Chrome (o con el navegador del móvil). Si el móvil propone «Visor HTML» u otra vista previa, elegir Chrome. |
| iPhone y iPad | La vista previa de Archivos, WhatsApp o Mail no ejecuta JavaScript, así que solo muestra un aviso. En estos aparatos hace falta abrirlo desde una dirección web, es decir, alojarlo en algún sitio. |
| Google Drive | La vista previa de Drive enseña el código, no la web. Hay que descargarlo y abrirlo. |

Si el archivo se abre en una vista previa que no ejecuta JavaScript, aparece el escudo con un aviso: «Para ver la web, abre este archivo con un navegador…».

Tamaño: unos 30 MB. Se puede pasar por WhatsApp, Drive o memoria USB. Como adjunto de Gmail no cabe, porque el límite es 25 MB.

## Qué funciona

- La navegación entre páginas en los dos idiomas, incluidos los botones atrás y adelante del navegador.
- El buscador, que da los mismos resultados que la web, con sus grupos y la paginación de noticias.
- La tienda:
  - catálogo y fichas;
  - tallas y el mensaje «Elige primero tu talla»;
  - selector de provincia.
- El modo oscuro y el aviso de cookies, que es el de Complianz, como en la web, con sus ajustes en la política de cookies. La elección se recuerda al cambiar de página.
- Los menús y el zoom de fotos.
- Los documentos PDF y los calendarios (.ics) de cada partido.
- «Suscribirme», en el calendario, abre la app de correo con un mensaje nuevo que solo lleva el asunto. Sin servidor no hay calendario al que suscribirse; en la web con servidor, ese botón abre la app de calendario.

## Qué no funciona

Comprar, enviar formularios, compartir y copiar enlaces. Al pulsarlos sale el aviso de la propia web, igual que cuando algo aún no está disponible.

## Volver a generarlo

El archivo es una copia de cómo se ve la web local en ese momento. Si cambia la web, hay que volver a generarlo.

1. Encender XAMPP: Apache, y MariaDB en el puerto 3307.
2. Mover la carpeta `cache` a una copia de seguridad, para empezar sin ella. El paso `recursos` aprovecha lo que ya está descargado, así que con la caché vieja se podría colar una foto o un estilo antiguo.
3. Desde esta carpeta, ejecutar:

```powershell
C:\xampp\php\php.exe generar.php
```

Sin argumento hace todos los pasos. También se puede lanzar uno solo:

| Paso | Qué hace |
|---|---|
| `rastrear` | Recorre la web local y guarda cada página en `cache/paginas`. |
| `recursos` | Descarga los estilos, scripts, fuentes, imágenes y documentos que usan las páginas. |
| `imagenes` | Reduce las imágenes y las pasa a WebP, en `cache/opt`. |
| `busqueda` | Saca de WordPress lo que usa el buscador y lo guarda en `cache/busqueda.json`. |
| `montar` | Junta todo en `Soliss-BM-Pozuelo.html`. |
| `todo` | Todos los pasos seguidos. |

## Qué hay en la carpeta

- `generar.php`: el generador.
- `visor.js`: el código que va dentro del archivo y muestra cada página.
- `herramientas/`: comprobaciones. Se lanzan con `C:\xampp\php\php.exe herramientas\<script>`.

  | Script | Para qué sirve |
  |---|---|
  | `revisar.php` | Lista los enlaces que en el archivo muestran el aviso de «no disponible», y los que aún llevan la dirección local. |
  | `contexto.php palabra [palabra…]` | Dice dónde aparece cada palabra dentro de los datos del archivo. Sirve para comprobar que no queda nada que no deba ir. |
  | `busca_real.php palabra [en]` | Saca los resultados del buscador de la web local, para compararlos con los del archivo. |
  | `exporta_busqueda.php` | Lo usa el paso `busqueda`. Si cambia `soliss_search()` en el tema, hay que cambiar también su lista de secciones. |

- `cache/`: lo descargado y procesado. Se rehace al generar.
- `Dosier-Soliss-BM-Pozuelo.pdf` y `.docx`, `Memoria-Soliss-BM-Pozuelo.pdf` y `.docx`: copias del dosier y de la memoria del proyecto, en PDF y en Word editable. Los originales, y cómo se vuelven a generar, están en `C:\xampp\documentacion`; si se regeneran, hay que copiarlos otra vez aquí.
