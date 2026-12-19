# Cómo se genera la web en un solo archivo

`Soliss-BM-Pozuelo.html` es una copia de cómo se ve la web en el momento de generarla. Si la web cambia, hay que volver a generarlo. Para abrirlo, mira el [README de la rama](../README.md).

## Antes de empezar

Hace falta la web instalada y en marcha en XAMPP, en `http://localhost/wordpress`. La guía para instalarla está en la rama [`main`](../../../tree/main). Si tu web está en otra dirección, cámbiala en `generar.php` y en los archivos de `herramientas/`.

## Generarlo

1. Si existe la carpeta `cache`, quítala de en medio. El paso `recursos` aprovecha lo que ya está descargado, y con la caché vieja se podría colar una foto o un estilo antiguo.
2. Desde esta carpeta, ejecuta:

```powershell
C:\xampp\php\php.exe generar.php
```

Sin argumento hace todos los pasos. También se puede lanzar uno solo:

| Paso | Qué hace |
|---|---|
| `rastrear` | Recorre la web y guarda cada página en `cache/paginas` |
| `recursos` | Descarga los estilos, scripts, fuentes, imágenes y documentos que usan las páginas |
| `imagenes` | Reduce las imágenes y las pasa a WebP, en `cache/opt` |
| `busqueda` | Saca de WordPress lo que usa el buscador y lo guarda en `cache/busqueda.json` |
| `montar` | Junta todo en `Soliss-BM-Pozuelo.html` |
| `todo` | Todos los pasos seguidos |

## Qué hay en la carpeta

- `generar.php`: el generador.
- `visor.js`: el código que va dentro del archivo y muestra cada página.
- `herramientas/`: comprobaciones. Se lanzan con `C:\xampp\php\php.exe herramientas\<script>`.

  | Script | Para qué sirve |
  |---|---|
  | `revisar.php` | Lista los enlaces que en el archivo muestran el aviso de «no disponible», y los que aún llevan la dirección local |
  | `contexto.php palabra [palabra…]` | Dice dónde aparece cada palabra dentro de los datos del archivo. Sirve para comprobar que no queda nada que no deba ir |
  | `busca_real.php palabra [en]` | Saca los resultados del buscador de la web, para compararlos con los del archivo |
  | `exporta_busqueda.php` | Lo usa el paso `busqueda`. Si cambia `soliss_search()` en el tema, hay que cambiar también su lista de secciones |

- `cache/`: lo descargado y procesado. Se rehace al generar y no se sube al repositorio.
- `Dosier-Soliss-BM-Pozuelo` y `Memoria-Soliss-BM-Pozuelo`: el dosier y la memoria del proyecto, en PDF y en Word.
