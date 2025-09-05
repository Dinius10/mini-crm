<?php
require_once __DIR__ . '/../models/Lead.php';
class DashboardController extends Controller {
    public function index(){
        $this->requireLogin();
        $user = $this->currentUser();

        $leadModel = new Lead($this->db);
        $totalLeads = $leadModel->countAll();
        $newLeads = $leadModel->countByStatus('new');

        $this->view('dashboard/index', compact('user','totalLeads','newLeads'));
    }

    public function statsAjax(){
        $this->requireLogin();
        $leadModel = new Lead($this->db);
        $counts = [
            'total' => $leadModel->countAll(),
            'new' => $leadModel->countByStatus('new'),
            'contacted' => $leadModel->countByStatus('contacted')
        ];
        $this->json(['ok' => true, 'counts' => $counts]);
    }
}
