# Flujo de trabajo: local, staging, produccion

| Etapa | Que se hace | Como pasa a la siguiente |
|---|---|---|
| Local (LocalWP) | Se desarrolla y se prueba el cambio en una rama propia | `git push` de la rama y revision del cambio (pull request) |
| Staging | Copia del sitio con pagos en modo prueba: compra completa, Lighthouse, teclado y lector de pantalla | Pasa si todas las pruebas salen bien y el cliente aprueba |
| Produccion | Se despliega la rama `main` luego de un respaldo del sitio y de la base de datos | Si algo falla se vuelve a la version anterior con `git revert` y el respaldo |

Reglas:
- Un arreglo se hace una sola vez en este repositorio y llega a todos los sitios actualizando el tema hijo.
- La base de datos y los archivos subidos no viajan por Git: se migran con un plugin de migracion o con respaldos.
- `wp-config.php` es distinto en cada entorno y nunca se sube.
