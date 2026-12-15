<?php

namespace App\Controllers;

use App\Models\Favorite;
use App\Models\Shop;
use App\Providers\Auth;
use App\Providers\View;

class FavoriteController
{
    public function index()
    {
        Auth::session();

        $userId = (int)$_SESSION['user_id'];

        $favoriteModel = new Favorite;
        $shopModel = new Shop;

        $favorites = $favoriteModel->selectByUser($userId);

        $shops = [];

        foreach ($favorites as $favorite) {

            $shopId = (int)$favorite['shop_id'];

            $shop = $shopModel->selectDetail($shopId);

            if ($shop) {

                $shop['address'] = $shop['address'] . ', ' . $shop['city'];

                $shop['images'] = $shopModel->selectImages($shopId);

                $categories = $shopModel->selectCategoriesByShop($shopId);

                $shop['categories'] = [];

                foreach ($categories as $category) {

                    $shop['categories'][] = [
                        'id' => $category,
                        'name' => $category
                    ];
                }

                $shops[] = $shop;
            }
        }

        return View::render('shop/favorites', [
            'shops' => $shops,
            'favorites' => true
        ]);
    }

    public function store(array $data, array $params)
    {
        Auth::session();

        $userId = (int)$_SESSION['user_id'];
        $shopId = (int)($params['id'] ?? 0);

        $shopModel = new Shop;

        if (!$shopModel->selectDetail($shopId)) {

            http_response_code(404);
            echo "Crèmerie introuvable.";
            return;
        }

        $favoriteModel = new Favorite;

        if (!$favoriteModel->addFavorite($userId, $shopId)) {

            http_response_code(500);
            echo "Impossible d'ajouter le favori.";
            return;
        }

        // Réponse JSON pour JavaScript
        if (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') {

            header('Content-Type: application/json');

            echo json_encode([
                'success' => true,
                'favorite' => true
            ]);

            exit;
        }

        header('Location: ' . BASE . '/shops/' . $shopId);
        exit;
    }

    public function delete(array $data, array $params)
    {
        Auth::session();

        $userId = (int)$_SESSION['user_id'];
        $shopId = (int)($params['id'] ?? 0);

        $favoriteModel = new Favorite;

        if (!$favoriteModel->removeFavorite($userId, $shopId)) {

            http_response_code(500);
            echo "Impossible de supprimer le favori.";
            return;
        }

        // Réponse JSON pour JavaScript
        if (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') {

            header('Content-Type: application/json');

            echo json_encode([
                'success' => true,
                'favorite' => false
            ]);

            exit;
        }

        if (isset($data['from_favorites'])) {
            header('Location: ' . BASE . '/shops/favorites');
        } else {
            header('Location: ' . BASE . '/shops/' . $shopId);
        }
        exit;
    }
}
