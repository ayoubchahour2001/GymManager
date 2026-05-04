<?php

declare(strict_types=1);

class ReservationController
{
    private Reservation $model;

    public function __construct()
    {
        $this->model = new Reservation();
    }

    public function index(): void
    {
        requireLogin();

        if (isAdmin()) {
            $page         = max(1, (int)($_GET['page'] ?? 1));
            $pager        = paginate($this->model->countAll(), $page);
            $reservations = $this->model->getAll($pager['offset'], $pager['per_page']);
        } else {
            $reservations = $this->model->getByUser(currentUserId());
            $pager        = null;
        }

        view('layouts/main', [
            'page'         => 'reservations/index',
            'title'        => 'Reservas',
            'reservations' => $reservations,
            'pager'        => $pager,
        ]);
    }

    public function store(): void
    {
        requireLogin();
        verifyCsrf();

        $classId = (int)($_POST['class_id'] ?? 0);
        if ($classId < 1) {
            flash('error', 'Clase no válida.');
            redirect('/classes');
        }

        $result = $this->model->create(currentUserId(), $classId);

        $messages = [
            0 => ['success', 'Reserva confirmada con éxito.'],
            1 => ['error',   'Ya tienes una reserva para esta clase.'],
            2 => ['error',   'No hay plazas disponibles.'],
            3 => ['error',   'La clase no está disponible.'],
        ];

        [$type, $msg] = $messages[$result] ?? ['error', 'Error desconocido.'];
        flash($type, $msg);
        redirect('/classes');
    }

    public function cancel(int $id): void
    {
        requireLogin();
        verifyCsrf();

        $success = $this->model->cancel($id, currentUserId());
        flash($success ? 'success' : 'error',
              $success ? 'Reserva cancelada.' : 'No se pudo cancelar la reserva.');
        redirect('/reservations');
    }
}
