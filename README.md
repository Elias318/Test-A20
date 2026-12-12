# Reusable base for WooCommerce stores (Northline)

Storefront child theme, plus workflow documentation, to set up similar client sites without starting from scratch.

## Structure

```
wp-content/themes/storefront-child-northline/   Child theme (styles, accessibility, analytics)
  style.css            Color variables and styles
  functions.php        Loads the files in /inc
  inc/enqueue.php      Style loading
  inc/analytics.php    Google Analytics 4 (ID via constant, production only)
docs/plugins.md        Base plugins and what each one is for
docs/workflow.md       Local, staging, production workflow
wp-config-sample.php   Constants to define in each environment
```

## Installing on a new site

1. Install WordPress, WooCommerce and the Storefront theme (parent theme).
2. Copy `wp-content/themes/storefront-child-northline/` to `wp-content/themes/` and activate it.
3. Install the plugins listed in `docs/plugins.md`.
4. Add the constants from `wp-config-sample.php` to `wp-config.php`, with the values for that site.

## Security

There are no credentials or keys in this repository. The analytics ID and the payment keys are set in each environment.