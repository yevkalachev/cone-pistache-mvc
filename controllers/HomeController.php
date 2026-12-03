<?php

namespace App\Controllers;

use App\Providers\View;
use App\Models\Shop;
use App\Models\City;

class HomeController {

    public function index(){

        $city = new City();
        $cities = $city->select();

        $categories = [];

        $shop = new Shop();
        $shops = $shop->selectAll();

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

        $form = [
            'search' => trim($_GET['search'] ?? ''),
            'city_id' => $_GET['city_id'] ?? '',
            'sort' => $_GET['sort'] ?? 'name',
            'categories' => []
        ];

        if ($form['city_id'] != '') {
            $shops = array_filter($shops, function ($shop) use ($form) {
                return $shop['city_id'] == $form['city_id'];
            });
        }

        if ($form['search'] != '') {
            $shops = array_filter($shops, function ($shop) use ($form) {
                return stripos($shop['name'], $form['search']) !== false;
            });
        }

        switch ($form['sort']) {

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

        View::render('home', [
            'cities' => $cities,
            'categories' => $categories,
            'shops' => $shops,
            'form' => $form
        ]);
    }

    public function abc(){
        echo " home abc";
    }
}
