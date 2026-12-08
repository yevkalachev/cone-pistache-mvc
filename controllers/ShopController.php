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

        $ownerId = (int) $_SESSION['user_id'];

        $shopModel = new Shop;

        $shops = $shopModel->selectByOwner($ownerId);

        foreach ($shops as &$shop) {

            $shop['address'] = $shop['address'] . ', ' . $shop['city'];

            $shop['images'] = [
                [
                    'image_url' => $shop['image_url']
                ]
            ];

            $shop['categories'] = [];
        }

        unset($shop);

        return View::render('shop/owned', [
            'shops' => $shops
        ]);
    }

    public function create(){
        Auth::privilege('owner');

        return View::render('shop/create');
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
