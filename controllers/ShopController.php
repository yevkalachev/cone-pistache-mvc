<?php

namespace App\Controllers;

use App\Models\Shop;
use App\Models\City;
use App\Models\Province;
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

        $provinceModel = new Province;
        $cityModel = new City;

        $provinces = $provinceModel->select('name');
        $cities = $cityModel->select('name');

        return View::render('shop/create', [
            'provinces' => $provinces,
            'cities' => $cities
        ]);
    }
    public function store(array $data){

        Auth::privilege('owner');

        $cityModel = new City;

        $cityId = (int) ($data['city_id'] ?? 0);
        $provinceId = (int) ($data['province_id'] ?? 0);

        if (!$cityModel->belongsToProvince($cityId, $provinceId)) {

            http_response_code(422);

            echo "La ville sélectionnée ne correspond pas à la province.";

            return;
        }

        echo "La province et la ville correspondent.";
    }
}
