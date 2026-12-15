<?php

namespace App\Controllers;

use App\Models\Shop;
use App\Models\City;
use App\Providers\Validator;

class ApiController {

    public function stores() {

        $search = trim($_GET['search'] ?? '');
        $city_id = $_GET['city_id'] ?? '';
        $sort = $_GET['sort'] ?? 'name';

        $categories = array_values(
            array_filter((array) ($_GET['categories'] ?? []), 'is_string')
        );

        $shopModel = new Shop();
        $shops = $shopModel->selectAll(
            $search,
            $city_id,
            $sort,
            $categories
        );

        foreach ($shops as &$shop) {

            $shop = [
                'id' => $shop['id'],
                'name' => $shop['name'],
                'address' => [
                    'street' => $shop['address'],
                    'city' => $shop['city'],
                    'province' => $shop['province']
                ],
                'city_id' => $shop['city_id'],
                'average_rating' => (float) $shop['average_rating'],
                'description' => $shop['description'],
                'created_at' => $shop['created_at'],
                'categories' => $shopModel->selectCategoriesByShop($shop['id']),
                'image' => [
                    'url' => $shop['image_url'],
                    'caption' => $shop['name']
                ]
            ];
        }

        unset($shop);

        header('Content-Type: application/json');

        echo json_encode([
            'shops' => array_values($shops)
        ], JSON_UNESCAPED_UNICODE);
    }

    public function cities(){

        $data = json_decode(file_get_contents('php://input'), true);

        $provinceId = (int) ($data['province_id'] ?? 0);

        $cityModel = new City();

        $cityIds = $cityModel->selectByProvince($provinceId);

        header('Content-Type: application/json');

        echo json_encode([
            'city_ids' => $cityIds
        ], JSON_UNESCAPED_UNICODE);
    }

    public function validatePassword(){

        $data = json_decode(file_get_contents('php://input'), true);

        $password = $data['password'] ?? '';

        if(!is_string($password)){
            $password = '';
        }

        $val = new Validator;

        $val->field('password', $password, 'mot de passe')
            ->required()->min(8)->max(20);

        header('Content-Type: application/json');

        if($val->isSuccess()){

            echo json_encode([
                'valid' => true
            ], JSON_UNESCAPED_UNICODE);

        }else{

            http_response_code(422);

            echo json_encode([
                'valid' => false,
                'field_errors' => $val->getErrors()
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}
