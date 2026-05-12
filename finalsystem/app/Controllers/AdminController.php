<?php

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Core/Flash.php';

class AdminController extends Controller{

    private User $userModel;

    public function __construct()
    {
        AdminGuard::require(['admin']);
        $this->userModel = $this->model('User');
    }

}