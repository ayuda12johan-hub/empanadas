# 🥟 POS Empanadas — Sistema de Punto de Venta

Sistema web desarrollado en **Laravel 11** para la venta de empanadas y papas rellenas.

---

## 🚀 Puesta en marcha en GitHub Codespaces

### Paso 1 — Instalar dependencias
```bash
composer install
```

### Paso 2 — Configurar el entorno
```bash
cp .env.example .env
php artisan key:generate
```

### Paso 3 — Crear la base de datos y cargar datos iniciales
```bash
touch database/database.sqlite
php artisan migrate --seed
```

### Paso 4 — (Solo en Codespaces) Configurar la URL
1. Inicia el servidor (Paso 5) para que aparezca el puerto.
2. Ve a la pestaña **Puertos** → copia la URL del puerto 8000.
3. Edita el `.env`:
```env
APP_URL=https://TU-URL-CODESPACE.app.github.dev
SESSION_SECURE_COOKIE=true
```

### Paso 5 — Iniciar el servidor
```bash
php artisan config:clear
php artisan cache:clear
php -d xdebug.mode=off artisan serve --host=0.0.0.0 --port=8000
```

### Paso 6 — Hacer el puerto público
En la pestaña **Puertos** → clic derecho en el puerto 8000 → **Port Visibility → Public**

---

## 🌐 Rutas del sistema

| Ruta | Descripción |
|------|-------------|
| `/pos` | Punto de venta |
| `/admin/productos` | CRUD de productos |
| `/admin/clientes` | CRUD de clientes |
| `/admin/informes` | Informes con gráficas |

---

## 🏗️ Estructura del proyecto

```
app/
  Http/Controllers/
    PosController.php              ← Lógica del POS
    Admin/
      ProductoController.php       ← CRUD productos
      ClienteController.php        ← CRUD clientes
      InformeController.php        ← Informes de ventas
  Models/
    Producto.php
    Cliente.php
    Venta.php
    DetalleVenta.php
database/
  migrations/                     ← Estructura de tablas
  seeders/DatabaseSeeder.php      ← Datos iniciales
resources/views/
  layouts/app.blade.php           ← Layout principal
  pos/index.blade.php             ← Interfaz POS
  admin/
    productos/                    ← Vistas CRUD productos
    clientes/                     ← Vistas CRUD clientes
    informes/index.blade.php      ← Dashboard de informes
routes/web.php                    ← Todas las rutas
```

---

## 📦 Modelo de datos

```
clientes        → id, tipo_documento, numero_documento, nombre, direccion, ciudad, telefono
productos       → id, nombre, tipo, precio, activo
ventas          → id, cliente_id (null = mostrador), total, fecha_venta
detalle_ventas  → id, venta_id, producto_id, cantidad, precio_unitario, subtotal
```

---

## 🔑 Reglas de negocio implementadas

- **Cliente de mostrador**: no requiere datos, se usa por defecto en cada venta.
- **Un producto no se puede eliminar** si ya tiene ventas registradas.
- **Un cliente no se puede eliminar** si tiene compras registradas.
- **Múltiples productos por venta**: el carrito permite agregar varios ítems.
- **Precios guardados en el detalle**: el precio queda registrado al momento de la venta.

---

*Desarrollado con Laravel 11 + SQLite | Guía creada con Claude - Anthropic*
