<?php

declare(strict_types=1);

class PaymentController
{
    private Payment $model;

    public function __construct()
    {
        $this->model = new Payment();
    }

    public function index(): void
    {
        requireLogin();

        if (isAdmin()) {
            $page     = max(1, (int)($_GET['page'] ?? 1));
            $perPage  = 15;
            $all      = $this->model->getAll(0, 9999);
            $total    = count($all);
            $pager    = paginate($total, $page, $perPage);
            $payments = $this->model->getAll($pager['offset'], $perPage);
            $revenue  = $this->model->totalRevenue();
            $monthly  = $this->model->monthlyRevenue();
        } else {
            $payments = $this->model->getByUser(currentUserId());
            $pager    = null;
            $revenue  = array_sum(array_column(
                array_filter($payments, fn($p) => $p['status'] === 'completed'),
                'amount'
            ));
            $monthly  = [];
        }

        view('layouts/main', [
            'page'     => 'payments/index',
            'title'    => 'Pagos',
            'payments' => $payments,
            'pager'    => $pager,
            'revenue'  => $revenue,
            'monthly'  => $monthly,
        ]);
    }

    public function store(): void
    {
        requireRole('admin');
        verifyCsrf();

        $userId  = (int)($_POST['user_id'] ?? 0);
        $amount  = (float)($_POST['amount'] ?? 0);
        $method  = sanitizeInput($_POST['payment_method'] ?? 'card');
        $desc    = sanitizeInput($_POST['description'] ?? '');
        $errors  = [];

        if ($userId < 1)    $errors[] = 'Selecciona un usuario.';
        if ($amount <= 0)   $errors[] = 'El importe debe ser mayor a 0.';

        if (!empty($errors)) {
            flash('error', implode(' ', $errors));
        } else {
            $this->model->create($userId, $amount, $method, $desc);
            flash('success', 'Pago registrado correctamente.');
        }

        redirect('/payments');
    }
}
