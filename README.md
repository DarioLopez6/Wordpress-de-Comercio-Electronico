<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="docs/img/escudo-fondo-oscuro.png">
    <img src="docs/img/escudo.png" width="110" alt="Escudo del Club Balonmano Pozuelo de Calatrava">
  </picture>
</p>

<h1 align="center">Soliss BM Pozuelo, en un solo archivo</h1>

<p align="center">
  La web entera del Club Balonmano Pozuelo de Calatrava en un HTML que se abre con doble clic.<br>
  Sin servidor, sin instalar nada y sin internet.
</p>

<p align="center">
  <a href="../../archive/refs/heads/web-en-un-archivo.zip"><b>Descargar</b></a> ·
  <a href="#cómo-se-abre">Cómo se abre</a> ·
  <a href="#qué-funciona-y-qué-no">Qué funciona y qué no</a> ·
  <a href="../../tree/main">El tema y la guía de instalación</a>
</p>

<p align="center">
  <img src="docs/img/web-portada.jpg" width="100%" alt="Portada de la web: foto del equipo, lema «Orgullo espartano, nunca rendirse» y próximo partido">
</p>

## Qué hay en esta rama

Todo está en la carpeta [`web_en_un_archivo`](web_en_un_archivo):

| Archivo | Qué es |
|---|---|
| `Soliss-BM-Pozuelo.html` | La web entera, en español y en inglés. Es una copia del 11 de diciembre de 2026, con el tema 1.12.8 |
| `Dosier-Soliss-BM-Pozuelo` | El dosier del proyecto, en PDF y en Word |
| `Memoria-Soliss-BM-Pozuelo` | La memoria del proyecto, en PDF y en Word |
| `generar.php`, `visor.js` y `herramientas/` | Con lo que se genera el archivo. Lo explica [su README](web_en_un_archivo/README.md) |

Para montar la web de verdad en un WordPress, con su tienda y su panel, sigue la guía de la rama [`main`](../../tree/main).

## Cómo se abre

1. **[Descarga esta rama en un zip](../../archive/refs/heads/web-en-un-archivo.zip)** y descomprímelo.
2. Entra en `web_en_un_archivo` y abre `Soliss-BM-Pozuelo.html`.

| Aparato | Qué hacer |
|---|---|
| Ordenador (Windows o Mac) | Doble clic. Se abre en el navegador: Chrome, Edge, Safari o Firefox |
| Android | Abrirlo con Chrome o con el navegador del móvil. Si el móvil propone «Visor HTML» u otra vista previa, elegir Chrome |
| iPhone y iPad | La vista previa de Archivos, WhatsApp o Mail no ejecuta JavaScript y solo muestra un aviso. Hace falta abrirlo desde una dirección web, es decir, alojarlo en algún sitio |

Cada página se ve con el diseño de ordenador, de tablet o de móvil, según el aparato. Solo los enlaces a otras webs, como las redes sociales o la Federación, necesitan conexión.

## Qué funciona y qué no

**Funciona:**

- La navegación en los dos idiomas, con los botones atrás y adelante del navegador.
- El buscador, con los mismos resultados que la web.
- El catálogo de la tienda y sus fichas, con las tallas y el selector de provincia.
- El modo oscuro, los menús, el zoom de las fotos y el aviso de cookies.
- Los documentos PDF y los calendarios (`.ics`) de cada partido.
- «Suscribirme», en el calendario, abre la app de correo con un mensaje nuevo. Sin servidor no hay calendario al que suscribirse; en la web instalada, ese botón abre la app de calendario.

**No funciona,** porque necesita un servidor: comprar, enviar formularios, compartir y copiar enlaces. Al pulsarlos sale un aviso, igual que en la web cuando algo aún no está disponible.

## Autoría y derechos

Web hecha por el grupo Atlas (Rafa, Akil, José Félix y Darío) para el Club Balonmano Pozuelo de Calatrava. El escudo, las fotos, los carteles y los documentos son del club, y los logos, de cada patrocinador. No se pueden usar fuera de esta web sin su permiso.
