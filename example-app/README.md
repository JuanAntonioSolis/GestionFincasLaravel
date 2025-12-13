# SISTEMA DE GESTIÓN DE FINCAS AGRÍCOLAS

## 🚀 Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/JuanAntonioSolis/GestionFincasLaravel.git
cd example-app
```

### 2. Lanzar el contenedor bbdd_fincas
```
podman start bbdd_fincas
```

### 3. Instalar dependencias

```bash
# Dependencias PHP
composer install

# Dependencias JavaScript
npm install && npm run build
```

### 4. Configurar variables de entorno

```bash
# Copiar archivo de ejemplo
cp .env.example .env

# Generar clave de aplicación
php artisan key:generate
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

## Esto pasos anteriores están listos, no hace falta ejecutarlos

# 7. Arrancar la aplicación
```
php artisan serve --host=0.0.0.0 --port=8000
```

### 8. Acceder desde el navegador
http://52.87.236.55:8000
Escribir la ip pública generada 

## Usuarios de prueba

Aquí he tenido un problema que me tiene loco  
No he conseguido hacer esto, llevo toda la tarde :(  
No me migra los usuarios porque no tengo seeder, y no he conseguido hacerlos bien.   
Además al registrar usuarios no me coge las ids bien, y no muestra las fincas ni nada  
Te adjunto un vídeo de la app funcionando en local... lo siento  
La app está desplegada en EC2 pero sin usuarios, los demás datos si los tiene  
Por si acaso, aquí hay algunos usuarios:

### User 1
- **Email:** juan@gmail.com
- **Password:** juananjuanan

### User 2
- **Email:** vera@gmail.com
- **Password:** veravera

## Funcionalidades
 - Ver las fincas del usuario autenticado
 - Crear una nueva finca
 - Ver en detalle la finca con sus parcelas
 - Eliminar y editar fincas
 - Editar, eliminar y añadir parcelas
 - Ver catálogo completo de tipos de cultivo



 

