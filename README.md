# Sistema de Pedidos - Papelería

Este es un sistema de gestión de pedidos para una papelería, construido con Laravel. Permite a los usuarios realizar pedidos de productos escolares y de oficina, y a los administradores gestionar el estado de los mismos.

## 🎥 Presentación del Proyecto

Puedes ver una demostración en video del funcionamiento del proyecto y sus características principales en el siguiente enlace:

[👉 Ver presentación en Loom](https://www.loom.com/share/db87803270ee424a90db2f1f76515c33)

## Características Principales

- **Gestión de Pedidos:** Los usuarios autenticados pueden seleccionar productos (lápices, cuadernos, bolígrafos, etc.), indicar las cantidades y enviar sus solicitudes.
- **Panel de Administrador:** Los administradores pueden visualizar todos los pedidos del sistema y actualizar su estado (pendiente, en proceso, completado, cancelado).
- **Notificaciones Automáticas:** Los usuarios son notificados automáticamente cuando el administrador cambia el estado de su pedido.
- **Restricción de Días (Middleware):** Por defecto, las solicitudes de pedidos solo están habilitadas los días lunes.
- **Apertura de Emergencia:** El administrador cuenta con una configuración para habilitar la creación de pedidos en días distintos al lunes en caso de ser necesario.

## Tecnologías utilizadas
- **Backend:** PHP, Laravel
- **Frontend:** Laravel Blade (Motor de plantillas), Alpine.js, HTML/CSS
- **Base de Datos:** MySQL / SQLite (dependiendo del entorno de desarrollo)
- **Gestores de Paquetes:** Composer (dependencias de PHP), NPM (dependencias de Node.js)
- **Testing / Mocking:** FakerPHP (generación de datos falsos para pruebas)