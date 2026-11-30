<?php
// Controllers/Designer/DashboardController.php
namespace Controllers\Designer;

use Controllers\Controller;

class DashboardController extends Controller {
    
    public function index() {
        $this->checkRole('designer');
        $this->view('designer.dashboard');
    }
}