<?php
require_once __DIR__ . '/../models/User.php';
class UsersController extends Controller {
    public function index(){
        $this->requireLogin();
        $this->requirePermission('users','view');
        $userModel = new User($this->db);
        $users = $userModel->getAll();
        $this->view('users/list', compact('users'));
    }

    public function store(){
        $this->requireLogin();
        $this->requirePermission('users','create');
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role_id = intval($_POST['role_id']);
            $userModel = new User($this->db);
            $ok = $userModel->create($name, $email, $password, $role_id);
            $this->json(['ok' => $ok]);
        }
    }
}
