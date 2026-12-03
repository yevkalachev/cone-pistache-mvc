<?php

namespace App\Controllers;

use App\Models\Shop;

class ApiController {

    public function stores() {

        $shopModel = new Shop();
        $shops = $shopModel->selectAll();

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

        $search = trim($_GET['search'] ?? '');
        $city_id = $_GET['city_id'] ?? '';
        $sort = $_GET['sort'] ?? 'name';

        // Filtrage par ville
        if ($city_id != '') {
            $shops = array_filter($shops, function ($shop) use ($city_id) {
                return $shop['city_id'] == $city_id;
            });
        }

        // Recherche par nom
        if ($search != '') {
            $shops = array_filter($shops, function ($shop) use ($search) {
                return stripos($shop['name'], $search) !== false;
            });
        }

        // Tri des crèmeries
        switch ($sort) {

            case 'rating':
                usort($shops, function ($a, $b) {
                    return $b['average_rating'] <=> $a['average_rating'];
                });
                break;

            case 'newest':
                usort($shops, function ($a, $b) {
                    return strcmp($b['created_at'], $a['created_at']);
                });
                break;

            default:
                usort($shops, function ($a, $b) {
                    return strcmp($a['name'], $b['name']);
                });
                break;
        }

        header('Content-Type: application/json');

        echo json_encode([
            'shops' => array_values($shops)
        ], JSON_UNESCAPED_UNICODE);
    }
}
