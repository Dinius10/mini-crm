<?php
class Lead extends Model {
    public function countAll(){
        $stmt = $this->db->query('SELECT COUNT(*) as c FROM leads');
        return (int)$stmt->fetchColumn();
    }
    public function countByStatus($status){
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM leads WHERE status = ?');
        $stmt->execute([$status]);
        return (int)$stmt->fetchColumn();
    }

    public function getAll(){
        $stmt = $this->db->query('SELECT l.*, u.name as assigned_name FROM leads l LEFT JOIN users u ON l.assigned_to = u.id ORDER BY l.id DESC');
        return $stmt->fetchAll();
    }

    public function find($id){
        $stmt = $this->db->prepare('SELECT * FROM leads WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($name,$email=null,$phone=null,$assigned_to=null){
        $stmt = $this->db->prepare('INSERT INTO leads (name,email,phone,assigned_to) VALUES (?,?,?,?)');
        return $stmt->execute([$name,$email,$phone,$assigned_to]);
    }

    public function update($id,$name,$email=null,$phone=null,$status='new',$assigned_to=null){
        $stmt = $this->db->prepare('UPDATE leads SET name=?, email=?, phone=?, status=?, assigned_to=? WHERE id=?');
        return $stmt->execute([$name,$email,$phone,$status,$assigned_to,$id]);
    }

    public function delete($id){
        $stmt = $this->db->prepare('DELETE FROM leads WHERE id=?');
        return $stmt->execute([$id]);
    }
}
