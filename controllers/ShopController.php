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

        $name = trim($data['name'] ?? '');
        $description = trim($data['description'] ?? '');
        $address = trim($data['address'] ?? '');
        $postalCode = trim($data['postal_code'] ?? '');

        $cityId = (int) ($data['city_id'] ?? 0);
        $provinceId = (int) ($data['province_id'] ?? 0);

        if ($name === '' || $address === '') {

            http_response_code(422);

            echo "Le nom et l'adresse sont obligatoires.";

            return;
        }

        if (mb_strlen($name) > 200 ||
            mb_strlen($address) > 100 ||
            mb_strlen($postalCode) > 15) {

            http_response_code(422);

            echo "Un champ dépasse la longueur autorisée.";

            return;
        }

        $cityModel = new City;

        if (!$cityModel->belongsToProvince($cityId, $provinceId)) {

            http_response_code(422);

            echo "La ville sélectionnée ne correspond pas à la province.";

            return;
        }

        $shopModel = new Shop;

        $newShop = [
            'name' => $name,
            'description' => $description,
            'address' => $address,
            'postal_code' => $postalCode,
            'owner_id' => (int) $_SESSION['user_id'],
            'city_id' => $cityId
        ];

        $shopId = $shopModel->insert($newShop);

        if ($shopId) {

            header('Location: ' . BASE . '/shops/owned');

            exit;
        }

        http_response_code(500);

        echo "Impossible d'ajouter la crèmerie.";
    }


    public function edit(array $data = []){

        Auth::privilege('owner');

        $id = (int) ($data['id'] ?? 0);

        $shopModel = new Shop;

        $shop = $shopModel->selectDetail($id);

        if (!$shop) {

            http_response_code(404);

            echo "Crèmerie introuvable.";

            return;
        }

        if ((int) $shop['owner_id'] !== (int) $_SESSION['user_id']) {

            http_response_code(403);

            echo "Vous ne pouvez pas modifier cette crèmerie.";

            return;
        }

        $provinceModel = new Province;
        $cityModel = new City;

        $provinces = $provinceModel->select('name');
        $cities = $cityModel->select('name');

        return View::render('shop/edit', [
            'shop' => $shop,
            'provinces' => $provinces,
            'cities' => $cities
        ]);
    }

    public function update(array $data, array $params){

        Auth::privilege('owner');


        $id = (int) ($params['id'] ?? 0);

        $shopModel = new Shop;

        $shop = $shopModel->selectDetail($id);

        if (!$shop) {

            http_response_code(404);

            echo "Crèmerie introuvable.";

            return;
        }

        if ((int) $shop['owner_id'] !== (int) $_SESSION['user_id']) {

            http_response_code(403);

            echo "Vous ne pouvez pas modifier cette crèmerie.";

            return;
        }

        $name = trim($data['name'] ?? '');
        $description = trim($data['description'] ?? '');
        $address = trim($data['address'] ?? '');
        $postalCode = trim($data['postal_code'] ?? '');

        $cityId = (int) ($data['city_id'] ?? 0);
        $provinceId = (int) ($data['province_id'] ?? 0);

        if ($name === '' || $address === '') {

            http_response_code(422);

            echo "Le nom et l'adresse sont obligatoires.";

            return;
        }

        if (mb_strlen($name) > 200 ||
            mb_strlen($address) > 100 ||
            mb_strlen($postalCode) > 15) {

            http_response_code(422);

            echo "Un champ dépasse la longueur autorisée.";

            return;
        }

        $cityModel = new City;

        if (!$cityModel->belongsToProvince($cityId, $provinceId)) {

            http_response_code(422);

            echo "La ville sélectionnée ne correspond pas à la province.";

            return;
        }

        $updatedShop = [
            'name' => $name,
            'description' => $description,
            'address' => $address,
            'postal_code' => $postalCode,
            'city_id' => $cityId,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($shopModel->update($updatedShop, $id)) {

            header('Location: ' . BASE . '/shops/owned');

            exit;
        }

        http_response_code(500);

        echo "Impossible de modifier la crèmerie.";
    }
    public function delete(array $data, array $params){

        Auth::privilege('owner');

        $id = (int) ($params['id'] ?? 0);

        $shopModel = new Shop;

        $shop = $shopModel->selectDetail($id);

        if (!$shop) {

            http_response_code(404);

            echo "Crèmerie introuvable.";

            return;
        }

        if ((int) $shop['owner_id'] !== (int) $_SESSION['user_id']) {

            http_response_code(403);

            echo "Vous ne pouvez pas supprimer cette crèmerie.";

            return;
        }

        try {

            if ($shopModel->delete($id)) {

                header('Location: ' . BASE . '/shops/owned');

                exit;
            }

        } catch (\PDOException $e) {

            if ($e->getCode() === '23000') {

                http_response_code(409);

                echo "Cette crèmerie contient des données associées.";

                return;
            }
        }

        http_response_code(500);

        echo "Impossible de supprimer la crèmerie.";
    }
}
