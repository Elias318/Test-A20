# Base reutilizable para tiendas WooCommerce (Northline)

Tema hijo de Storefront, mas documentacion del flujo de trabajo, para armar sitios de clientes parecidos sin empezar de cero.

## Estructura

```
wp-content/themes/storefront-child-northline/   Tema hijo (estilos, accesibilidad, analitica)
  style.css            Variables de color y estilos
  functions.php        Carga los archivos de /inc
  inc/enqueue.php      Carga de estilos
  inc/analytics.php    Google Analytics 4 (ID por constante, solo en produccion)
docs/plugins.md        Plugins base y para que sirve cada uno
docs/workflow.md       Flujo local, staging, produccion
wp-config-sample.php   Constantes que hay que definir en cada entorno
```

## Instalacion en un sitio nuevo

1. Instalar WordPress, WooCommerce y el tema Storefront (tema padre).
2. Copiar `wp-content/themes/storefront-child-northline/` a `wp-content/themes/` y activarlo.
3. Instalar los plugins de `docs/plugins.md`.
4. Agregar al `wp-config.php` las constantes de `wp-config-sample.php` con los valores del sitio.

## Seguridad

No hay credenciales ni claves en este repositorio. El ID de analitica y las claves de pago se cargan en cada entorno.
