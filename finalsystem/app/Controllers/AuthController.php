<?php
require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Core/Flash.php';

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = $this->model('User');
    }

    public function login()
    {
        if (Auth::check()) {
            header('Location: /admin/dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            $user = $this->userModel->findByUsername($username);

            if ($user && password_verify($password, $user['password'])) {
                Auth::login($user);
                header('Location: /admin/dashboard');
                exit;
            } else {
                Flash::set('error', 'Invalid username or password');
                header('Location: /login');
                exit;
            }
        }

        $this->view('auth/login');
    }

    public function logout()
    {
        Auth::logout();
        header('Location: /login');
        exit;
    }

    public function register()
    {
        if (Auth::check()) {
            header('Location: /admin/dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name']);
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);
            $confirmPassword = trim($_POST['confirm_password']);

            if ($password !== $confirmPassword) {
                Flash::set('error', 'Passwords do not match');
                header('Location: /register');
                exit;
            }

            if ($this->userModel->findByUsername($username)) {
                Flash::set('error', 'Username already exists');
                header('Location: /register');
                exit;
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $this->userModel->create([
                'name' => $name,
                'username' => $username,
                'password' => $hashedPassword,
                'role' => 'staff'
            ]);

            Flash::set('success', 'Registration successful. Please login.');
            header('Location: /login');
            exit;
        }

        $this->view('auth/register');
    }
}