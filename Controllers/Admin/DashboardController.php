<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Product;
use Models\User;
use Models\Order;

class DashboardController extends Controller {

    public function index() {
        $this->checkRole('admin');

        $productModel = new Product();
        $userModel    = new User();
        $orderModel   = new Order();

        // Statistics cards
        $stats = [
            'total_products'  => $productModel->count(),
            'total_users'     => $userModel->countByRole('user'),
            'total_designers' => $userModel->countByRole('designer'),
            'total_orders'    => $orderModel->count(),
            'pending_orders'  => $orderModel->countByStatus('pending'),
            'total_revenue'   => $orderModel->getTotalRevenue(),
            'today_orders'    => $orderModel->getTodayOrders(),
            'today_revenue'   => $orderModel->getTodayRevenue(),
        ];

        // Table data
        $recentOrders = $orderModel->getRecent(8);
        $topProducts  = $productModel->getTopSelling(5);
        $monthlySales = $orderModel->getMonthlySales();
        $recentUsers  = $userModel->getRecent(5);

        // ── FIX: only one view() call ────────────────────────────────────────
        $this->view('admin.dashboard', [
            'pageTitle'    => 'Dashboard',
            'stats'        => $stats,
            'recentOrders' => $recentOrders,
            'topProducts'  => $topProducts,
            'monthlySales' => $monthlySales,
            'recentUsers'  => $recentUsers,
        ]);
    }
}