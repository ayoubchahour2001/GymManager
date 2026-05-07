<?php

declare(strict_types=1);

class DashboardController
{
    public function index(): void
    {
        requireLogin(); // Asegura que el usuario esté autenticado antes de acceder al dashboard

        $role = $_SESSION['role'] ?? 'client'; // Obtiene el rol o asigna 'client' por defecto

        if ($role === 'admin') {
            $this->adminDashboard(); // Redirige al dashboard de admin
        } elseif ($role === 'trainer') {
            $this->trainerDashboard(); // Redirige al dashboard de entrenador
        } else {
            $this->clientDashboard(); // Redirige al dashboard de cliente
        }
    }

    private function adminDashboard(): void
    {
        // Se instancian los modelos necesarios (podría mejorarse con inyección de dependencias)
        $userModel        = new User();
        $classModel       = new GymClass();
        $reservationModel = new Reservation();
        $paymentModel     = new Payment();

        $stats = [
            'total_users'        => $userModel->countAll(),
            'total_classes'      => $classModel->getUpcomingCount(),
            'total_reservations' => $reservationModel->countAll(),
            'total_revenue'      => $paymentModel->totalRevenue(),
            'users_by_role'      => $userModel->countByRole(),
            'recent_activity'    => $reservationModel->getRecentActivity(5),
            'monthly_revenue'    => $paymentModel->monthlyRevenue(),
        ];

        view('layouts/main', ['page' => 'dashboard/index', 'title' => 'Dashboard Admin', 'stats' => $stats]);
    }

    private function trainerDashboard(): void
    {
        $userId           = currentUserId();
        $trainerModel     = new Trainer();
        $classModel       = new GymClass();
        $reservationModel = new Reservation();

        $trainer       = $trainerModel->findByUserId($userId);
        $trainerId     = $trainer['trainer_id'] ?? 0; // Si no existe trainer, usa 0 (podría ocultar errores)
        $myClasses     = $classModel->getByTrainer($trainerId);

        // Filtra solo clases futuras comparando fechas (mejor hacerlo en DB para rendimiento)
        $upcoming      = array_values(array_filter($myClasses, fn($c) => strtotime($c['schedule']) > time()));

        $recentBooks   = $reservationModel->getRecentByTrainer($trainerId, 5);
        $totalStudents = $reservationModel->countByTrainer($trainerId);

        view('layouts/main', [
            'page'           => 'dashboard/trainer',
            'title'          => 'Mi Panel',
            'trainer'        => $trainer,
            'my_classes'     => $myClasses,
            'upcoming'       => $upcoming,
            'recent_books'   => $recentBooks,
            'total_students' => $totalStudents,
        ]);
    }

    private function clientDashboard(): void
    {
        $userId           = currentUserId();
        $reservationModel = new Reservation();
        $paymentModel     = new Payment();
        $classModel       = new GymClass();

        // Obtiene datos del cliente: clases, reservas y pagos
        $upcomingClasses  = $reservationModel->getUpcomingByUser($userId, 3);
        $myReservations   = $reservationModel->getByUser($userId);
        $myPayments       = $paymentModel->getByUser($userId);
        $availableClasses = $classModel->getAll(true, 0, 6);

        view('layouts/main', [
            'page'              => 'dashboard/client',
            'title'             => 'Mi Panel',
            'upcoming_classes'  => $upcomingClasses,
            'my_reservations'   => $myReservations,
            'my_payments'       => $myPayments,
            'available_classes' => $availableClasses,
        ]);
    }
}