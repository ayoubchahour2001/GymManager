<?php

declare(strict_types=1);

class UserController
{
    private User $model;

    public function __construct()
    {
        $this->model = new User();
    }

    public function index(): void
    {
        requireRole('admin');
        $page  = max(1, (int)($_GET['page'] ?? 1));
        $pager = paginate($this->model->countAll(), $page);
        $users = $this->model->getAll($pager['offset'], $pager['per_page']);

        view('layouts/main', [
            'page'  => 'users/index',
            'title' => 'Usuarios',
            'users' => $users,
            'pager' => $pager,
        ]);
    }

    public function edit(int $id): void
    {
        requireRole('admin');
        $user = $this->model->findById($id);
        if (!$user) { redirect('/users'); }

        $roles = Database::connect()
            ->query('SELECT * FROM roles')
            ->fetch_all(MYSQLI_ASSOC);

        view('layouts/main', [
            'page'  => 'users/edit',
            'title' => 'Editar Usuario',
            'user'  => $user,
            'roles' => $roles,
        ]);
    }

    public function update(int $id): void
    {
        requireRole('admin');
        verifyCsrf();

        $name   = sanitizeInput($_POST['name'] ?? '');
        $email  = sanitizeInput($_POST['email'] ?? '');
        $roleId = (int)($_POST['role_id'] ?? 3);
        $phone  = sanitizeInput($_POST['phone'] ?? '');
        $active = (int)($_POST['active'] ?? 1);
        $errors = [];

        if (strlen($name) < 2)                              $errors[] = 'Nombre demasiado corto.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))     $errors[] = 'Email no válido.';
        if ($this->model->emailExists($email, $id))         $errors[] = 'Email ya en uso por otro usuario.';

        if (!empty($errors)) {
            $user  = $this->model->findById($id);
            $roles = Database::connect()->query('SELECT * FROM roles')->fetch_all(MYSQLI_ASSOC);
            view('layouts/main', ['page' => 'users/edit', 'title' => 'Editar Usuario',
                                   'user' => $user, 'roles' => $roles, 'errors' => $errors]);
            return;
        }

        $this->model->update($id, [
            'name'    => $name,
            'email'   => $email,
            'role_id' => $roleId,
            'phone'   => $phone,
            'active'  => $active,
        ]);

        if (!empty($_POST['password'])) {
            if (strlen($_POST['password']) >= 8) {
                $this->model->updatePassword($id, $_POST['password']);
            }
        }

        flash('success', 'Usuario actualizado.');
        redirect('/users');
    }

    public function delete(int $id): void
    {
        requireRole('admin');
        verifyCsrf();

        if ($id === currentUserId()) {
            flash('error', 'No puedes eliminar tu propia cuenta.');
            redirect('/users');
        }

        $this->model->delete($id);
        flash('success', 'Usuario desactivado.');
        redirect('/users');
    }

    public function profile(): void
    {
        requireLogin();
        $user         = (new User())->findById(currentUserId());
        $reservations = (new Reservation())->getByUser(currentUserId());
        $payments     = (new Payment())->getByUser(currentUserId());

        view('layouts/main', [
            'page'         => 'users/profile',
            'title'        => 'Mi Perfil',
            'user'         => $user,
            'reservations' => $reservations,
            'payments'     => $payments,
        ]);
    }
}
