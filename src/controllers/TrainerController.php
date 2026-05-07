<?php

declare(strict_types=1);

class TrainerController
{
    private Trainer $model;

    public function __construct()
    {
        $this->model = new Trainer();
    }

    public function index(): void
    {
        requireRole('admin');
        $trainers = $this->model->getAll();
        view('layouts/main', [
            'page'     => 'trainers/index',
            'title'    => 'Entrenadores',
            'trainers' => $trainers,
        ]);
    }

    public function create(): void
    {
        requireRole('admin');
        view('layouts/main', [
            'page'    => 'trainers/form',
            'title'   => 'Nuevo Entrenador',
            'trainer' => null,
        ]);
    }

    public function store(): void
    {
        requireRole('admin');
        verifyCsrf();

        $data   = $this->collectForm();
        $errors = $this->validate($data);

        if ((new User())->emailExists($data['email'])) {
            $errors[] = 'Este email ya está registrado.';
        }
        if (empty($data['password'])) {
            $errors[] = 'La contraseña es obligatoria para nuevos entrenadores.';
        }

        if (!empty($errors)) {
            view('layouts/main', ['page' => 'trainers/form', 'title' => 'Nuevo Entrenador',
                                   'trainer' => $data, 'errors' => $errors]);
            return;
        }

        $this->model->create($data);
        flash('success', 'Entrenador creado correctamente.');
        redirect('/trainers');
    }

    public function edit(int $id): void
    {
        requireRole('admin');
        $trainer = $this->model->findById($id);
        if (!$trainer) { redirect('/trainers'); }

        view('layouts/main', [
            'page'    => 'trainers/form',
            'title'   => 'Editar Entrenador',
            'trainer' => $trainer,
        ]);
    }

    public function update(int $id): void
    {
        requireRole('admin');
        verifyCsrf();

        $data   = $this->collectForm();
        $errors = $this->validate($data);
        $trainer = $this->model->findById($id);

        if ($trainer && (new User())->emailExists($data['email'], $trainer['user_id'])) {
            $errors[] = 'Email ya en uso por otro usuario.';
        }

        if (!empty($errors)) {
            view('layouts/main', ['page' => 'trainers/form', 'title' => 'Editar Entrenador',
                                   'trainer' => array_merge($data, ['trainer_id' => $id]), 'errors' => $errors]);
            return;
        }

        $this->model->update($id, $data);
        flash('success', 'Entrenador actualizado.');
        redirect('/trainers');
    }

    public function delete(int $id): void
    {
        requireRole('admin');
        verifyCsrf();
        $this->model->delete($id);
        flash('success', 'Entrenador desactivado.');
        redirect('/trainers');
    }

    private function collectForm(): array
    {
        return [
            'name'             => sanitizeInput($_POST['name'] ?? ''),
            'email'            => sanitizeInput($_POST['email'] ?? ''),
            'password'         => $_POST['password'] ?? '',
            'phone'            => sanitizeInput($_POST['phone'] ?? ''),
            'specialization'   => sanitizeInput($_POST['specialization'] ?? ''),
            'bio'              => sanitizeInput($_POST['bio'] ?? ''),
            'experience_years' => (int)($_POST['experience_years'] ?? 0),
            'active'           => (int)($_POST['active'] ?? 1),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (strlen($data['name']) < 2)                          $errors[] = 'Nombre demasiado corto.';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email no válido.';
        if (empty($data['specialization']))                     $errors[] = 'La especialización es obligatoria.';
        if (!empty($data['password']) && strlen($data['password']) < 8)
                                                                $errors[] = 'La contraseña debe tener al menos 8 caracteres.';
        return $errors;
    }
}
