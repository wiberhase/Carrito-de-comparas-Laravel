# Carrito de compras · Tienda en línea con Laravel

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat&logo=laravel&logoColor=white) ![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white) ![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?style=flat&logo=alpinedotjs&logoColor=black) ![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat&logo=vite&logoColor=white) ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white)

Tienda en línea con **carrito de compras, checkout y paneles por rol**, desarrollada con **Laravel**, **Blade** y **Alpine.js**.

## Flujo por rol

```mermaid
flowchart LR
  CL["Cliente"] --> CAT["Catálogo"] --> CAR["Carrito"] --> CH["Checkout"] --> PED["Pedido"]
  VE["Vendedor"] -->|"alta y edición"| PROD["Productos con imágenes"]
  PROD --> CAT
  OP["Operador"] -->|"seguimiento"| PED
  AD["Administrador"] -->|"gestiona"| GEN["Usuarios y productos"]
```

## Funciones

**Cliente**
- Registro e inicio de sesión
- Catálogo y detalle de productos
- Carrito: agregar, cambiar cantidad y quitar productos
- Opción de “comprar ahora”
- Checkout y confirmación del pedido

**Vendedor**
- Panel propio
- Alta, edición y baja de sus productos, con imágenes

**Operador**
- Seguimiento de los pedidos

**Administrador**
- Panel general
- Gestión de usuarios y productos

## Tecnologías

- PHP + Laravel (MVC, Eloquent, migraciones)
- Blade + Alpine.js + Vite
- MySQL

## Cómo ejecutarlo

```bash
composer install
npm install && npm run build
cp .env.example .env        # configura la base de datos
php artisan key:generate
php artisan migrate
php artisan serve
```

## Autor

**José Francisco Torres Blanquel** · Estudiante de Ingeniería en TI (UPVT) · [Portafolio](https://wiberhase.github.io) · [LinkedIn](https://www.linkedin.com/in/josefranciscotorresblanquel/)
