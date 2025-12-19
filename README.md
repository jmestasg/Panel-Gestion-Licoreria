
# Sistema de Gestión de Licorería – Qué Pasó Ayer?

Proyecto desarrollado en Laravel con autenticación para la gestión de una licorería.


## Descripción
El sistema permite administrar los procesos principales de una licorería, incluyendo el control de productos, categorías, clientes, inventario y ventas, además de mostrar métricas relevantes en un dashboard.


## Funcionalidades
- Autenticación de usuarios (Laravel Breeze)
- Registro e inicio de sesión
- Dashboard de ventas
- Gestión de clientes
- Gestión de productos
- Categorías
- Inventario
- Facturación
- Reportes


## Autenticación
El sistema utiliza Laravel Breeze.
El usuario puede registrarse y luego iniciar sesión.


## Requisitos
- PHP >= 8.1
- Composer
- MySQL


## Instalación
1. Clonar el repositorio
   
    git clone https://github.com/jmestasg/Panel-Gestion-Licoreria.git

3. Ingresar al directorio del proyecto

    cd Panel-Gestion-Licoreria

4. Instalar dependencias de PHP
   
    composer install
    
5. Copiar el archivo de entorno
   
    cp .env.example .env

6. Generar la clave de la aplicación

    php artisan key:generate

7. Configurar la base de datos en el archivo .env

    DB_DATABASE=licoreria
    DB_USERNAME=root
    DB_PASSWORD=

8. Ejecutar migraciones

    php artisan migrate

9. Ejecutar el servidor de desarrollo

    php artisan serve

10. Acceder al sistema desde el navegador

    http://127.0.0.1:8000


## Uso del Sistema

1. Registrarse como nuevo usuario.
2. Iniciar sesión.
3. Acceder al dashboard.
4. Registrar categorías, productos y clientes.
5. Realizar ventas y visualizar reportes.


## Datos de Prueba

El sistema no incluye datos precargados.
Los productos, clientes y ventas pueden ser registrados manualmente desde la interfaz del sistema.


## Integrantes del Grupo

1. Mestas Gamarra Jennifer Diana
2. Torreblanca Huamani Jimena Anyela
3. Morocco Quispe Sergio Daniel
4. Quempes Mendoza Bryan Helio


## Tecnologías Utilizadas

 - Laravel
 - Laravel Breeze
 - PHP
 - MySQL
 - Blade
 - Bootstrap 


## Licencia
Proyecto académico desarrollado con fines educativos.
