<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\User;

class UserController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * List all users with search & filters
     */
    public function index() {
        $this->checkRole('admin');

        $role   = $_GET['role']   ?? '';
        $status = $_GET['status'] ?? '';
        $search = $_GET['search'] ?? '';

        $users = $this->userModel->getFiltered($role, $status, $search);
        $stats = $this->userModel->getUserStats();

        $this->view('admin.users.index', [
            'users'  => $users,
            'stats'  => $stats,
            'role'   => $role,
            'status' => $status,
            'search' => $search,
        ]);
    }

    /**
     * Show single user — detail + addresses + recent orders
     */
    public function show($id) {
        $this->checkRole('admin');

        $user = $this->userModel->find($id);
        if (!$user) {
            $_SESSION['error'] = 'User not found';
            $this->redirect('/admin/users');
        }

        $addresses = $this->userModel->getUserAddresses($id);
        $orders    = $this->userModel->getUserOrderSummary($id);

        $this->view('admin.users.show', [
            'user'      => $user,
            'addresses' => $addresses,
            'orders'    => $orders,
        ]);
    }

    /**
     * Toggle user active / inactive — AJAX POST
     */
    public function toggleStatus($id) {
        $this->checkRole('admin');

        $user = $this->userModel->find($id);
        if (!$user) {
            $this->jsonResponse(['success' => false, 'message' => 'User not found']);
        }

        // Prevent disabling own account
        if ((int)$id === (int)($_SESSION['user_id'] ?? 0)) {
            $this->jsonResponse(['success' => false, 'message' => 'Cannot disable your own account']);
        }

        $newStatus = $user['is_active'] ? 0 : 1;
        $result    = $this->userModel->update($id, [
            'is_active'  => $newStatus,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if ($result) {
            $this->jsonResponse([
                'success'    => true,
                'message'    => 'User ' . ($newStatus ? 'activated' : 'deactivated') . ' successfully',
                'new_status' => $newStatus,
            ]);
        }
        $this->jsonResponse(['success' => false, 'message' => 'Failed to update status']);
    }

    /**
     * Delete user
     */
    public function delete($id) {
        $this->checkRole('admin');

        $user = $this->userModel->find($id);
        if (!$user) {
            $_SESSION['error'] = 'User not found';
            $this->redirect('/admin/users');
        }

        if ((int)$id === (int)($_SESSION['user_id'] ?? 0)) {
            $_SESSION['error'] = 'Cannot delete your own account';
            $this->redirect('/admin/users');
        }

        $result = $this->userModel->delete($id);

        if ($result) {
            $_SESSION['success'] = 'User "' . htmlspecialchars($user['name']) . '" deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete user';
        }

        $this->redirect('/admin/users');
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    private function jsonResponse($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}