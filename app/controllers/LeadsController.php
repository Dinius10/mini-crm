<?php
require_once __DIR__ . '/../models/Lead.php';
class LeadsController extends Controller {
    public function index(){
        $this->requireLogin();
        $this->requirePermission('leads','view');
        $leadModel = new Lead($this->db);
        $leads = $leadModel->getAll();
        $user = $this->currentUser();
        $this->view('leads/list', compact('leads','user'));
    }

    public function get($id){
        $this->requireLogin();
        $this->requirePermission('leads','view');
        $leadModel = new Lead($this->db);
        $lead = $leadModel->find($id);
        $this->json(['ok' => true, 'lead' => $lead]);
    }

    public function store(){
        $this->requireLogin();
        $this->requirePermission('leads','create');
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? null;
        $phone = $_POST['phone'] ?? null;
        $assigned = isset($_POST['assigned_to']) && $_POST['assigned_to'] !== '' ? intval($_POST['assigned_to']) : null;
        $leadModel = new Lead($this->db);
        $ok = $leadModel->create($name,$email,$phone,$assigned);
        $this->json(['ok' => (bool)$ok]);
    }

    public function update($id){
        $this->requireLogin();
        $this->requirePermission('leads','edit');
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? null;
        $phone = $_POST['phone'] ?? null;
        $status = $_POST['status'] ?? 'new';
        $assigned = isset($_POST['assigned_to']) && $_POST['assigned_to'] !== '' ? intval($_POST['assigned_to']) : null;
        $leadModel = new Lead($this->db);
        $ok = $leadModel->update($id,$name,$email,$phone,$status,$assigned);
        $this->json(['ok' => (bool)$ok]);
    }

    public function delete($id){
        $this->requireLogin();
        $this->requirePermission('leads','delete');
        $leadModel = new Lead($this->db);
        $ok = $leadModel->delete($id);
        $this->json(['ok' => (bool)$ok]);
    }
}
