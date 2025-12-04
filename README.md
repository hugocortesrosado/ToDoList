# 📝 To-Do List (Gestión de Tareas) – MVC en PHP

Aplicación web desarrollada en PHP usando el patrón MVC para gestionar tareas personales.  
Permite a los usuarios registrarse, iniciar sesión y administrar sus propias tareas mediante operaciones CRUD.

---

## 🚀 Características

- Registro e inicio de sesión de usuarios.
- CRUD completo de tareas:
  - Crear tareas.
  - Ver tareas.
  - Editar tareas.
  - Eliminar tareas (con confirmación).
- Cada usuario solo puede ver sus propias tareas.
- Contraseñas encriptadas con `password_hash`.
- Autenticación mediante sesiones.
- Estilos básicos en CSS.

---

## 📁 Estructura del Proyecto
    /controller
        TaskControler.php
        UserControler.php
    /model
        Task.php
        User.php
    /view
        create_task.php
        delete_task.php
        edit_task.php
        login.php
        registrer.php
        task_form.php
        task_list.php
        layout.php
    /css
        styles.css
    index.php

---

## 🗄️ Base de Datos

### Tabla `users`
| Campo      | Tipo        | Descripción                  |
|------------|-------------|------------------------------|
| ID         | INT (PK)    | Auto-increment               |
| Nombre     | VARCHAR     | Not Null Único               |
| email      | VARCHAR     | Not Null Único               |
| password   | VARCHAR     | Contraseña encriptada        |

### Tabla `tasks`
| Campo        | Tipo        | Descripción                 |
|--------------|-------------|-----------------------------|
| ID           | INT (PK)    | Auto-increment              |
| Título       | VARCHAR     | Título de la tarea          |
| Descripción  | TEXT        | Descripción                 |
| user_id      | INT (FK)    | Usuario propietario         |
FOREIGN KEY (UserID) REFERENCES Users(ID) ON DELETE CASCADE

CREATE USER IF NOT EXISTS 'admin'@'%' IDENTIFIED BY 'admin123';
GRANT ALL ON ToDoListDB.* TO 'admin'@'%';
Flush PRIVILEGES;
---

## 🧠 Modelo (Task.php)

Métodos principales:

- `getAllTasksByUser($userId)`
- `getTaskByIdAndUser($taskId, $userId)`
- `createTask($title, $description, $userId)`
- `updateTask($taskId, $title, $description)`
- `deleteTask($taskId)`

---

## 🎮 Controlador (TaskController.php)

Responsable de procesar acciones como:

- `listTasks` → Mostrar tareas del usuario.
- `createTask` → Formulario + creación.
- `editTask` → Formulario + actualización.
- `deleteTask` → Confirmación + borrado.

---

## 🔐 Autenticación

- Registro con verificación de correo único.
- Login con email y contraseña.
- Contraseñas encriptadas.
- Protección de rutas mediante sesiones.

---

## 🖼️ Vistas

**login.php**  
Formulario de inicio de sesión.

**register.php**  
Formulario de registro.

**task_list.php**  
Lista de tareas del usuario autenticado, con opciones para editar y eliminar.

**task_form.php**  
Formulario reutilizable para crear o editar tareas.

---

## 🎨 Estilos

El archivo `css/styles.css` contiene el diseño básico de la aplicación.

---

## ▶️ Cómo Iniciar el Proyecto

1. Descarga o clona el repositorio.
2. Crea la base de datos e importa las tablas correspondientes.
3. Configura las credenciales de tu conexión a MySQL.
4. Ejecuta el proyecto desde tu servidor local (XAMPP, WAMP, Laragon, etc.).
5. Abre en el navegador:


---

## 📌 Requisitos

- PHP 7.4 o superior
- MySQL / MariaDB
- Servidor local compatible con PHP
- Navegador moderno

---

## 📄 Licencia

Proyecto disponible para fines educativos y personales.



