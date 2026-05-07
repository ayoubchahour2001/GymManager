<?php

declare(strict_types=1);

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLogin(): void
    {
        if (!empty($_SESSION['user_id'])) {
            redirect('/dashboard');
        }
        view('auth/login');
    }

    public function login(): void
    {
        verifyCsrf();

        $email    = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $errors   = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email no válido.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Contraseña demasiado corta.';
        }

        if (empty($errors)) {
            $user = $this->userModel->findByEmail($email);
            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['name']    = $user['name'];
                $_SESSION['email']   = $user['email'];
                $_SESSION['role']    = $user['role'];
                Logger::loginSuccess((int)$user['user_id'], $user['email'], $user['role']);
                redirect('/dashboard');
            }
            Logger::loginFailed($email);
            $errors[] = 'Credenciales incorrectas.';
        }

        view('auth/login', ['errors' => $errors, 'email' => $email]);
    }

    public function showRegister(): void
    {
        if (!empty($_SESSION['user_id'])) {
            redirect('/dashboard');
        }
        view('auth/register');
    }

    public function register(): void
    {
        verifyCsrf();

        $name             = sanitizeInput($_POST['name'] ?? '');
        $email            = sanitizeInput($_POST['email'] ?? '');
        $phone            = sanitizeInput($_POST['phone'] ?? '');
        $password         = $_POST['password'] ?? '';
        $confirm          = $_POST['password_confirm'] ?? '';
        $roleInput        = $_POST['role'] ?? 'client';
        $specialization   = sanitizeInput($_POST['specialization'] ?? '');
        $experienceYears  = (int)($_POST['experience_years'] ?? 0);
        $isTrainerRole    = $roleInput === 'trainer';
        $roleId           = $isTrainerRole ? 2 : 3;
        $roleName         = $isTrainerRole ? 'trainer' : 'client';
        $errors           = [];

        if (strlen($name) < 2)                          $errors[] = 'Nombre demasiado corto.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email no válido.';
        if (strlen($password) < 8)                      $errors[] = 'La contraseña debe tener al menos 8 caracteres.';
        if ($password !== $confirm)                     $errors[] = 'Las contraseñas no coinciden.';
        if ($this->userModel->emailExists($email))      $errors[] = 'Este email ya está registrado.';
        if ($isTrainerRole && strlen($specialization) < 2) $errors[] = 'Indica tu especialización.';

        if (empty($errors)) {
            $userId = $this->userModel->create($name, $email, $password, $roleId, $phone);

            if ($isTrainerRole) {
                (new Trainer())->createProfile($userId, $specialization, $experienceYears);
            }

            session_regenerate_id(true);
            $_SESSION['user_id'] = $userId;
            $_SESSION['name']    = $name;
            $_SESSION['email']   = $email;
            $_SESSION['role']    = $roleName;
            Logger::registered($userId, $email, $roleName);
            flash('success', '¡Bienvenido! Tu cuenta ha sido creada.');
            redirect('/dashboard');
        }

        view('auth/register', [
            'errors'           => $errors,
            'name'             => $name,
            'email'            => $email,
            'phone'            => $phone,
            'role'             => $roleInput,
            'specialization'   => $specialization,
            'experience_years' => $experienceYears,
        ]);
    }

    public function logout(): void
    {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        $role   = (string)($_SESSION['role']    ?? 'guest');
        Logger::logout($userId, $role);
        session_destroy();
        redirect('/auth/login');
    }
}
