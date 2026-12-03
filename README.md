# Carrito de compras · Tienda en línea con Laravel

Tienda en línea con **carrito de compras, checkout y paneles por rol**, desarrollada con **Laravel**, **Blade** y **Alpine.js**.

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
