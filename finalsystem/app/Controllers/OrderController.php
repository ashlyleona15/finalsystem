<?php

class OrderController extends Controller
{
    private Order $orderModel;

    public function __construct()
    {
        AdminGuard::require(['admin', 'staff']);
        $this->orderModel = $this->model('Order');
    }

    public function index()
    {
        $orders = $this->orderModel->getAll();
        $this->view('orders/index', ['orders' => $orders]);
    }
}