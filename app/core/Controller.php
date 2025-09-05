<?php
require_once __DIR__ . '/../config.php';
class Controller {
    protected $db;
    public function __construct(){
        $this->db = Database::getInstance();
    }

    protected function view($path, $data = []){
        extract($data);
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $path . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    protected function json($data){
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function isLogged(){
        return isset($_SESSION['user_id']);
    }

    protected function requireLogin(){
        if(!$this->isLogged()){
            header('Location: ' . BASE_PATH . 'auth/login');
            exit;
        }
    }

    protected function currentUser(){
        if(!$this->isLogged()) return null;
        $stmt = $this->db->prepare('SELECT u.*, r.name as role FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    }

    // Permisos: lee $PERMISSIONS de config.php
    protected function isAllowed($resource, $action){
        global $PERMISSIONS;
        $user = $this->currentUser();
        if(!$user) return false;
        if(!isset($PERMISSIONS[$resource][$action])) return false;
        return in_array($user['role'], $PERMISSIONS[$resource][$action]);
    }

    protected function requirePermission($resource, $action){
        if(!$this->isAllowed($resource, $action)){
            header('HTTP/1.1 403 Forbidden');
            echo '403 - Forbidden';
            exit;
        }
    }
}
