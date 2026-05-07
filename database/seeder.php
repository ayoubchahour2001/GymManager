<?php

require_once __DIR__ . '/../src/config/app.php';

$db   = Database::connect();
$pass = password_hash('Admin1234!', PASSWORD_BCRYPT, ['cost' => 12]);

// Limpiar datos previos del seed (no toca el admin)
$db->query("DELETE FROM payments");
$db->query("DELETE FROM reservations");
$db->query("DELETE FROM classes");
$db->query("DELETE FROM trainers");
$db->query("DELETE FROM users WHERE user_id > 1");
$db->query("ALTER TABLE users AUTO_INCREMENT = 2");


$stmt = $db->prepare('UPDATE users SET password_hash = ? WHERE user_id = 1');
$stmt->bind_param('s', $pass);
$stmt->execute();
echo "Password admin actualizado.\n";

echo "Tablas limpiadas.\n";

// ─── Entrenadores 
$trainers = [
    [2, 'Ander Duran Albiz', 'ander@gymmanager.es', '61201450'],
    [2, 'Maider Ibarra Ariño',  'maide@gymmanager.esr',  '61301451'],
    [2, 'Ayoub Chahour', 'marcos@gymmanager.es', '61301452'],
];

foreach ($trainers as [$role, $name, $email, $phone]) {
    $stmt = $db->prepare('INSERT INTO users (role_id,name,email,password_hash,phone) VALUES (?,?,?,?,?)');
    $stmt->bind_param('issss', $role, $name, $email, $pass, $phone);
    $stmt->execute();
    echo "Usuario trainer creado: $email\n";
}

// Perfiles trainer (user_id 2, 3, 4)
$profiles = [
    [2, 'CrossFit & HIIT',     'Especialista en entrenamiento funcional de alta intensidad. Certificado Level 2.', 8],
    [3, 'Yoga & Pilates',      'Instructora certificada de Yoga Vinyasa y Pilates Mat.', 5],
    [4, 'Musculación & Fuerza','Preparador físico especializado en hipertrofia. Ex-competidor nacional.', 12],
];

foreach ($profiles as [$uid, $spec, $bio, $exp]) {
    $stmt = $db->prepare('INSERT INTO trainers (user_id,specialization,bio,experience_years) VALUES (?,?,?,?)');
    $stmt->bind_param('issi', $uid, $spec, $bio, $exp);
    $stmt->execute();
    echo "Perfil trainer creado para user_id=$uid\n";
}

// ─── Clientes ──────────────────────────────────────────────
$clients = [
    [3, 'Raul',  'raul@cliente.com',   '622000001'],
    [3, 'Federico',  'fede@cliente.com', '622000002'],
    [3, 'Claudio', 'claudio@cliente.com', '622000003'],
];

foreach ($clients as [$role, $name, $email, $phone]) {
    $stmt = $db->prepare('INSERT INTO users (role_id,name,email,password_hash,phone) VALUES (?,?,?,?,?)');
    $stmt->bind_param('issss', $role, $name, $email, $pass, $phone);
    $stmt->execute();
    echo "Usuario cliente creado: $email\n";
}

// ─── Clases ────────────────────────────────────────────────
$classes = [
    [1, 'CrossFit Matutino',  'Sesión de alta intensidad con movimientos funcionales.',    15, 60,  1, 'Sala CrossFit'],
    [1, 'HIIT Avanzado',      'Intervalos de alta intensidad. Requiere experiencia previa.', 10, 45, 2, 'Sala CrossFit'],
    [2, 'Yoga Relax',         'Clase suave para liberar tensiones y mejorar flexibilidad.', 20, 75,  1, 'Sala Yoga'],
    [2, 'Pilates Core',       'Trabajo profundo del core. Ideal para postura y espalda.',   12, 60,  3, 'Sala Yoga'],
    [3, 'Musculación Básica', 'Introducción a ejercicios de fuerza. Técnica ante todo.',     8, 90,  2, 'Sala Pesas'],
    [3, 'Fuerza y Potencia',  'Trabajo de fuerza máxima con pesos libres. Solo avanzados.', 6, 90,  4, 'Sala Pesas'],
];

foreach ($classes as [$tid, $name, $desc, $cap, $dur, $days, $loc]) {
    $sched = date('Y-m-d H:i:s', strtotime("+$days days 09:00:00"));
    $stmt  = $db->prepare(
        'INSERT INTO classes (trainer_id,name,description,capacity,duration_minutes,schedule,location)
         VALUES (?,?,?,?,?,?,?)'
    );
    $stmt->bind_param('issiiss', $tid, $name, $desc, $cap, $dur, $sched, $loc);
    $stmt->execute();
    echo "Clase creada: $name\n";
}

// ─── Reservas ─────────────────────────────────────────────
// ander (user 5): clase 1 y 3
// maider (user 6): clase 2 y 4
// ayoub (user 7): clase 5
$reservations = [[5,1],[5,3],[6,2],[6,4],[7,5]];

foreach ($reservations as [$uid, $cid]) {
    $stmt = $db->prepare('CALL CreateReservation(?, ?, @r)');
    $stmt->bind_param('ii', $uid, $cid);
    $stmt->execute();
    do { $rs = $stmt->get_result(); if ($rs) $rs->free(); }
    while ($stmt->more_results() && $stmt->next_result());
    $stmt->close();
    $row = $db->query('SELECT @r AS r')->fetch_assoc();
    echo "Reserva user=$uid clase=$cid → código={$row['r']}\n";
}

// ─── Pagos ────────────────────────────────────────────────
$payments = [
    [5, 49.99, 'card',     'Cuota mensual — Mayo 2026'],
    [6, 49.99, 'transfer', 'Cuota mensual — Mayo 2026'],
    [7, 39.99, 'cash',     'Cuota mensual — Mayo 2026'],
    [5, 15.00, 'card',     'Clase puntual — CrossFit'],
];

foreach ($payments as [$uid, $amount, $method, $desc]) {
    $stmt = $db->prepare('INSERT INTO payments (user_id,amount,payment_method,description) VALUES (?,?,?,?)');
    $stmt->bind_param('idss', $uid, $amount, $method, $desc);
    $stmt->execute();
    echo "Pago registrado: $desc\n";
}

echo "\n✅ Seed completado correctamente.\n";
echo "─────────────────────────────────────\n";
echo "Credenciales (todas con: Admin1234!)\n";
echo "  admin@gymmanager.com  → Admin\n";
echo "  carlos@gymmanager.com → Entrenador\n";
echo "  fede@cliente.com       → Cliente\n";
echo "  ander@gymmanager.com → Entrenador\n";
echo "  claudio@cliente.com       → Cliente\n";
