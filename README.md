# Sistema de Gestión de Restaurante

Proyecto de ejemplo con roles y permisos usando PHP, MySQL, Bootstrap 5 y JavaScript.

## Estructura
- `index.php` - redirige al panel principal.
- `login.php` / `logout.php` - inicio y cierre de sesión.
- `dashboard.php` - panel principal según rol.
- `menu.php` - muestra el menú y permite crear pedidos.
- `orders.php` - lista y gestiona órdenes según rol.
- `admin.php` - panel administrativo para administrar platos y ver usuarios.
- `includes/` - conexión de base de datos, autenticación y plantillas comunes.
- `sql/init.sql` - script para crear la base de datos y datos de ejemplo.

## Usuarios de prueba
- Administrador: `admin@restaurant.local` / `admin123`
- Chef: `chef@restaurant.local` / `chef123`
- Camarero: `waiter@restaurant.local` / `waiter123`
- Cliente: `client@restaurant.local` / `client123`

## Instalar
1. Copia el proyecto en `c:\xampp\htdocs\tarea`.
2. Abre `http://localhost/phpmyadmin`.
3. Importa `sql/init.sql`.
4. Abre `http://localhost/tarea/login.php`.

## Notas
- El ejemplo usa contraseñas en texto plano para facilitar la prueba. En un proyecto real, actualice el sistema para usar `password_hash` y `password_verify`.
- Ajusta los datos de conexión en `includes/db.php` si usas otro usuario/contraseña de MySQL.
