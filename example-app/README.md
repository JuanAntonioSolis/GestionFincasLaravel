# SISTEMA DE GESTIÓN DE FINCAS AGRÍCOLAS

## 🚀 Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/gestion-fincas.git
cd gestion-fincas
```

### 2. Instalar dependencias

```bash
# Dependencias PHP
composer install

# Dependencias JavaScript
npm install && npm run build
```

### 3. Configurar variables de entorno

```bash
# Copiar archivo de ejemplo
cp .env.example .env

# Generar clave de aplicación
php artisan key:generate
```
El archivo .env.example viene preparado para el funcionamiento, no es necesario configurarlo

### 4. Lanzar el contenedor bbdd_fincas
```
podman start bbdd_fincas
```

### 5. Ejecutar migraciones

```bash
# Ejecutar todas las migraciones
php artisan migrate
```

### 6. Ejecutar todos los seeders

```bash
php artisan db:seed
```

En caso necesario ejecutar seeders individuales

### 7. Arrancar la aplicación
```
php artisan serve --host=0.0.0.0 --port=8000
```

### 8. Acceder desde el navegador
http://52.87.236.55:8000

## Usuarios de prueba

Después de ejecutar los seeders, acceder con las siguientes credenciales:

### User 1
- **Email:** juan@gmail.com
- **Password:** 123456789

### User 1
- **Email:** martin@gmail.com
- **Password:** 123456789

## Funcionalidades

 

