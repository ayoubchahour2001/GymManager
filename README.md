# Gym Manager

Aplicación web de gestión de gimnasio desarrollada como proyecto final del módulo **MF0492_3** (UF1844, UF1845, UF1846).

## Funcionalidades

- Autenticación con roles: admin, entrenador, cliente
- CRUD de usuarios con control de acceso
- Gestión de clases (crear, editar, eliminar, estado)
- Reservas con validación de plazas y duplicados
- Procedimiento almacenado para reservas + función SQL para plazas disponibles
- Dashboard con métricas y actividad reciente
- Historial de pagos por usuario
- UI moderna dark/green con sidebar responsive

## Tecnologías

| Capa | Tecnología |
|------|------------|
| Backend | PHP 8.2 |
| Base de datos | MySQL 8 / MariaDB (AWS RDS) |
| Frontend | HTML + Tailwind CSS |
| Contenedores | Docker + docker-compose |
| Control de versiones | Git |

## Puesta en marcha

### 1. Clonar el repositorio

```bash
git clone https://github.com/ayoubchahour2001/GymManager/
cd gym-manager
```

### 2. Configurar variables de entorno

```bash
cp .env.example .env
# Editar .env con los datos de conexión a la BD
```

### 3. Ejecutar con Docker

```bash
docker-compose up -d --build
```

La aplicación estará disponible en: `http://localhost:8080`

### 4. Importar la base de datos

```bash
mysql -h <rds-endpoint> -u gym_admin -p gym_manager < database/schema.sql
```

### 5. Credenciales por defecto

| Email | Contraseña | Rol |
|-------|------------|-----|
| admin@gymmanager.com | Admin1234! | Admin |

## Esquema de base de datos

```
roles ──── users ──── trainers ──── classes
               │                       │
               └──── reservations ─────┘
               │
               └──── payments
```

**Objetos de base de datos:**
- Función: `GetAvailableSpots(class_id)` — retorna plazas libres
- Procedimiento: `CreateReservation(user_id, class_id, OUT result)` — crea reserva con todas las validaciones
- Vista: `view_classes_detail` — clases con entrenador y plazas (JOIN + GROUP BY)
- Vista: `view_reservations_detail` — reservas con datos de usuario y clase

## Estructura del proyecto

```
gym-manager/
├── database/schema.sql
├── public/
│   ├── index.php          ← punto de entrada único
│   └── assets/
├── src/
│   ├── config/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   └── helpers/
├── Dockerfile
├── docker-compose.yml
└── .env.example
```

## Seguridad implementada

- Contraseñas con `password_hash()` (bcrypt, cost 12)
- Consultas parametrizadas con `mysqli` (prevención SQL injection)
- Tokens CSRF en todos los formularios POST
- `htmlspecialchars()` en todas las salidas (prevención XSS)
- `session_regenerate_id()` en login
- Cookies de sesión con `httponly` y `samesite=Lax`
- Control de acceso por rol en cada controlador

-Listo