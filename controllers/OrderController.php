<?php

namespace App\Controllers;

use App\Models\Order;
use App\Providers\View;
use App\Providers\Auth;

class OrderController {

    public function index(){

        Auth::session();
        Auth::privilege('customer');

        $id = $_SESSION['user_id'];

        $order = new Order;
        $orders = $order->selectByUser($id);

        return View::render('order/index', [
            'orders' => $orders
        ]);
    }

    public function show(array $data = []){

        Auth::session();
        Auth::privilege('customer');

        $id = (int)($data['id'] ?? 0);
        $user_id = (int)$_SESSION['user_id'];

        $orderModel = new Order;

        $order = $orderModel->selectByIdAndUser($id, $user_id);

        if (!$order) {
            http_response_code(404);
            echo "Commande introuvable.";
            return;
        }

        $products = $orderModel->selectProductsByOrder($id, $user_id);

        return View::render('order/show', [
            'order' => $order,
            'products' => $products
        ]);
    }

}
