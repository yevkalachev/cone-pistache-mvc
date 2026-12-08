<?php

namespace App\Controllers;

use App\Models\Shop;
use App\Providers\View;
use App\Providers\Auth;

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

    public function owned(){
        Auth::privilege('owner');
    }

    public function create(){
        Auth::privilege('owner');
    }

    public function store(array $data){
        Auth::privilege('owner');
    }

    public function edit(array $data = []){
        Auth::privilege('owner');
    }

    public function update(array $data, array $params = []){
        Auth::privilege('owner');
    }

    public function delete(array $data, array $params = []){
        Auth::privilege('owner');
    }

}
