<?php

declare(strict_types=1);

class ClassController
{
    private GymClass $model;

    public function __construct()
    {
        $this->model = new GymClass();
    }

    public function index(): void
    {
        requireLogin();
        $page   = max(1, (int)($_GET['page'] ?? 1));
        $pager  = paginate($this->model->countAll(), $page);
        $classes = $this->model->getAll(false, $pager['offset'], $pager['per_page']);

        $reservationModel = new Reservation();
        $userReservations = [];
        foreach ($classes as $c) {
            $userReservations[$c['class_id']] = $reservationModel->userHasReservation(
                currentUserId(), $c['class_id']
            );
        }

        view('layouts/main', [
            'page'             => 'classes/index',
            'title'            => 'Clases',
            'classes'          => $classes,
            'pager'            => $pager,
            'userReservations' => $userReservations,
        ]);
    }

    public function create(): void
    {
        requireRole('admin', 'trainer');
        $trainers = $this->getTrainers();
        view('layouts/main', [
            'page'     => 'classes/form',
            'title'    => 'Nueva Clase',
            'trainers' => $trainers,
            'class'    => null,
        ]);
    }

    public function store(): void
    {
        requireRole('admin', 'trainer');
        verifyCsrf();

        $data   = $this->validateForm();
        $errors = $data['errors'];
        unset($data['errors']);

        if (!empty($errors)) {
            view('layouts/main', [
                'page'     => 'classes/form',
                'title'    => 'Nueva Clase',
                'errors'   => $errors,
                'trainers' => $this->getTrainers(),
                'class'    => $data,
            ]);
            return;
        }

        $this->model->create($data);
        flash('success', 'Clase creada correctamente.');
        redirect('/classes');
    }

    public function edit(int $id): void
    {
        requireRole('admin', 'trainer');
        $class = $this->model->findById($id);
        if (!$class) { redirect('/classes'); }

        view('layouts/main', [
            'page'     => 'classes/form',
            'title'    => 'Editar Clase',
            'trainers' => $this->getTrainers(),
            'class'    => $class,
        ]);
    }

    public function update(int $id): void
    {
        requireRole('admin', 'trainer');
        verifyCsrf();

        $data   = $this->validateForm();
        $errors = $data['errors'];
        unset($data['errors']);

        if (!empty($errors)) {
            view('layouts/main', [
                'page'     => 'classes/form',
                'title'    => 'Editar Clase',
                'errors'   => $errors,
                'trainers' => $this->getTrainers(),
                'class'    => array_merge($data, ['class_id' => $id]),
            ]);
            return;
        }

        $this->model->update($id, $data);
        flash('success', 'Clase actualizada correctamente.');
        redirect('/classes');
    }

    public function delete(int $id): void
    {
        requireRole('admin');
        verifyCsrf();
        $this->model->delete($id);
        flash('success', 'Clase eliminada.');
        redirect('/classes');
    }

    private function validateForm(): array
    {
        $data   = [
            'trainer_id'       => (int)($_POST['trainer_id'] ?? 0),
            'name'             => sanitizeInput($_POST['name'] ?? ''),
            'description'      => sanitizeInput($_POST['description'] ?? ''),
            'capacity'         => (int)($_POST['capacity'] ?? 20),
            'price'            => (float)($_POST['price'] ?? 0),
            'duration_minutes' => (int)($_POST['duration_minutes'] ?? 60),
            'schedule'         => sanitizeInput($_POST['schedule'] ?? ''),
            'location'         => sanitizeInput($_POST['location'] ?? 'Sala Principal'),
            'active'           => (int)($_POST['active'] ?? 1),
            'errors'           => [],
        ];

        if (strlen($data['name']) < 3)            $data['errors'][] = 'El nombre debe tener al menos 3 caracteres.';
        if ($data['capacity'] < 1)                $data['errors'][] = 'La capacidad debe ser mayor a 0.';
        if (empty($data['schedule']))             $data['errors'][] = 'La fecha/hora es obligatoria.';
        if ($data['trainer_id'] < 1)              $data['errors'][] = 'Selecciona un entrenador.';

        return $data;
    }

    private function getTrainers(): array
    {
        $db = Database::connect();
        $result = $db->query(
            'SELECT t.trainer_id, u.name, t.specialization
             FROM trainers t JOIN users u ON t.user_id = u.user_id
             WHERE u.active = 1'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
