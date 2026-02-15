# Mi Perfil - Proyecto Laravel

## Descripción del Proyecto
Este proyecto consiste en una aplicación web desarrollada bajo el framework Laravel. Su propósito es presentar un portafolio profesional interactivo que incluye información personal, intereses, habilidades técnicas y metas a futuro.

El desarrollo sigue la arquitectura MVC (Modelo-Vista-Controlador), implementando el sistema de plantillas Blade. Para el diseño de la interfaz, se ha utilizado una **estrategia híbrida**: integración de **Tailwind CSS** (vía CDN) para la maquetación responsiva y utilidades rápidas, combinada con **CSS personalizado** para ajustes específicos de identidad visual.

## Requisitos del Sistema
Para ejecutar este proyecto correctamente, asegúrese de contar con:

* **PHP:** Versión 8.1 o superior.
* **Composer:** Gestor de dependencias para PHP.
* **Git:** Sistema de control de versiones.
* **Servidor Local:** XAMPP, Laragon o el servidor integrado de Laravel.
* **Conexión a Internet:** Necesaria para cargar los estilos de Tailwind vía CDN.

## Instrucciones de Instalación

1.  **Clonar el repositorio:**
    ```bash
    git clone [https://github.com/TU_USUARIO/mi-perfil-laravel.git](https://github.com/TU_USUARIO/mi-perfil-laravel.git)
    ```

2.  **Navegar al directorio:**
    ```bash
    cd mi-perfil-laravel
    ```

3.  **Instalar dependencias:**
    ```bash
    composer install
    ```

4.  **Configurar entorno:**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

## Ejecución del Proyecto

Inicie el servidor de desarrollo local:

```bash
php artisan serve

Acceda a la aplicación en: http://localhost:8000
```