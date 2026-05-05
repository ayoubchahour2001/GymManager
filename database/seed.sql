-- ============================================================
-- SEED DATA — Datos de prueba para GymManager
-- Ejecutar DESPUÉS de schema.sql
-- ============================================================

-- Contraseña para todos: Trainer123!
-- Hash bcrypt generado externamente

-- ─── Entrenadores (usuarios con role_id = 2) ──────────────
INSERT INTO users (role_id, name, email, password_hash, phone) VALUES
(2, 'Carlos Mendoza',  'carlos@gymmanager.com',  '$2y$12$eImiTXuWVxfM37uY4JANjueyDUMBJNFcYFLMKaGo7W06RjHJN7r.e', '611000001'),
(2, 'Laura Sánchez',   'laura@gymmanager.com',   '$2y$12$eImiTXuWVxfM37uY4JANjueyDUMBJNFcYFLMKaGo7W06RjHJN7r.e', '611000002'),
(2, 'Marcos Jiménez',  'marcos@gymmanager.com',  '$2y$12$eImiTXuWVxfM37uY4JANjueyDUMBJNFcYFLMKaGo7W06RjHJN7r.e', '611000003');

-- ─── Perfiles de entrenador ────────────────────────────────
INSERT INTO trainers (user_id, specialization, bio, experience_years) VALUES
(2, 'CrossFit & HIIT',    'Especialista en entrenamiento funcional de alta intensidad. Certificado Level 2 CrossFit.', 8),
(3, 'Yoga & Pilates',     'Instructora certificada de Yoga Vinyasa y Pilates Mat. Enfoque en bienestar y flexibilidad.', 5),
(4, 'Musculación & Fuerza','Preparador físico especializado en hipertrofia y fuerza. Ex-competidor nacional.', 12);

-- ─── Clientes de prueba ────────────────────────────────────
INSERT INTO users (role_id, name, email, password_hash, phone) VALUES
(3, 'Ana García',      'ana@cliente.com',   '$2y$12$eImiTXuWVxfM37uY4JANjueyDUMBJNFcYFLMKaGo7W06RjHJN7r.e', '622000001'),
(3, 'Pedro Ruiz',      'pedro@cliente.com', '$2y$12$eImiTXuWVxfM37uY4JANjueyDUMBJNFcYFLMKaGo7W06RjHJN7r.e', '622000002'),
(3, 'María López',     'maria@cliente.com', '$2y$12$eImiTXuWVxfM37uY4JANjueyDUMBJNFcYFLMKaGo7W06RjHJN7r.e', '622000003');

-- ─── Clases ────────────────────────────────────────────────
INSERT INTO classes (trainer_id, name, description, capacity, duration_minutes, schedule, location) VALUES
(1, 'CrossFit Matutino',   'Sesión de alta intensidad enfocada en movimientos funcionales. Ideal para todos los niveles.', 15, 60, DATE_ADD(NOW(), INTERVAL  1 DAY), 'Sala CrossFit'),
(1, 'HIIT Avanzado',       'Entrenamiento por intervalos de alta intensidad. Requiere experiencia previa.',                10, 45, DATE_ADD(NOW(), INTERVAL  2 DAY), 'Sala CrossFit'),
(2, 'Yoga Relax',          'Clase suave de yoga para liberar tensiones y mejorar la flexibilidad.',                        20, 75, DATE_ADD(NOW(), INTERVAL  1 DAY), 'Sala Yoga'),
(2, 'Pilates Core',        'Trabajo profundo del core con técnica Pilates Mat. Ideal para espalda y postura.',             12, 60, DATE_ADD(NOW(), INTERVAL  3 DAY), 'Sala Yoga'),
(3, 'Musculación Básica',  'Introducción a los ejercicios de fuerza. Técnica y seguridad ante todo.',                      8,  90, DATE_ADD(NOW(), INTERVAL  2 DAY), 'Sala Pesas'),
(3, 'Fuerza y Potencia',   'Trabajo de fuerza máxima con pesos libres. Solo para avanzados.',                              6,  90, DATE_ADD(NOW(), INTERVAL  4 DAY), 'Sala Pesas');

-- ─── Reservas de prueba ────────────────────────────────────
-- Ana reserva CrossFit y Yoga
CALL CreateReservation(5, 1, @r); -- Ana → CrossFit Matutino
CALL CreateReservation(5, 3, @r); -- Ana → Yoga Relax
-- Pedro reserva HIIT y Pilates
CALL CreateReservation(6, 2, @r); -- Pedro → HIIT Avanzado
CALL CreateReservation(6, 4, @r); -- Pedro → Pilates Core
-- María reserva Musculación
CALL CreateReservation(7, 5, @r); -- María → Musculación Básica

-- ─── Pagos de prueba ──────────────────────────────────────
INSERT INTO payments (user_id, amount, payment_method, description) VALUES
(5, 49.99, 'card',     'Cuota mensual — Mayo 2026'),
(6, 49.99, 'transfer', 'Cuota mensual — Mayo 2026'),
(7, 39.99, 'cash',     'Cuota mensual — Mayo 2026'),
(5, 15.00, 'card',     'Clase puntual — CrossFit');
