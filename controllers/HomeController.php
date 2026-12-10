<?php

namespace App\Controllers;

use App\Providers\View;
use App\Models\Shop;
use App\Models\City;

class HomeController {

    public function index(){

        $city = new City();
        $cities = $city->select();



        $form = [
            'search' => trim($_GET['search'] ?? ''),
            'city_id' => $_GET['city_id'] ?? '',
            'sort' => $_GET['sort'] ?? 'name',
            'categories' => array_values(
                array_filter((array) ($_GET['categories'] ?? []), 'is_string')
            )
        ];

        $shopModel = new Shop();
        $categories = $shopModel->selectCategories();
        $shops = $shopModel->selectAll(
            $form['search'],
            $form['city_id'],
            $form['sort'],
            $form['categories']
        );

        foreach ($shops as &$shop) {

            $shop['address'] = $shop['address'] . ', ' . $shop['city'];

            $shop['images'] = [
                [
                    'image_url' => $shop['image_url']
                ]
            ];

            $shopCategories = $shopModel->selectCategoriesByShop($shop['id']);

            $shop['categories'] = [];

            foreach ($shopCategories as $category) {
                $shop['categories'][] = [
                    'id' => $category,
                    'name' => $category
                ];
            }
        }

        unset($shop);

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
