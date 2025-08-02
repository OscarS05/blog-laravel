# 🗨️ Foro de Preguntas - Laravel

Un foro de preguntas y respuestas construido con **Laravel** y **Livewire**, diseñado como proyecto de práctica para familiarizarse con el framework Laravel. Permite a los usuarios hacer login o registrarse, crear preguntas, responder, comentar, reaccionar con corazones, editar y eliminar sus preguntas.

## 🛠️ Tecnologías Utilizadas

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12.0+-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-3.0+-FB70A9?style=for-the-badge&logo=livewire&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-7.0+-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-07405E?style=for-the-badge&logo=sqlite&logoColor=white)

## 📁 Estructura del Proyecto

```
web-laravel/
├── app/
│   ├── Models/
│   │   ├── Question.php          # Modelo principal del foro
│   │   ├── Answer.php            # Respuestas a preguntas
│   │   ├── Comment.php           # Comentarios del foro
│   │   ├── Heart.php             # Sistema de "me gusta"
│   │   └── Category.php          # Categorías de preguntas
│   ├── Http/Controllers/
│   │   ├── QuestionController.php # CRUD de preguntas
│   │   └── AnswerController.php   # Gestión de respuestas
│   ├── Http/Requests/
│   │   └── StoreQuestionRequest.php # Validación de requests
│   ├── Traits/
│   │   └── HasHeart.php          # Trait para funcionalidad de "me gusta"
│   ├── Support/
│   │   └── QuestionShowLoader.php # Cargador de datos para mostrar preguntas
│   └── Livewire/
│       ├── Comment.php           # Componente de comentarios
│       ├── Heart.php             # Componente de "me gusta"
│       ├── Auth/                 # Archivos de auth creados por laravel
│       ├── Settings/             # Archivos de configuración de perfil hechos por laravel
│       └── Actions/
│           └── Logout.php        # Cerrar sesión
├── resources/views/
│   ├── questions/
│   │   ├── index.blade.php       # Lista de preguntas
│   │   ├── show.blade.php        # Ver pregunta
│   │   ├── create.blade.php      # Crear pregunta
│   │   ├── edit.blade.php        # Editar pregunta
│   │   └── _form.blade.php       # Formulario reutilizable
│   ├── livewire/                 # Componentes Livewire
│   ├── components/               # Componentes Blade
│   ├── partials/                 # Fragmentos de vista
│   └── pages/                    # Páginas estáticas
├── database/
│   ├── migrations/
│   │   ├── create_questions_table.php    # Tabla de preguntas
│   │   ├── create_answers_table.php      # Tabla de respuestas
│   │   ├── create_comments_table.php     # Tabla de comentarios
│   │   ├── create_hearts_table.php       # Tabla de "me gusta"
│   │   └── create_categories_table.php   # Tabla de categorías
│   ├── seeders/
│   │   └── DatabaseSeeder.php    # Seeder principal con datos de prueba
│   └── factories/
│       ├── UserFactory.php       # Factory para crear usuarios
│       ├── QuestionFactory.php   # Factory para crear preguntas
│       ├── AnswerFactory.php     # Factory para crear respuestas
│       ├── CommentFactory.php    # Factory para crear comentarios
│       └── CategoryFactory.php   # Factory para crear categorías
└── routes/
    └── web.php                   # Rutas del foro
```

## 🚀 Requisitos del Sistema

Antes de comenzar, asegúrate de tener instalado:

- **PHP** >= 8.2
- **Composer** (gestor de dependencias de PHP)
- **Node.js** >= 18.0
- **npm** (incluido con Node.js)
- **SQLite** (incluido en la mayoría de sistemas)

## 📦 Instalación y Configuración

### 1. Clonar el repositorio
```bash
git clone git@github.com:OscarS05/blog-laravel.git
cd web-laravel
```

### 2. Instalar dependencias PHP
```bash
composer install
```

### 3. Instalar dependencias Node.js
```bash
npm install
```

### 4. Configurar variables de entorno
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Configurar base de datos SQLite
```bash
touch database/database.sqlite
```

### 6. Ejecutar migraciones
```bash
php artisan migrate --seed
```

### 7. Compilar assets (opcional para desarrollo)
```bash
npm run dev
```

### 8. Iniciar servidor de desarrollo
```bash
composer run dev
```

El proyecto estará disponible en `http://localhost:8000`

## 🎯 Funcionalidades Principales

- ✅ **Sistema de autenticación completo** (registro, login, recuperación de contraseña)
- ✅ **Gestión de preguntas** (crear, editar, eliminar, ver)
- ✅ **Sistema de respuestas** a preguntas
- ✅ **Comentarios** en preguntas y respuestas
- ✅ **Sistema de "me gusta"** (hearts)
- ✅ **Categorías** para organizar preguntas
- ✅ **Perfil de usuario** editable
- ✅ **Interfaz responsive** con TailwindCSS
- ✅ **Interactividad en tiempo real** con Livewire

## 📝 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

---

**Desarrollado como proyecto de práctica para aprender Laravel** 🚀 
