<?php
require_once __DIR__ . '/../models/User.php';
class AuthController extends Controller {
    public function login(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $userModel = new User($this->db);
            $user = $userModel->findByEmail($email);
            if($user && password_verify($password, $user['password'])){
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $this->json(['ok' => true, 'redirect' => BASE_PATH . 'dashboard/index']);
            } else {
                $this->json(['ok' => false, 'message' => 'Credenciales inválidas']);
            }
        }
        $this->view('auth/login');
    }

    public function logout(){
        session_unset();
        session_destroy();
        header('Location: ' . BASE_PATH . 'auth/login');
        exit;
    }
}
