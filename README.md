# 📝 Sistema de Gestión de Tareas (Prueba Técnica)

Aplicación web desarrollada con **Laravel 11** para la gestión eficiente de tareas personales. Incluye autenticación, notificaciones automáticas por correo y generación de datos de prueba.

## 🚀 Requisitos previos
- PHP >= 8.2
- Composer
- SQLite (o MySQL)

## 🛠️ Tecnologías utilizadas
- **Laravel 11** (Framework PHP)
- **Laravel Breeze** (Autenticación)
- **SQLite** (Base de Datos)
- **Tailwind CSS** (Estilos)
- **Mailtrap** (Pruebas de Email)

## 🛠️ Instalación y Configuración

1. **Clonar el proyecto:**
   ```bash
   git clone https://github.com/carlosbotero22/Gesti-n-tareas-Prueba-T-cnica-.git
   cd Gesti-n-tareas-Prueba-T-cnica-


2. **Instalar dependencias:**
   ```bash
   composer install
   npm install && npm run build


3. **Configurar y Ejecutar:**

   cp .env.example .env && php artisan key:generate

   Configurar Mailtrap en el .env.

   php artisan migrate:fresh --seed

   php artisan serve


🔑 **Acceso de Prueba**

   Usuario: test@example.com
   Password: password