<?php

namespace App\Controllers;

use App\Models\Order;
use App\Models\Shop;
use App\Models\Product;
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

    public function store(array $data, array $params = []) {

        Auth::session();
        Auth::privilege('customer');

        $userId = (int)$_SESSION['user_id'];
        $shopId = (int)($params['id'] ?? 0);

        $shopModel = new Shop;
        $shop = $shopModel->selectDetail($shopId);

        if (!$shop) {
            http_response_code(404);
            echo "Crèmerie introuvable.";
            return;
        }

        $productModel = new Product;
        $products = $productModel->selectByShop($shopId);

        $availableProducts = array_column($products, null, 'id');

        $quantities = [];
        $error = '';
        $status = 422;

        $submittedQuantities = $data['quantities'] ?? [];

        if (!is_array($submittedQuantities)) {

            $error = "Les quantités sont invalides.";

        } else {

            foreach ($submittedQuantities as $productId => $quantity) {

                if (!isset($availableProducts[$productId])) {

                    $error = "Le produit sélectionné est invalide.";
                    break;
                }

                $quantity = filter_var(
                    $quantity,
                    FILTER_VALIDATE_INT,
                    [
                        'options' => [
                            'min_range' => 0,
                            'max_range' => 10
                        ]
                    ]
                );

                if ($quantity === false) {

                    $error = "La quantité doit être entre 0 et 10.";
                    break;
                }

                if ($quantity > 0) {

                    $quantities[$productId] = $quantity;
                }
            }
        }

        if ($error === '' && empty($quantities)) {

            $error = "Vous devez sélectionner au moins un produit.";
        }

        if ($error === '') {

            try {

                $orderModel = new Order;

                $orderId = $orderModel->createWithProducts(
                    $userId,
                    $shopId,
                    $quantities
                );

                View::redirect('orders/' . $orderId);

                return;

            } catch (\Throwable $e) {

                $error = "Impossible d'enregistrer la commande.";
                $status = 500;
            }
        }

        http_response_code($status);

        return View::render('order/create', [
            'shop' => $shop,
            'products' => $products,
            'error' => $error,
            'quantities' => $quantities
        ]);
    }

    public function create(array $data = []) {

        Auth::session();
        Auth::privilege('customer');

        $id = (int)($data['id'] ?? 0);

        $shopModel = new Shop;
        $shop = $shopModel->selectDetail($id);

        if (!$shop) {
            http_response_code(404);
            echo "Crèmerie introuvable.";
            return;
        }

        $productModel = new Product;
        $products = $productModel->selectByShop($id);

        return View::render('order/create', [
            'shop' => $shop,
            'products' => $products
        ]);
    }
    public function cancel(array $data, array $params = []) {

        Auth::session();
        Auth::privilege('customer');

        $id = (int)($params['id'] ?? 0);
        $userId = (int)$_SESSION['user_id'];

        $orderModel = new Order;

        try {

            if (!$orderModel->cancelByUser($id, $userId)) {

                http_response_code(409);
                echo "Cette commande ne peut pas être annulée.";
                return;
            }

            View::redirect('orders');

        } catch (\Throwable $e) {

            http_response_code(500);
            echo "Impossible d'annuler la commande.";
        }
    }
    public function delete(array $data, array $params = []) {

        Auth::session();
        Auth::privilege('customer');

        $id = (int)($params['id'] ?? 0);
        $userId = (int)$_SESSION['user_id'];

        $orderModel = new Order;

        try {

            if (!$orderModel->deleteByUser($id, $userId)) {

                http_response_code(409);
                echo "Cette commande ne peut pas être supprimée.";
                return;
            }

            View::redirect('orders');

        } catch (\Throwable $e) {

            http_response_code(500);
            echo "Impossible de supprimer la commande.";
        }
    }
}
