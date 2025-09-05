<?php
class User extends Model {
    public function __construct($db = null){
        if($db) $this->db = $db; else parent::__construct();
    }

    public function findByEmail($email){
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function getAll(){
        $stmt = $this->db->query('SELECT u.*, r.name as role FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.id DESC');
        return $stmt->fetchAll();
    }

    public function create($name, $email, $password, $role_id = 3){
        $stmt = $this->db->prepare('INSERT INTO users (name,email,password,role_id) VALUES (?,?,?,?)');
        return $stmt->execute([$name,$email,$password,$role_id]);
    }
}
