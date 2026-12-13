# Surco Discos

Tienda online de discos de vinilo construida con Laravel 13, Inertia v3, Vue 3, TypeScript, Tailwind CSS 4 y Filament 5. Incluye catálogo filtrable, cuentas, cesta, checkout, pedidos y analíticas de todo el recorrido de compra.

## Funcionalidades

- **Catálogo:** 20 discos activos, con cinco géneros disponibles (Rock, Jazz, Pop, Hip hop y Electrónica). Búsqueda por álbum, artista, sello o descripción; filtros por género, formato, precio y disponibilidad; ordenación por novedad, precio o nombre.
- **Ficha del disco:** portada, artista, sello, año de publicación, formato, estado, precio y unidades disponibles.
- **Cuentas:** registro, verificación de correo, inicio y cierre de sesión, edición del perfil, gestión de seguridad y eliminación de cuenta.
- **Cesta:** asociada a la cuenta, con actualización de cantidades, eliminación de líneas y validación de stock antes de comprar.
- **Checkout:** datos de envío y resumen del pedido. El envío estándar cuesta 4,99 € y es gratuito a partir de 50 €. El pedido se crea como pendiente; no se procesa ningún pago online.
- **Pedidos:** historial y detalle de cada compra, con cancelación de pedidos pendientes o pagados y reposición automática del stock. Los estados (`pending`, `paid`, `shipped`, `delivered` y `cancelled`) se actualizan desde la administración junto con el transportista y el número de seguimiento.
- **Analíticas:** eventos asociados a sesión, usuario, disco y pedido durante las visitas, búsquedas, consultas de producto, cambios en la cesta, checkout, compras y gestión de la cuenta.
- **Errores:** registro de excepciones con el contexto de la petición.
- **Administración:** panel Filament en `/admin` con catálogo, pedidos, usuarios, eventos analíticos, estadísticas, embudo de conversión y errores.

## Tecnologías

| Área           | Tecnología                                       |
| -------------- | ------------------------------------------------ |
| Servidor       | Laravel 13, PHP 8.3+                             |
| Interfaz       | Inertia v3, Vue 3, TypeScript, Tailwind CSS 4    |
| Compilación    | Vite, Laravel Wayfinder                          |
| Autenticación  | Laravel Fortify                                  |
| Administración | Filament 5                                       |
| Base de datos  | SQLite por defecto (configurable en `.env`)      |
| Pruebas        | Pest 5                                           |

## Puesta en marcha

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

La aplicación queda disponible en [http://localhost:8000](http://localhost:8000). Si usas Laravel Herd, el dominio configurado para este proyecto es [https://analytics.test](https://analytics.test); en ese caso no hace falta ejecutar `php artisan serve`.

Si ya existe un `.env`, conserva su `APP_KEY` y revisa la conexión a la base de datos antes de migrar. `migrate:fresh` elimina las tablas existentes; en una instalación con datos que deban conservarse, ejecuta `php artisan migrate --seed` en su lugar. Ajusta `APP_URL` al dominio real, porque se utiliza para registrar las URLs de los eventos analíticos.

### Datos de demostración

El sembrado crea cinco géneros, 20 discos, pedidos, eventos analíticos y excepciones de ejemplo. Incluye dos cuentas de demostración:

| Cuenta                | Correo                    | Contraseña | Rol      |
| --------------------- | ------------------------- | ---------- | -------- |
| Administración        | `admin@admin.es`          | `admin`    | Admin    |
| Cliente               | `customer@novastore.test` | `password` | Cliente  |

La cuenta `admin@admin.es` con contraseña `admin` es la que da acceso a las analíticas y al resto del panel de administración. La cuenta de cliente conserva el dominio `novastore.test` por compatibilidad con los datos existentes.

El catálogo sembrado contiene únicamente discos actuales. Los productos heredados de versiones anteriores de la tienda (la antigua selección tecnológica y los vinilos retirados) se desactivan y no aparecen en la tienda, los pedidos ni las estadísticas. Una migración de datos reasigna cualquier referencia histórica a discos activos y recalcula los importes afectados.

### Acceso al panel

En el entorno `local`, cualquier usuario autenticado puede abrir Filament. En el resto de entornos se requiere `is_admin = true`. Para conceder acceso a una cuenta ya registrada:

```powershell
php artisan shop:make-admin correo@ejemplo.es
```

## Portadas de los discos

Las portadas se muestran mediante hotlink desde Cover Art Archive; no se descargan ni se guardan en el proyecto y no hace falta configurar una API ni un token. Las URL están asociadas a los discos en `ProductSeeder`. Los años y sellos se contrastaron con MusicBrainz, ya que Discogs bloquea la consulta anónima en este entorno; los lanzamientos sin sello registrado quedan sin ese dato. El formato LP, el estado, el precio y el stock son datos de la oferta de demostración. Las imágenes dependen de la disponibilidad del servicio y de los permisos de uso correspondientes.

## Eventos analíticos

Se registran los siguientes eventos:

| Grupo     | Eventos                                                                                                             |
| --------- | ------------------------------------------------------------------------------------------------------------------- |
| Navegación | `page.viewed`, `catalog.viewed`, `catalog.searched`                                                                |
| Producto  | `product.viewed`                                                                                                    |
| Cesta     | `cart.viewed`, `cart.item_added`, `cart.quantity_updated`, `cart.item_removed`                                      |
| Compra    | `checkout.started`, `order.placed`, `order.viewed`, `order.status_updated`, `order.cancelled`                        |
| Cuenta    | `user.registered`, `user.login`, `user.logout`, `user.updated`, `user.deleted`                                      |

Cada evento guarda la sesión, el usuario, el disco y/o el pedido cuando corresponde, además de metadatos como cantidades, precios, subtotales y estado del pedido. Las estadísticas solo contienen discos activos: el catálogo retirado no aparece en los rankings ni en los embudos.

## Cómo consultar las analíticas

1. Inicia la aplicación y abre `/admin` (por ejemplo, [https://analytics.test/admin](https://analytics.test/admin) o [http://localhost:8000/admin](http://localhost:8000/admin)).
2. Inicia sesión con el correo `admin@admin.es` y la contraseña `admin`.
3. En **Dashboard** y en **Analytics > Estadísticas y embudo** (`/admin/estadisticas`) revisa:
   - **La tienda de un vistazo:** discos publicados, cuentas de cliente, pedidos totales y unidades disponibles.
   - **Resumen del embudo de compra:** ventas, catálogo abierto, fichas de producto, añadidos a la cesta, checkouts iniciados, conversión a pedido y errores de las últimas 24 horas.
   - **Embudo completo de compra:** catálogo abierto, producto visto, cesta consultada, añadido a cesta, checkout iniciado y compra completada en los últimos 30 días.
   - **Actividad diaria de la tienda:** visitas, fichas de disco, cesta, checkouts, registros y pedidos de los últimos 14 días.
   - **Discos más consultados:** fichas con más visitas en los últimos 30 días, solo de discos activos.
   - **Pedidos por estado de envío:** distribución de los pedidos de los últimos 30 días.
   - **Embudo por producto:** seguimiento de cada disco desde la visita hasta la compra en los últimos 30 días.
4. En **Analytics > Recorrido de compra** consulta cada evento. Puedes buscar por evento, usuario, disco o pedido; filtrar por tipo de evento, disco y fechas; y abrir un registro para ver sus detalles. La tabla se actualiza automáticamente cada 10 segundos.
5. En **Monitoring > Errores** revisa las excepciones capturadas y abre un registro para consultar su contexto.

Los eventos se generan al usar la tienda: visitar el catálogo, buscar o abrir un disco, modificar la cesta, iniciar el checkout y realizar o consultar un pedido. Una instalación nueva con `--seed` también crea eventos de ejemplo; por eso, esos primeros resultados pueden no representar actividad real. El seeder de analíticas reemplaza los eventos existentes, así que ejecútalo solo en una base de datos de desarrollo cuando quieras volver a generar los datos de muestra.

## Pruebas y compilación

```powershell
php artisan test
npm run check
npm run types:check
npm run build
```

La suite incluye pruebas de tienda, cuentas, cesta, checkout, pedidos, analíticas, administración y una comprobación de que pedidos y eventos solo referencian discos que siguen a la venta. Estado actual: **54 pruebas y 258 aserciones**.
