<?php

namespace App\Controllers;

use App\Models\Shop;
use App\Providers\View;

class ShopController {

    public function show(array $data = []){

        $id = (int) ($data['id'] ?? 0);

        $shopModel = new Shop;

        $shop = $shopModel->selectDetail($id);

        if (!$shop) {
            http_response_code(404);
            echo "Crèmerie introuvable.";
            return;
        }

        $images = $shopModel->selectImages($id);

        $reviews = $shopModel->selectReviews($id);

        return View::render('shop/show', [
            'shop' => $shop,
            'images' => $images,
            'reviews' => $reviews
        ]);
    }
}
