# 🛠️ Task Manager API

Sistema de gestión de tareas con arquitectura Full Stack.

Este proyecto consiste en una API REST construida con Laravel 11 que permite gestionar usuarios y tareas, consumida por un frontend en Vue.js 3.

---

## 🚀 Características

* CRUD completo de usuarios y tareas
* API RESTful con Laravel
* Autenticación de usuarios
* Validación de datos en backend
* Respuestas estructuradas en JSON
* Frontend en Vue.js consumiendo la API con Axios
* Relación entre usuarios y tareas

---

## 🧱 Tecnologías utilizadas

### Backend

* PHP / Laravel 11
* MySQL

### Frontend

* Vue.js 3
* Axios

---

## 📦 Instalación

### 1. Clonar repositorio

```bash
git clone ttps://github.com/JonathanGC4/ListadetareasPHP.git
```

---

### 2. Backend (Laravel)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Configura tu base de datos en el archivo `.env`

```bash
php artisan migrate
php artisan serve
```

---

### 3. Frontend (Vue)

```bash
cd frontend
npm install
npm run dev
```

---

## ▶️ Uso

* Registrar usuarios
* Iniciar sesión
* Crear, editar, eliminar tareas
* Asignar tareas a usuarios

El frontend consume la API mediante peticiones HTTP.

---

## 📡 Endpoints principales

### Usuarios

* GET /api/users
* POST /api/users
* PUT /api/users/{id}
* DELETE /api/users/{id}

### Tareas

* GET /api/tasks
* POST /api/tasks
* PUT /api/tasks/{id}
* DELETE /api/tasks/{id}

---

## 🧪 Ejemplo de respuesta JSON

```json
{
  "id": 1,
  "title": "Completar prueba técnica",
  "completed": false,
  "user_id": 1
}
```

---

## 📁 Estructura del proyecto

```
backend/
frontend/
```

---

## 🎯 Objetivo del proyecto

Este proyecto fue desarrollado como práctica de desarrollo Full Stack, enfocado en:

* Construcción de APIs REST con Laravel
* Consumo de APIs con Vue.js
* Manejo de base de datos relacional
* Buenas prácticas de desarrollo

---

## 👨‍💻 Autor

Jonathan García

---

## 📄 Licencia

MIT
