<?php

declare(strict_types=1);

class CheckoutController
{
    public function show(): void
    {
        requireLogin();

        $classId = (int)($_GET['class_id'] ?? 0);
        $class   = (new GymClass())->findById($classId);

        if (!$class || !$class['active'] || $class['available_spots'] <= 0) {
            flash('error', 'Clase no disponible.');
            redirect('/classes');
        }

        if ((new Reservation())->userHasReservation(currentUserId(), $classId)) {
            flash('error', 'Ya tienes una reserva para esta clase.');
            redirect('/classes');
        }

        view('layouts/main', [
            'page'  => 'checkout/index',
            'title' => 'Pago — ' . $class['class_name'],
            'class' => $class,
        ]);
    }

    public function process(): void
    {
        requireLogin();
        verifyCsrf();

        $classId  = (int)($_POST['class_id'] ?? 0);
        $class    = (new GymClass())->findById($classId);

        if (!$class) {
            flash('error', 'Clase no encontrada.');
            redirect('/classes');
        }

        // Validar campos de tarjeta (solo formato, es simulado)
        $cardNumber = preg_replace('/\s/', '', $_POST['card_number'] ?? '');
        $cardName   = sanitizeInput($_POST['card_name'] ?? '');
        $cardExpiry = sanitizeInput($_POST['card_expiry'] ?? '');
        $cardCvv    = sanitizeInput($_POST['card_cvv'] ?? '');

        $errors = [];
        if (strlen($cardNumber) < 13)   $errors[] = 'Número de tarjeta inválido.';
        if (strlen($cardName) < 3)      $errors[] = 'Nombre del titular requerido.';
        if (!preg_match('/^\d{2}\/\d{2}$/', $cardExpiry)) $errors[] = 'Fecha de vencimiento inválida.';
        if (strlen($cardCvv) < 3)       $errors[] = 'CVV inválido.';

        if (!empty($errors)) {
            flash('error', implode(' ', $errors));
            redirect('/checkout?class_id=' . $classId);
        }

        // 1. Crear reserva via stored procedure
        $reservationModel = new Reservation();
        $result = $reservationModel->create(currentUserId(), $classId);

        if ($result !== 0) {
            $messages = [
                1 => 'Ya tienes una reserva para esta clase.',
                2 => 'No quedan plazas disponibles.',
                3 => 'La clase ya no está activa.',
            ];
            flash('error', $messages[$result] ?? 'Error al crear la reserva.');
            redirect('/classes');
        }

        // 2. Registrar pago (demo simulado)
        $price = (float)$class['price'];
        (new Payment())->create(
            currentUserId(),
            $price,
            'card',
            'Reserva clase: ' . $class['class_name']
        );

        redirect('/reservations?payment=ok&amount=' . number_format($price, 2) . '&class=' . urlencode($class['class_name']));
    }
}
