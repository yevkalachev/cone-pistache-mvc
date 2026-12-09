<?php

namespace App\Controllers;

use App\Models\Shop;

class ApiController {

    public function stores() {

        $search = trim($_GET['search'] ?? '');
        $city_id = $_GET['city_id'] ?? '';
        $sort = $_GET['sort'] ?? 'name';

        $shopModel = new Shop();
        $shops = $shopModel->selectAll(
            $search,
            $city_id,
            $sort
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
                'categories' => [],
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
}
