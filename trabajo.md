# Registro de trabajo — Gym Manager

## 2026-05-04
- Diseño completo del modelo de base de datos (6 tablas, 3FN)
- Procedimiento almacenado `CreateReservation` con validaciones
- Función `GetAvailableSpots`
- Vistas SQL con JOIN + GROUP BY
- Estructura MVC completa: config, controllers, models, views, helpers
- Sistema de autenticación con CSRF, bcrypt, session regeneration
- CRUD completo: usuarios, clases, reservas
- Control de acceso por roles (admin, trainer, client)
- Layout con sidebar responsive + menú hamburguesa
- Dashboard con KPIs y actividad reciente
- UI/UX: dark mode, Tailwind CSS, feedback visual
- Docker: Dockerfile + docker-compose.yml
- Router centralizado en public/index.php
