# Torneos Deportivos UDH

Este proyecto es una plataforma de gestión de torneos deportivos con sistema de roles (Organizador y Participante). A continuación, se detallan los pasos para ejecutar el proyecto en un entorno local por primera vez.

## Requisitos Previos
Asegúrate de tener instalado en tu sistema:
- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL o MariaDB

## Pasos para la Instalación

**1. Clonar el repositorio y entrar a la carpeta del proyecto**
```bash
git clone <URL_DEL_REPOSITORIO>
cd torneos-depor
```

**2. Instalar dependencias de PHP (Laravel)**
```bash
composer install
```

**3. Instalar dependencias de Node (Frontend, Bootstrap, Vite)**
```bash
npm install
```

**4. Configurar el archivo de entorno**
Copia el archivo de ejemplo para crear tu propio archivo `.env`.
```bash
cp .env.example .env
```

**5. Generar la clave de la aplicación**
```bash
php artisan key:generate
```

**6. Configurar la base de datos**
Abre el archivo `.env` recién creado en tu editor de código y configura tus credenciales de base de datos MySQL:

**7. Ejecutar las migraciones**
Crea las tablas en la base de datos. Si tienes seeders configurados, añade `--seed` al final.
```bash
php artisan migrate
```

**8. Compilar los archivos del frontend**
Genera los archivos CSS y JS optimizados para que la interfaz cargue correctamente.
```bash
npm run build
```

**9. Iniciar el servidor local**
```bash
php artisan serve
```
El proyecto estará disponible en: [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## Credenciales de Prueba

Para probar el sistema de roles, puedes iniciar sesión con las siguientes cuentas predeterminadas:

### Rol: Organizador
- **Email:** `admin@gmail.com`
- **Contraseña:** `123456789`

### Rol: Participante
- **Email:** `participante@gmail.com`
- **Contraseña:** `123456789`